<?php

require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/validasi_export_excel.php';
require_once __DIR__ . '/../includes/export_excel.php';
require_once __DIR__ . '/../includes/export_excel_builders.php';
require_once __DIR__ . '/../includes/hitung_export_excel.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Permintaan tidak valid. Kirim data melalui formulir kalkulator.');
}

$jenis = isset($_POST['kalkulator']) && is_string($_POST['kalkulator']) ? $_POST['kalkulator'] : '';
try {
    $input = validasiInputExport($jenis, $_POST);
} catch (InvalidArgumentException $exception) {
    http_response_code(400);
    exit('Data tidak valid: ' . e($exception->getMessage()));
}

try {
    $bufferLevel = ob_get_level();
    ob_start();
    try {
        $hasil = hitungUlangUntukExport($jenis, $input);
        $isiKeluaran = ob_get_clean();
    } finally {
        while (ob_get_level() > $bufferLevel) {
            ob_end_clean();
        }
    }

    $namaPajak = [
        'pph21' => 'PPh Pasal 21',
        'pph22' => 'PPh Pasal 22',
        'pph23' => 'PPh Pasal 23',
        'pph24' => 'PPh Pasal 24',
        'pph25' => 'PPh Pasal 25',
        'pph26' => 'PPh Pasal 26',
        'pph4-ayat2' => 'PPh Final Pasal 4 Ayat (2)',
    ];
    $spreadsheet = buatWorkbookDasar('Hasil Simulasi Pajak — PajakKita', $namaPajak[$jenis]);
    buatRangkumanExcel($spreadsheet, $jenis, $input, $hasil);
    kirimXlsx($spreadsheet, 'PajakKita-' . $jenis);
} catch (InvalidArgumentException $exception) {
    http_response_code(400);
    exit('Data tidak valid: ' . e($exception->getMessage()));
}
