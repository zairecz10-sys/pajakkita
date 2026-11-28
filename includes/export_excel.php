<?php

require_once __DIR__ . '/../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

const FORMAT_RUPIAH_EXCEL = '"Rp" #,##0';

function buatWorkbookDasar(string $judul, string $jenisPajak): Spreadsheet
{
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    $sheet->setTitle('Ringkasan');
    $sheet->mergeCells('A1:D1');
    tulisTeksAman($sheet, 'A1', $judul);
    tulisTeksAman($sheet, 'A2', 'Jenis Pajak');
    tulisTeksAman($sheet, 'B2', $jenisPajak);
    tulisTeksAman($sheet, 'A3', 'Tanggal cetak');
    $sheet->setCellValue('B3', Date::dateTimeToExcel(new DateTimeImmutable()));
    $sheet->getStyle('B3')->getNumberFormat()->setFormatCode('dd/mm/yyyy hh:mm');
    $sheet->mergeCells('A5:D5');
    tulisTeksAman($sheet, 'A5', 'Disclaimer: Hasil simulasi edukatif, bukan bukti potong resmi DJP.');
    $sheet->getStyle('A1:D1')->getFont()->setBold(true)->setSize(16);
    $sheet->getStyle('A5')->getFont()->setItalic(true);
    $sheet->getColumnDimension('A')->setWidth(30);
    $sheet->getColumnDimension('B')->setWidth(28);

    return $spreadsheet;
}

function tulisBarisInput(Worksheet $sheet, int $baris, string $label, $nilai, ?string $format = null): void
{
    tulisTeksAman($sheet, 'A' . $baris, $label);
    tulisNilaiAman($sheet, 'B' . $baris, $nilai);
    $sheet->getStyle('B' . $baris)->getFill()
        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
        ->getStartColor()->setARGB('FFFFF2CC');

    if ($format !== null) {
        $sheet->getStyle('B' . $baris)->getNumberFormat()->setFormatCode($format);
    }
}

function tulisBarisRumus(Worksheet $sheet, int $baris, string $label, string $rumus, ?string $format = null): void
{
    if ($rumus === '' || $rumus[0] !== '=') {
        throw new InvalidArgumentException('Rumus Excel harus diawali tanda sama dengan.');
    }

    tulisTeksAman($sheet, 'A' . $baris, $label);
    $sheet->setCellValue('B' . $baris, $rumus);
    $sheet->getStyle('B' . $baris)->getFill()
        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
        ->getStartColor()->setARGB('FFDDEBF7');

    if ($format !== null) {
        $sheet->getStyle('B' . $baris)->getNumberFormat()->setFormatCode($format);
    }
}

function kirimXlsx(Spreadsheet $spreadsheet, string $namaFile): void
{
    $namaDasar = pathinfo($namaFile, PATHINFO_FILENAME);
    $namaDasar = preg_replace('/[^A-Za-z0-9_-]/', '-', $namaDasar);
    $namaDasar = trim($namaDasar, '-_');

    if ($namaDasar === '') {
        throw new InvalidArgumentException('Nama file unduhan tidak valid.');
    }

    if (headers_sent($file, $line)) {
        throw new RuntimeException("Header unduhan tidak dapat dikirim; output sudah dimulai di {$file}:{$line}.");
    }

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="' . $namaDasar . '.xlsx"');
    header('Cache-Control: max-age=0');

    (new Xlsx($spreadsheet))->save('php://output');
    exit;
}

function tulisNilaiAman(Worksheet $sheet, string $alamat, $nilai): void
{
    if (is_string($nilai)) {
        tulisTeksAman($sheet, $alamat, $nilai);
        return;
    }

    $sheet->setCellValue($alamat, $nilai);
}

function tulisTeksAman(Worksheet $sheet, string $alamat, string $nilai): void
{
    $sheet->setCellValueExplicit($alamat, $nilai, DataType::TYPE_STRING);
}
