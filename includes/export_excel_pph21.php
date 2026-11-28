<?php

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Writes a formula-driven PPh 21 calculation and returns rows for Ringkasan.
 *
 * Input keys match the POST fields used by kalkulator/pph21.php.
 */
function tulisPerhitunganPph21Excel(Spreadsheet $spreadsheet, array $input): array
{
    $mode = (string) ($input['jenis_pemotongan'] ?? 'bulanan');
    $modes = ['bulanan', 'final', 'tidak_final', 'tahunan'];
    if (!in_array($mode, $modes, true)) {
        throw new InvalidArgumentException('Jenis pemotongan PPh 21 tidak didukung.');
    }

    $kode = $mode === 'tahunan'
        ? '1721-A1'
        : (string) ($input['kode_objek'] ?? '21-100-01');
    $kodeDidukung = [
        '21-100-01', '21-100-02', '21-100-03', '21-100-04', '21-100-05',
        '21-100-06', '21-100-07', '21-100-08', '21-100-09', '21-100-10',
        '21-100-11', '21-100-12', '21-100-13', '21-401-01', '21-401-02',
        '21-402-01', '1721-A1',
    ];
    if (!in_array($kode, $kodeDidukung, true)) {
        throw new InvalidArgumentException('Kode objek PPh 21 tidak didukung: ' . $kode);
    }

    $butuhTer = in_array($kode, ['21-100-01', '21-100-02', '21-100-10'], true)
        || ($kode === '21-100-03' && (string) ($input['jenis_ptt'] ?? 'non_bulanan') === 'bulanan');

    foreach (['Perhitungan', 'Tarif TER'] as $namaSheet) {
        if ($namaSheet === 'Tarif TER' && !$butuhTer) {
            continue;
        }
        if ($spreadsheet->getSheetByName($namaSheet) !== null) {
            throw new InvalidArgumentException('Workbook sudah memiliki sheet "' . $namaSheet . '".');
        }
    }

    $sheet = $spreadsheet->createSheet();
    $sheet->setTitle('Perhitungan');
    $sheet->getColumnDimension('A')->setWidth(42);
    $sheet->getColumnDimension('B')->setWidth(25);
    $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
    $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
    $sheet->getPageSetup()->setFitToWidth(1)->setFitToHeight(0)->setFitToPage(true);
    $sheet->setCellValue('A1', 'Perhitungan PPh 21');
    $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);

    $row = 3;
    $writeInput = static function (string $label, $value, bool $number = false) use ($sheet, &$row): string {
        $address = pph21ExcelWriteInput($sheet, $row, $label, $value, $number);
        $row++;
        return $address;
    };
    $writeFormula = static function (string $label, string $formula) use ($sheet, &$row): string {
        $address = pph21ExcelWriteFormula($sheet, $row, $label, $formula);
        $row++;
        return $address;
    };

    $taxCell = null;
    $grossCell = null;

    if ($kode === '1721-A1') {
        $masaAwal = max(1, (int) ($input['masa_awal'] ?? 1));
        $masaAkhir = (int) ($input['masa_akhir'] ?? 12);
        $masaAwalCell = $writeInput('Masa awal', $masaAwal, true);
        $masaAkhirCell = $writeInput('Masa akhir', $masaAkhir, true);
        $sheet->getStyle($masaAwalCell . ':' . $masaAkhirCell)->getNumberFormat()->setFormatCode('0');
        $monthsCell = $writeFormula('Jumlah bulan masa pajak', '=MAX(1,' . $masaAkhirCell . '-' . $masaAwalCell . '+1)');
        $sheet->getStyle($monthsCell)->getNumberFormat()->setFormatCode('0');

        $grossParts = [];
        foreach ([
            't_gaji' => 'Gaji/pensiun berkala',
            't_tunj_pph' => 'Tunjangan PPh',
            't_tunj_lain' => 'Tunjangan lainnya',
            't_honor' => 'Honorarium',
            't_premi' => 'Premi asuransi',
            't_natura' => 'Natura/kenikmatan',
            't_bonus' => 'Bonus/THR',
        ] as $key => $label) {
            $grossParts[] = $writeInput($label, pph21ExcelMoney($input[$key] ?? 0, $key), true);
        }
        $grossCell = $writeFormula('Total penghasilan bruto', '=SUM(' . implode(',', $grossParts) . ')');

        $biayaInput = $writeInput('Biaya jabatan input (0 = otomatis)', pph21ExcelMoney($input['t_biaya_jabatan'] ?? 0, 't_biaya_jabatan'), true);
        $biayaCell = $writeFormula(
            'Biaya jabatan',
            '=IF(' . $biayaInput . '>0,' . $biayaInput . ',MIN(' . $grossCell . '*5%,500000*' . $monthsCell . '))'
        );
        $iuranCell = $writeInput('Iuran pensiun/JHT', pph21ExcelMoney($input['t_iuran'] ?? 0, 't_iuran'), true);
        $zakatCell = $writeInput('Zakat/sumbangan wajib', pph21ExcelMoney($input['t_zakat'] ?? 0, 't_zakat'), true);
        $deductionCell = $writeFormula('Total pengurangan', '=SUM(' . $biayaCell . ',' . $iuranCell . ',' . $zakatCell . ')');
        $netoCell = $writeFormula('Penghasilan neto masa ini', '=' . $grossCell . '-' . $deductionCell);
        $netoPreviousCell = $writeInput('Penghasilan neto sebelumnya', pph21ExcelMoney($input['t_neto_sebelumnya'] ?? 0, 't_neto_sebelumnya'), true);
        $netoCombinedCell = $writeFormula('Penghasilan neto total', '=' . $netoCell . '+' . $netoPreviousCell);

        $status = (string) ($input['status_perhitungan'] ?? 'setahun');
        $statusCell = $writeInput('Status perhitungan', $status);
        $netoPkpCell = $writeFormula(
            'Neto untuk penghitungan PTKP',
            '=IF(AND(' . $statusCell . '="disetahunkan",' . $monthsCell . '<12),' . $netoCombinedCell . '*12/' . $monthsCell . ',' . $netoCombinedCell . ')'
        );
        $ptkpCell = $writeInput('PTKP tahunan', pph21ExcelMoney($input['ptkp_tahunan'] ?? 54000000, 'ptkp_tahunan'), true);
        $pkpCell = $writeFormula('PKP (dibulatkan ke bawah ribuan)', '=MAX(0,ROUNDDOWN((' . $netoPkpCell . '-' . $ptkpCell . ')/1000,0)*1000)');
        $taxFullYearCell = pph21ExcelWriteProgressiveTax($sheet, $row, $pkpCell, 'PPh 21 setahun');
        $taxFullYearCell = '$' . substr($taxFullYearCell, 0, 1) . '$' . substr($taxFullYearCell, 1);
        $annualTaxCell = $writeFormula(
            'PPh 21 masa berjalan sebelum kredit',
            '=IF(AND(' . $statusCell . '="disetahunkan",' . $monthsCell . '<12),' . $taxFullYearCell . '*' . $monthsCell . '/12,' . $taxFullYearCell . ')'
        );
        $previousTaxCell = $writeInput('PPh 21 dipotong sebelumnya', pph21ExcelMoney($input['t_pph_sebelumnya'] ?? 0, 't_pph_sebelumnya'), true);
        $taxCell = $writeFormula('PPh 21 kurang/(lebih) bayar', '=' . $annualTaxCell . '-' . $previousTaxCell);
    } elseif (in_array($kode, ['21-100-01', '21-100-02', '21-100-10'], true)) {
        $grossCell = $writeInput('Penghasilan bruto', pph21ExcelMoney($input['penghasilan'] ?? 0, 'penghasilan'), true);
        $ptkp = (string) ($input['ptkp'] ?? 'TK/0');
        $kategori = pph21ExcelKategoriTer($ptkp);
        $ptkpCell = $writeInput('Status PTKP', $ptkp);
        $categoryCell = $writeInput('Kategori TER (sesuai PTKP)', $kategori);
        $skema = (string) ($input['skema'] ?? 'gross');
        $previousTax = (string) ($input['dipotong_ada'] ?? 'tidak') === 'ada'
            ? pph21ExcelMoney($input['nominal_dipotong'] ?? 0, 'nominal_dipotong')
            : 0;
        $previousCell = $writeInput('PPh 21 dipotong sebelumnya', $previousTax, true);
        $rateCell = pph21ExcelWriteTerLookup($sheet, $row, $grossCell, $kategori, 'Tarif TER awal');
        if ($skema === 'gross') {
            $taxBeforeCreditCell = $writeFormula('PPh 21 bruto sebelum kredit', '=' . $grossCell . '*' . $rateCell);
            $displayRateCell = $rateCell;
        } else {
            $currentRate = $rateCell;
            $allowanceCell = null;
            for ($iteration = 1; $iteration <= 5; $iteration++) {
                $allowanceCell = $writeFormula(
                    'Gross-up iterasi ' . $iteration . ' — tunjangan pajak',
                    '=IF(' . $currentRate . '>=1,0,' . $grossCell . '*' . $currentRate . '/(1-' . $currentRate . '))'
                );
                $grossUpCell = $writeFormula(
                    'Gross-up iterasi ' . $iteration . ' — bruto setelah tunjangan',
                    '=' . $grossCell . '+' . $allowanceCell
                );
                $newRate = pph21ExcelWriteTerLookup($sheet, $row, $grossUpCell, $kategori, 'Gross-up iterasi ' . $iteration . ' — tarif baru');
                $currentRate = $newRate;
            }
            $taxBeforeCreditCell = $allowanceCell;
            $displayRateCell = $currentRate;
        }
        $finalRateCell = $writeFormula('Tarif TER akhir', '=' . $displayRateCell);
        $sheet->getStyle($finalRateCell)->getNumberFormat()->setFormatCode('0.00%');
        $taxCell = $writeFormula('PPh 21 setelah kredit sebelumnya', '=' . $taxBeforeCreditCell . '-' . $previousCell);
        $writeFormula('Bruto setelah tunjangan pajak', '=IF("' . $skema . '"="gross",' . $grossCell . ',' . $grossCell . '+' . $taxBeforeCreditCell . ')');
    } elseif ($kode === '21-401-01' || $kode === '21-401-02') {
        $grossCell = $writeInput('Penghasilan bruto transaksi', pph21ExcelMoney($input['penghasilan'] ?? 0, 'penghasilan'), true);
        $accumulationAllowed = (string) ($input['akumulasi_ada'] ?? 'tidak') === 'ada'
            && (string) ($input['transaksi_2_tahun'] ?? 'tidak') === 'ya';
        $accumulation = (string) ($input['akumulasi_ada'] ?? 'tidak') === 'ada'
            ? pph21ExcelMoney($input['nominal_akumulasi'] ?? 0, 'nominal_akumulasi')
            : 0;
        $accumulationCell = $writeInput('Akumulasi penghasilan sebelumnya', $accumulation, true);
        $baseCell = $writeFormula(
            'Dasar pengenaan pajak gabungan',
            '=' . $grossCell . ($accumulationAllowed ? '+' . $accumulationCell : '')
        );
        if ($kode === '21-401-01') {
            $taxCell = $writeFormula(
                'PPh 21 final pesangon',
                '=MIN(MAX(' . $baseCell . '-50000000,0),50000000)*5%+MIN(MAX(' . $baseCell . '-100000000,0),400000000)*15%+MAX(' . $baseCell . '-500000000,0)*25%'
            );
        } else {
            $taxCell = $writeFormula('PPh 21 final manfaat pensiun', '=MAX(' . $baseCell . '-50000000,0)*5%');
        }
    } elseif ($kode === '21-402-01') {
        $grossCell = $writeInput('Penghasilan bruto', pph21ExcelMoney($input['penghasilan'] ?? 0, 'penghasilan'), true);
        $classCell = $writeInput('Golongan PNS', (string) ($input['golongan'] ?? 'I'));
        $rateCell = $writeFormula('Tarif PPh 21 PNS', '=IF(OR(' . $classCell . '="I",' . $classCell . '="II"),0,IF(' . $classCell . '="III",5%,IF(' . $classCell . '="IV",15%,0)))');
        $sheet->getStyle($rateCell)->getNumberFormat()->setFormatCode('0.00%');
        $taxCell = $writeFormula('PPh 21 final honor PNS', '=' . $grossCell . '*' . $rateCell);
    } elseif ($kode === '21-100-03' && (string) ($input['jenis_ptt'] ?? 'non_bulanan') !== 'bulanan') {
        $grossCell = $writeInput('Penghasilan bruto', pph21ExcelMoney($input['penghasilan'] ?? 0, 'penghasilan'), true);
        $halfGrossCell = $writeFormula('Dasar pengenaan pajak (50% bruto)', '=' . $grossCell . '*50%');
        $taxProgressive = pph21ExcelWriteProgressiveTax($sheet, $row, $halfGrossCell, 'PPh 21 progresif PTT');
        $taxCell = $writeFormula('PPh 21 PTT non-bulanan', '=IF(' . $grossCell . '<=450000,0,IF(' . $grossCell . '<=2500000,' . $grossCell . '*0.5%,' . $taxProgressive . '))');
    } elseif (in_array($kode, ['21-100-04', '21-100-05', '21-100-06', '21-100-07', '21-100-08', '21-100-09'], true)) {
        $grossCell = $writeInput('Penghasilan bruto', pph21ExcelMoney($input['penghasilan'] ?? 0, 'penghasilan'), true);
        $baseCell = $writeFormula('Dasar pengenaan pajak (50% bruto)', '=' . $grossCell . '*50%');
        $taxCell = pph21ExcelWriteProgressiveTax($sheet, $row, $baseCell, 'PPh 21 bukan pegawai');
    } elseif (in_array($kode, ['21-100-11', '21-100-12', '21-100-13'], true)) {
        $grossCell = $writeInput('Penghasilan bruto', pph21ExcelMoney($input['penghasilan'] ?? 0, 'penghasilan'), true);
        $taxCell = pph21ExcelWriteProgressiveTax($sheet, $row, $grossCell, 'PPh 21 progresif bruto penuh');
    } elseif ($kode === '21-100-03') {
        $grossCell = $writeInput('Penghasilan bruto', pph21ExcelMoney($input['penghasilan'] ?? 0, 'penghasilan'), true);
        $rateCell = pph21ExcelWriteTerLookup($sheet, $row, $grossCell, 'A', 'Tarif TER PTT bulanan');
        $taxCell = $writeFormula('PPh 21 PTT bulanan', '=' . $grossCell . '*' . $rateCell);
    }

    if ($grossCell === null || $taxCell === null) {
        throw new InvalidArgumentException('Kombinasi objek dan mode PPh 21 tidak didukung.');
    }

    $netCell = $writeFormula('Penghasilan bersih diterima', '=MAX(0,' . $grossCell . '-MAX(0,' . $taxCell . '))');
    $sheet->freezePane('A3');

    return [
        ['label' => 'Penghasilan Bruto', 'value' => '=Perhitungan!' . $grossCell, 'formula' => '=' . $grossCell],
        ['label' => 'PPh 21', 'value' => '=Perhitungan!' . $taxCell, 'formula' => '=' . $taxCell],
        ['label' => 'Penghasilan Bersih Diterima', 'value' => '=Perhitungan!' . $netCell, 'formula' => '=' . $netCell],
    ];
}

function pph21ExcelWriteInput(Worksheet $sheet, int $row, string $label, $value, bool $number): string
{
    $sheet->setCellValueExplicit('A' . $row, $label, DataType::TYPE_STRING);
    $address = 'B' . $row;
    if ($number) {
        $sheet->setCellValue($address, (float) $value);
    } else {
        $sheet->setCellValueExplicit($address, (string) $value, DataType::TYPE_STRING);
    }
    $sheet->getStyle($address)->getFill()
        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
        ->getStartColor()->setARGB('FFFFF2CC');
    if ($number) {
        $sheet->getStyle($address)->getNumberFormat()->setFormatCode('"Rp" #,##0;[Red]-"Rp" #,##0');
    }
    return $address;
}

function pph21ExcelWriteFormula(Worksheet $sheet, int $row, string $label, string $formula): string
{
    $sheet->setCellValueExplicit('A' . $row, $label, DataType::TYPE_STRING);
    $sheet->setCellValue('B' . $row, $formula);
    $sheet->getStyle('B' . $row)->getFill()
        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
        ->getStartColor()->setARGB('FFDDEBF7');
    $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode('"Rp" #,##0;[Red]-"Rp" #,##0');
    return 'B' . $row;
}

function pph21ExcelMoney($value, string $field): float
{
    if (!is_scalar($value)) {
        throw new InvalidArgumentException('Nilai ' . $field . ' tidak valid.');
    }
    $digits = preg_replace('/[^0-9]/', '', (string) $value);
    return $digits !== '' ? (float) $digits : 0.0;
}

function pph21ExcelKategoriTer(string $ptkp): string
{
    if (in_array($ptkp, ['TK/0', 'TK/1', 'K/0'], true)) {
        return 'A';
    }
    if (in_array($ptkp, ['TK/2', 'TK/3', 'K/1', 'K/2'], true)) {
        return 'B';
    }
    return $ptkp === 'K/3' ? 'C' : 'A';
}

function pph21ExcelEnsureTerSheet(Spreadsheet $spreadsheet): Worksheet
{
    $existing = $spreadsheet->getSheetByName('Tarif TER');
    if ($existing !== null) {
        return $existing;
    }

    $tables = pph21ExcelTerTables();
    $sheet = $spreadsheet->createSheet();
    $sheet->setTitle('Tarif TER');
    $sheet->getColumnDimension('A')->setWidth(20);
    $sheet->getColumnDimension('B')->setWidth(18);
    $sheet->getColumnDimension('C')->setWidth(20);
    $sheet->getColumnDimension('D')->setWidth(18);
    $sheet->getColumnDimension('E')->setWidth(20);
    $sheet->getColumnDimension('F')->setWidth(18);
    foreach (['A' => 'Batas atas A', 'B' => 'Tarif A', 'C' => 'Batas atas B', 'D' => 'Tarif B', 'E' => 'Batas atas C', 'F' => 'Tarif C'] as $column => $heading) {
        $sheet->setCellValueExplicit($column . '1', $heading, DataType::TYPE_STRING);
    }
    foreach (['A', 'B', 'C'] as $category) {
        $tables[$category] = array_reverse($tables[$category]);
    }
    $count = max(count($tables['A']), count($tables['B']), count($tables['C']));
    foreach (['A', 'B', 'C'] as $category) {
        while (count($tables[$category]) < $count) {
            array_unshift($tables[$category], [1.0E+100, 0.34]);
        }
    }
    for ($index = 0; $index < $count; $index++) {
        $row = $index + 2;
        foreach (['A', 'B', 'C'] as $categoryIndex => $category) {
            $thresholdColumn = chr(ord('A') + $categoryIndex * 2);
            $rateColumn = chr(ord($thresholdColumn) + 1);
            if (isset($tables[$category][$index])) {
                $sheet->setCellValue($thresholdColumn . $row, $tables[$category][$index][0]);
                $sheet->setCellValue($rateColumn . $row, $tables[$category][$index][1]);
            }
        }
    }
    $sheet->getStyle('A2:F' . ($count + 1))->getNumberFormat()->setFormatCode('#,##0.00');
    $sheet->getStyle('B2:B' . ($count + 1))->getNumberFormat()->setFormatCode('0.00%');
    $sheet->getStyle('D2:D' . ($count + 1))->getNumberFormat()->setFormatCode('0.00%');
    $sheet->getStyle('F2:F' . ($count + 1))->getNumberFormat()->setFormatCode('0.00%');
    $sheet->getStyle('A1:F1')->getFont()->setBold(true);
    return $sheet;
}

function pph21ExcelWriteTerLookup(Worksheet $sheet, int &$row, string $grossCell, string $category, string $label): string
{
    $terSheet = pph21ExcelEnsureTerSheet($sheet->getParent());
    $table = ['A' => ['A', 'B'], 'B' => ['C', 'D'], 'C' => ['E', 'F']][$category];
    $thresholdRange = "'Tarif TER'!\$" . $table[0] . "\$2:\$" . $table[0] . "\$45";
    $rateRange = "'Tarif TER'!\$" . $table[1] . "\$2:\$" . $table[1] . "\$45";
    $formula = '=INDEX(' . $rateRange . ',MATCH(' . $grossCell . ',' . $thresholdRange . ',-1))';
    $address = pph21ExcelWriteFormula($sheet, $row, $label, $formula);
    $sheet->getStyle($address)->getNumberFormat()->setFormatCode('0.00%');
    $row++;
    return $address;
}

function pph21ExcelWriteProgressiveTax(Worksheet $sheet, int &$row, string $baseCell, string $label): string
{
    $safeBase = 'MAX(' . $baseCell . ',0)';
    $formula = '=MIN(' . $safeBase . ',60000000)*5%'
        . '+MIN(MAX(' . $baseCell . '-60000000,0),190000000)*15%'
        . '+MIN(MAX(' . $baseCell . '-250000000,0),250000000)*25%'
        . '+MIN(MAX(' . $baseCell . '-500000000,0),4500000000)*30%'
        . '+MAX(' . $baseCell . '-5000000000,0)*35%';
    $address = pph21ExcelWriteFormula($sheet, $row, $label, $formula);
    $row++;
    return $address;
}

function pph21ExcelTerTables(): array
{
    return [
        'A' => [
            [5400000, 0], [5650000, 0.0025], [5950000, 0.005], [6300000, 0.0075],
            [6750000, 0.01], [7500000, 0.0125], [8550000, 0.015], [9650000, 0.0175],
            [10050000, 0.02], [10350000, 0.0225], [10700000, 0.025], [11050000, 0.03],
            [11600000, 0.035], [12500000, 0.04], [13750000, 0.05], [15100000, 0.06],
            [16950000, 0.07], [19750000, 0.08], [24150000, 0.09], [26450000, 0.10],
            [28000000, 0.11], [30050000, 0.12], [32400000, 0.13], [35400000, 0.14],
            [39100000, 0.15], [43850000, 0.16], [47800000, 0.17], [51400000, 0.18],
            [56300000, 0.19], [62200000, 0.20], [68600000, 0.21], [77500000, 0.22],
            [89000000, 0.23], [103000000, 0.24], [125000000, 0.25], [157000000, 0.26],
            [206000000, 0.27], [337000000, 0.28], [454000000, 0.29], [550000000, 0.30],
            [695000000, 0.31], [910000000, 0.32], [1400000000, 0.33], [1.0E+100, 0.34],
        ],
        'B' => [
            [6200000, 0], [6500000, 0.0025], [6850000, 0.005], [7300000, 0.0075],
            [9200000, 0.01], [10750000, 0.015], [11250000, 0.02], [11600000, 0.025],
            [12600000, 0.03], [13600000, 0.04], [14950000, 0.05], [16400000, 0.06],
            [18450000, 0.07], [21850000, 0.08], [26000000, 0.09], [27700000, 0.10],
            [29350000, 0.11], [31450000, 0.12], [33950000, 0.13], [37100000, 0.14],
            [41100000, 0.15], [45800000, 0.16], [49500000, 0.17], [53800000, 0.18],
            [58500000, 0.19], [64000000, 0.20], [71000000, 0.21], [80000000, 0.22],
            [93000000, 0.23], [109000000, 0.24], [129000000, 0.25], [163000000, 0.26],
            [211000000, 0.27], [374000000, 0.28], [459000000, 0.29], [555000000, 0.30],
            [704000000, 0.31], [957000000, 0.32], [1405000000, 0.33], [1.0E+100, 0.34],
        ],
        'C' => [
            [6600000, 0], [6950000, 0.0025], [7350000, 0.005], [7800000, 0.0075],
            [8850000, 0.01], [9800000, 0.0125], [10950000, 0.015], [11200000, 0.0175],
            [12050000, 0.02], [12950000, 0.03], [14150000, 0.04], [15550000, 0.05],
            [17050000, 0.06], [19500000, 0.07], [22700000, 0.08], [26600000, 0.09],
            [28100000, 0.10], [30100000, 0.11], [32600000, 0.12], [35400000, 0.13],
            [38900000, 0.14], [43000000, 0.15], [47400000, 0.16], [51200000, 0.17],
            [55800000, 0.18], [60400000, 0.19], [66700000, 0.20], [74500000, 0.21],
            [83200000, 0.22], [95600000, 0.23], [110000000, 0.24], [134000000, 0.25],
            [169000000, 0.26], [221000000, 0.27], [390000000, 0.28], [463000000, 0.29],
            [561000000, 0.30], [709000000, 0.31], [965000000, 0.32], [1419000000, 0.33],
            [1.0E+100, 0.34],
        ],
    ];
}
