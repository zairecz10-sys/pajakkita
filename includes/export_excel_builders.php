<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

function buatLembarPerhitungan(Spreadsheet $spreadsheet, string $jenisPajak): Worksheet
{
    $sheet = $spreadsheet->createSheet();
    $sheet->setTitle('Perhitungan');
    $sheet->mergeCells('A1:D1');
    tulisTeksAman($sheet, 'A1', 'Langkah Perhitungan ' . $jenisPajak);
    $sheet->getStyle('A1:D1')->getFont()->setBold(true)->setSize(14);
    $sheet->getColumnDimension('A')->setWidth(38);
    $sheet->getColumnDimension('B')->setWidth(25);
    $sheet->getColumnDimension('C')->setWidth(22);
    $sheet->getColumnDimension('D')->setWidth(22);
    $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
    $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
    $sheet->getPageSetup()->setFitToWidth(1)->setFitToHeight(0)->setFitToPage(true);

    return $sheet;
}

function isiRingkasanExcel(Spreadsheet $spreadsheet, array $baris): void
{
    $sheet = $spreadsheet->getSheetByName('Ringkasan');
    $sheet->getColumnDimension('C')->setWidth(30);
    $sheet->getColumnDimension('D')->setWidth(25);

    $row = 7;
    foreach ($baris as $item) {
        tulisTeksAman($sheet, 'A' . $row, $item['label']);
        if (isset($item['formula'])) {
            $sheet->setCellValue('B' . $row, $item['formula']);
            if (!empty($item['format'])) {
                $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode($item['format']);
            }
        } else {
            tulisNilaiAman($sheet, 'B' . $row, $item['nilai'] ?? '');
            if (!empty($item['format'])) {
                $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode($item['format']);
            }
        }
        $row++;
    }

    $sheet->getStyle('A7:A' . max(7, $row - 1))->getFont()->setBold(true);
    $sheet->getStyle('A7:B' . max(7, $row - 1))->getBorders()->getBottom()
        ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_HAIR);
}

function formulaPajakProgresif(string $cell, bool $bulatRibuan = false): string
{
    $pkp = $bulatRibuan ? 'ROUNDDOWN(MAX(0,' . $cell . ')/1000,0)*1000' : 'MAX(0,' . $cell . ')';
    $lapis = 'MIN(' . $pkp . ',60000000)*5%+'
        . 'MAX(0,MIN(' . $pkp . '-60000000,190000000))*15%+'
        . 'MAX(0,MIN(' . $pkp . '-250000000,250000000))*25%+'
        . 'MAX(0,MIN(' . $pkp . '-500000000,4500000000))*30%+'
        . 'MAX(0,' . $pkp . '-5000000000)*35%';

    return '=ROUNDDOWN(' . $lapis . ',0)';
}

function buatPerhitunganPemotonganExcel(Spreadsheet $spreadsheet, string $jenis, array $input, array $hasil): array
{
    $sheet = buatLembarPerhitungan($spreadsheet, $jenis === 'pph22' ? 'PPh Pasal 22' : 'PPh Pasal 23');
    tulisBarisInput($sheet, 4, 'Kode objek', $hasil['kode_objek']);
    tulisBarisInput($sheet, 5, 'DPP / nilai transaksi', $hasil['dpp'], FORMAT_RUPIAH_EXCEL);
    tulisBarisInput($sheet, 6, 'Tarif dasar', $hasil['tarif_dasar'], '0.000%');
    tulisBarisInput($sheet, 7, 'Objek dikenai tambahan tarif Non-NPWP', $hasil['sanksi'] ? 1 : 0, '0');
    tulisBarisInput($sheet, 8, 'Status NPWP', !empty($input['non_npwp']) ? 'Tidak punya NPWP' : 'Memiliki NPWP');
    tulisBarisRumus($sheet, 9, 'Tarif akhir', '=IF(AND(B7=1,B8="Tidak punya NPWP"),B6*2,B6)', '0.000%');
    tulisBarisRumus($sheet, 10, 'Pajak dipotong / dipungut', '=ROUNDDOWN(B5*B9,0)', FORMAT_RUPIAH_EXCEL);
    $sheet->freezePane('A4');

    return [
        ['label' => 'Objek Pajak', 'nilai' => $hasil['nama_objek']],
        ['label' => 'DPP / Nilai Transaksi', 'formula' => "='Perhitungan'!B5", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Tarif Dasar', 'formula' => "='Perhitungan'!B6", 'format' => '0.000%'],
        ['label' => 'Tarif Akhir', 'formula' => "='Perhitungan'!B9", 'format' => '0.000%'],
        ['label' => 'Pajak', 'formula' => "='Perhitungan'!B10", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Sifat Pajak', 'nilai' => $hasil['sifat_pajak']],
        ['label' => 'Dasar Hukum', 'nilai' => $hasil['dasar_hukum']],
    ];
}

function buatPerhitunganPph26Excel(Spreadsheet $spreadsheet, array $input, array $hasil): array
{
    $sheet = buatLembarPerhitungan($spreadsheet, 'PPh Pasal 26');
    $obj = $hasil['objek'];
    $pakaiP3b = !empty($input['pakai_p3b']) && !empty($obj['p3b']);
    tulisBarisInput($sheet, 4, 'Kode objek', $hasil['kode_objek']);
    tulisBarisInput($sheet, 5, 'Penghasilan bruto', $hasil['nilai_transaksi'], FORMAT_RUPIAH_EXCEL);
    tulisBarisInput($sheet, 6, 'Tarif domestik', $obj['tarif'], '0.00%');
    tulisBarisInput($sheet, 7, 'Gunakan tarif P3B', $pakaiP3b ? 'Ya' : 'Tidak');
    tulisBarisInput($sheet, 8, 'Tarif P3B', ((float) ($input['tarif_p3b'] ?? 10)) / 100, '0.00%');
    tulisBarisInput($sheet, 9, 'Objek memenuhi syarat P3B', $obj['p3b'] ? 1 : 0, '0');
    tulisBarisInput($sheet, 10, 'Persentase perkiraan neto', $obj['neto_persen'] === null ? 0 : $obj['neto_persen'] / 100, '0.00%');
    tulisBarisRumus($sheet, 11, 'Tarif berlaku', '=IF(AND(B7="Ya",B9=1),B8,B6)', '0.00%');
    tulisBarisRumus($sheet, 12, 'Perkiraan penghasilan neto', '=ROUNDDOWN(B5*B10,0)', FORMAT_RUPIAH_EXCEL);
    tulisBarisRumus($sheet, 13, 'PPh Pasal 26 dipotong', '=ROUNDDOWN(B5*B11,0)', FORMAT_RUPIAH_EXCEL);

    return [
        ['label' => 'Objek Pajak', 'nilai' => $obj['nama']],
        ['label' => 'Skema Tarif', 'nilai' => $hasil['skema']],
        ['label' => 'Penghasilan Bruto', 'formula' => "='Perhitungan'!B5", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Tarif Berlaku', 'formula' => "='Perhitungan'!B11", 'format' => '0.00%'],
        ['label' => 'PPh Pasal 26', 'formula' => "='Perhitungan'!B13", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Dasar Hukum', 'nilai' => $hasil['dasar_hukum']],
    ];
}

function buatPerhitunganPph4Excel(Spreadsheet $spreadsheet, array $input, array $hasil): array
{
    $sheet = buatLembarPerhitungan($spreadsheet, 'PPh Final Pasal 4 Ayat (2)');
    $obj = $hasil['objek'];
    $wp = (string) ($input['jenis_wp_umkm'] ?? 'op');
    tulisBarisInput($sheet, 4, 'Kode objek', $hasil['kode_objek']);
    tulisBarisInput($sheet, 5, 'Omzet / nilai transaksi bulan ini', $hasil['nilai_transaksi'], FORMAT_RUPIAH_EXCEL);
    tulisBarisInput($sheet, 6, 'Akumulasi omzet sebelumnya', (float) ($input['akumulasi_omzet'] ?? 0), FORMAT_RUPIAH_EXCEL);
    tulisBarisInput($sheet, 7, 'Subjek UMKM', $wp === 'op' ? 'Orang Pribadi' : 'Badan');
    tulisBarisInput($sheet, 8, 'Objek UMKM', $obj['umkm'] ? 1 : 0, '0');
    tulisBarisInput($sheet, 9, 'Tarif objek', $obj['tarif'], '0.00%');
    tulisBarisRumus($sheet, 10, 'Sisa kuota bebas pajak', '=IF(AND(B8=1,B7="Orang Pribadi"),MAX(0,500000000-B6),0)', FORMAT_RUPIAH_EXCEL);
    tulisBarisRumus($sheet, 11, 'DPP kena pajak', '=IF(B8=1,IF(B7="Orang Pribadi",MAX(0,B5-B10),B5),B5)', FORMAT_RUPIAH_EXCEL);
    tulisBarisRumus($sheet, 12, 'Tarif berlaku', '=IF(AND(B8=1,B7="Badan"),0.5%,B9)', '0.00%');
    tulisBarisRumus($sheet, 13, 'PPh Final terutang', '=ROUNDDOWN(B11*B12,0)', FORMAT_RUPIAH_EXCEL);

    return [
        ['label' => 'Objek Pajak', 'nilai' => $obj['nama']],
        ['label' => 'DPP Kena Pajak', 'formula' => "='Perhitungan'!B11", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Tarif Berlaku', 'formula' => "='Perhitungan'!B12", 'format' => '0.00%'],
        ['label' => 'PPh Final Pasal 4 Ayat (2)', 'formula' => "='Perhitungan'!B13", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Dasar Hukum', 'nilai' => $hasil['dasar_hukum']],
    ];
}

function buatPerhitunganPph25Excel(Spreadsheet $spreadsheet, array $input, array $hasil): array
{
    $sheet = buatLembarPerhitungan($spreadsheet, 'PPh Pasal 25');
    tulisBarisInput($sheet, 4, 'Skema Wajib Pajak', $hasil['label']);

    if ($hasil['skema'] === 'oppt') {
        tulisBarisInput($sheet, 5, 'Omzet masa pajak', (float) ($input['omzet_bulanan'] ?? 0), FORMAT_RUPIAH_EXCEL);
        tulisBarisInput($sheet, 6, 'Tarif OPPT', 0.0075, '0.00%');
        tulisBarisRumus($sheet, 7, 'Angsuran PPh Pasal 25', '=ROUNDDOWN(B5*B6,0)', FORMAT_RUPIAH_EXCEL);
        return [
            ['label' => 'Omzet Masa Pajak', 'formula' => "='Perhitungan'!B5", 'format' => FORMAT_RUPIAH_EXCEL],
            ['label' => 'Angsuran Bulanan', 'formula' => "='Perhitungan'!B7", 'format' => FORMAT_RUPIAH_EXCEL],
            ['label' => 'Dasar Hukum', 'nilai' => $hasil['dasar_hukum']],
        ];
    }

    $bulan = max(1, min(12, (int) ($input['jumlah_bulan'] ?? 12)));
    $skema = (string) $hasil['skema'];
    $barisInput = [
        ['Penghasilan Neto Fiskal', (float) ($input['neto_fiskal'] ?? 0)],
        ['Penghasilan Tidak Teratur', (float) ($input['penghasilan_tidak_teratur'] ?? 0)],
        ['Kompensasi Kerugian Fiskal', (float) ($input['kompensasi_kerugian'] ?? 0)],
        ['PTKP Orang Pribadi', (float) ($input['ptkp_op'] ?? 54000000)],
        ['Jumlah Bulan', $bulan],
        ['Kredit PPh 21', (float) ($input['kredit_pph21'] ?? 0)],
        ['Kredit PPh 22', (float) ($input['kredit_pph22'] ?? 0)],
        ['Kredit PPh 23', (float) ($input['kredit_pph23'] ?? 0)],
        ['Kredit PPh 24', (float) ($input['kredit_pph24'] ?? 0)],
    ];
    $row = 5;
    foreach ($barisInput as $item) {
        tulisBarisInput($sheet, $row++, $item[0], $item[1], $item[0] === 'Jumlah Bulan' ? '0' : FORMAT_RUPIAH_EXCEL);
    }
    tulisBarisRumus($sheet, 14, 'Neto Teratur', '=MAX(0,B5-B6-B7)', FORMAT_RUPIAH_EXCEL);
    $pkpFormula = $skema === 'umum_op'
        ? '=ROUNDDOWN(MAX(0,B14-B8)/1000,0)*1000'
        : '=ROUNDDOWN(MAX(0,B14)/1000,0)*1000';
    tulisBarisRumus($sheet, 15, 'PKP Dasar Angsuran', $pkpFormula, FORMAT_RUPIAH_EXCEL);

    if ($skema === 'umum_op') {
        tulisBarisRumus($sheet, 16, 'PPh Terutang Dasar', formulaPajakProgresif('B15'), FORMAT_RUPIAH_EXCEL);
    } elseif ($skema === 'umum_badan_31e') {
        tulisBarisRumus($sheet, 16, 'PPh Terutang Dasar', '=ROUNDDOWN(B15*11%,0)', FORMAT_RUPIAH_EXCEL);
    } else {
        tulisBarisRumus($sheet, 16, 'PPh Terutang Dasar', '=ROUNDDOWN(B15*22%,0)', FORMAT_RUPIAH_EXCEL);
    }

    tulisBarisRumus($sheet, 17, 'Total Kredit Pajak', '=SUM(B10:B13)', FORMAT_RUPIAH_EXCEL);
    tulisBarisRumus($sheet, 18, 'Dasar Angsuran Setahun', '=MAX(0,B16-B17)', FORMAT_RUPIAH_EXCEL);
    tulisBarisRumus($sheet, 19, 'Angsuran PPh Pasal 25 per Bulan', '=ROUNDDOWN(B18/B9,0)', FORMAT_RUPIAH_EXCEL);

    return [
        ['label' => 'Skema Wajib Pajak', 'nilai' => $hasil['label']],
        ['label' => 'PKP Dasar Angsuran', 'formula' => "='Perhitungan'!B15", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'PPh Terutang Dasar', 'formula' => "='Perhitungan'!B16", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Total Kredit Pajak', 'formula' => "='Perhitungan'!B17", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Dasar Angsuran Setahun', 'formula' => "='Perhitungan'!B18", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Angsuran Bulanan', 'formula' => "='Perhitungan'!B19", 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Dasar Hukum', 'nilai' => $hasil['dasar_hukum']],
    ];
}

function buatPerhitunganPph24Excel(Spreadsheet $spreadsheet, array $input, array $hasil): array
{
    $sheet = buatLembarPerhitungan($spreadsheet, 'PPh Pasal 24');
    $jenisWp = (string) ($input['jenis_wp'] ?? 'badan_22');
    $jenisWpLabel = [
        'op' => 'Orang Pribadi',
        'badan_22' => 'Badan umum (22%)',
        'badan_umkm_50' => 'Badan fasilitas 31E (11%)',
    ][$jenisWp];
    tulisBarisInput($sheet, 4, 'Jenis Wajib Pajak', $jenisWpLabel);
    tulisBarisInput($sheet, 5, 'PTKP Orang Pribadi', (float) ($input['ptkp_op'] ?? 54000000), FORMAT_RUPIAH_EXCEL);
    tulisBarisInput($sheet, 6, 'Status Penghasilan DN', (string) ($input['status_dn'] ?? 'laba'));
    tulisBarisInput($sheet, 7, 'Penghasilan Neto DN', (float) ($input['penghasilan_dn'] ?? 0), FORMAT_RUPIAH_EXCEL);
    tulisBarisRumus($sheet, 8, 'Neto DN setelah tanda laba/rugi', '=IF(B6="rugi",-B7,B7)', FORMAT_RUPIAH_EXCEL);

    $nama = $input['negara_nama'] ?? [];
    $neto = $input['negara_neto'] ?? [];
    $pajak = $input['negara_pajak'] ?? [];
    $jumlah = max(1, count($nama), count($neto), count($pajak));
    $awalNegara = 10;
    $totalNetoRow = $awalNegara + 5 * $jumlah;
    $totalPajakRow = $totalNetoRow + 1;
    $pkpRow = $totalNetoRow + 2;
    $taxRow = $totalNetoRow + 3;
    $denomRow = $totalNetoRow + 4;
    $totalKplnRow = $totalNetoRow + 5;
    $kurangBayarRow = $totalNetoRow + 6;

    for ($i = 0; $i < $jumlah; $i++) {
        $row = $awalNegara + 5 * $i;
        tulisBarisInput($sheet, $row, 'Nama negara ' . ($i + 1), (string) ($nama[$i] ?? ''));
        tulisBarisInput($sheet, $row + 1, 'Neto luar negeri ' . ($i + 1), (float) ($neto[$i] ?? 0), FORMAT_RUPIAH_EXCEL);
        tulisBarisInput($sheet, $row + 2, 'Pajak dibayar di LN ' . ($i + 1), (float) ($pajak[$i] ?? 0), FORMAT_RUPIAH_EXCEL);
        tulisBarisRumus($sheet, $row + 3, 'Batas maksimum KPLN ' . ($i + 1),
            '=IF(AND($B$' . $denomRow . '>0,$B$' . $taxRow . '>0,B' . ($row + 1) . '>0),ROUNDDOWN((B' . ($row + 1) . '/$B$' . $denomRow . ')*$B$' . $taxRow . ',0),0)',
            FORMAT_RUPIAH_EXCEL
        );
        tulisBarisRumus($sheet, $row + 4, 'KPLN diakui ' . ($i + 1), '=MIN(B' . ($row + 2) . ',B' . ($row + 3) . ')', FORMAT_RUPIAH_EXCEL);
    }

    $netoCells = [];
    $pajakCells = [];
    $kplnCells = [];
    for ($i = 0; $i < $jumlah; $i++) {
        $base = $awalNegara + 5 * $i;
        $netoCells[] = 'B' . ($base + 1);
        $pajakCells[] = 'B' . ($base + 2);
        $kplnCells[] = 'B' . ($base + 4);
    }
    tulisBarisRumus($sheet, $totalNetoRow, 'Total Neto LN', '=SUM(' . implode(',', $netoCells) . ')', FORMAT_RUPIAH_EXCEL);
    tulisBarisRumus($sheet, $totalPajakRow, 'Total Pajak Dibayar LN', '=SUM(' . implode(',', $pajakCells) . ')', FORMAT_RUPIAH_EXCEL);
    tulisBarisRumus($sheet, $pkpRow, 'PKP Total', '=ROUNDDOWN(MAX(0,B8+B' . $totalNetoRow . '-IF(B4="Orang Pribadi",B5,0))/1000,0)*1000', FORMAT_RUPIAH_EXCEL);
    if ($jenisWp === 'op') {
        tulisBarisRumus($sheet, $taxRow, 'PPh Terutang Total', formulaPajakProgresif('B' . $pkpRow), FORMAT_RUPIAH_EXCEL);
    } elseif ($jenisWp === 'badan_umkm_50') {
        tulisBarisRumus($sheet, $taxRow, 'PPh Terutang Total', '=ROUNDDOWN(B' . $pkpRow . '*11%,0)', FORMAT_RUPIAH_EXCEL);
    } else {
        tulisBarisRumus($sheet, $taxRow, 'PPh Terutang Total', '=ROUNDDOWN(B' . $pkpRow . '*22%,0)', FORMAT_RUPIAH_EXCEL);
    }
    tulisBarisRumus($sheet, $denomRow, 'Pembagi KPLN', '=MAX(B' . $totalNetoRow . ',B' . $pkpRow . ')', FORMAT_RUPIAH_EXCEL);
    tulisBarisRumus($sheet, $totalKplnRow, 'Total KPLN Diakui', '=MIN(SUM(' . implode(',', $kplnCells) . '),B' . $taxRow . ')', FORMAT_RUPIAH_EXCEL);
    tulisBarisRumus($sheet, $kurangBayarRow, 'PPh Kurang Bayar', '=MAX(0,B' . $taxRow . '-B' . $totalKplnRow . ')', FORMAT_RUPIAH_EXCEL);

    return [
        ['label' => 'Skema Wajib Pajak', 'nilai' => $hasil['label']],
        ['label' => 'PKP Total', 'formula' => "='Perhitungan'!B" . $pkpRow, 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Total PPh Terutang', 'formula' => "='Perhitungan'!B" . $taxRow, 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Total Pajak Dibayar LN', 'formula' => "='Perhitungan'!B" . $totalPajakRow, 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Total KPLN Diakui', 'formula' => "='Perhitungan'!B" . $totalKplnRow, 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'PPh Kurang Bayar', 'formula' => "='Perhitungan'!B" . $kurangBayarRow, 'format' => FORMAT_RUPIAH_EXCEL],
        ['label' => 'Dasar Hukum', 'nilai' => $hasil['dasar_hukum']],
    ];
}

function buatRangkumanExcel(Spreadsheet $spreadsheet, string $jenis, array $input, array $hasil): void
{
    if ($jenis === 'pph22' || $jenis === 'pph23') {
        $baris = buatPerhitunganPemotonganExcel($spreadsheet, $jenis, $input, $hasil);
    } elseif ($jenis === 'pph24') {
        $baris = buatPerhitunganPph24Excel($spreadsheet, $input, $hasil);
    } elseif ($jenis === 'pph25') {
        $baris = buatPerhitunganPph25Excel($spreadsheet, $input, $hasil);
    } elseif ($jenis === 'pph26') {
        $baris = buatPerhitunganPph26Excel($spreadsheet, $input, $hasil);
    } elseif ($jenis === 'pph4-ayat2') {
        $baris = buatPerhitunganPph4Excel($spreadsheet, $input, $hasil);
    } elseif ($jenis === 'pph21') {
        require_once __DIR__ . '/export_excel_pph21.php';
        $baris = tulisPerhitunganPph21Excel($spreadsheet, $input);
        foreach ($baris as &$item) {
            if (isset($item['formula'])) {
                $alamat = ltrim(substr($item['formula'], 1), '$');
                $item['formula'] = "='Perhitungan'!" . $alamat;
                $item['format'] = FORMAT_RUPIAH_EXCEL;
            }
        }
        unset($item);
        $baris[] = ['label' => 'Kode Objek', 'nilai' => $hasil['kode_objek']];
        $baris[] = ['label' => 'Keterangan Tarif', 'nilai' => $hasil['keterangan_tarif']];
        $baris[] = ['label' => 'Dasar Hukum', 'nilai' => $hasil['dasar_hukum']];
    } else {
        throw new InvalidArgumentException('Jenis kalkulator tidak didukung untuk export.');
    }

    isiRingkasanExcel($spreadsheet, $baris);
    $spreadsheet->setActiveSheetIndex(0);
}
