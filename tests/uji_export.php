<?php

if (($argv[1] ?? '') === '--kasus') {
    jalankanKasus((string) ($argv[2] ?? ''));
    exit;
}

$kasus = [
    ['label' => 'PPh 23 tarif 15%', 'jenis' => 'pph23', 'summary' => 'Pajak', 'expected' => 'pajak', 'input' => ['kode_objek' => '24-101-01', 'nilai_transaksi' => '1000000']],
    ['label' => 'PPh 23 tarif 2%', 'jenis' => 'pph23', 'summary' => 'Pajak', 'expected' => 'pajak', 'input' => ['kode_objek' => '24-100-02', 'nilai_transaksi' => '1000000']],
    ['label' => 'PPh 23 tanpa NPWP', 'jenis' => 'pph23', 'summary' => 'Pajak', 'expected' => 'pajak', 'input' => ['kode_objek' => '24-100-02', 'nilai_transaksi' => '1000000', 'non_npwp' => '1']],
    ['label' => 'PPh 23 nilai nol', 'jenis' => 'pph23', 'summary' => 'Pajak', 'expected' => 'pajak', 'input' => ['kode_objek' => '24-101-01', 'nilai_transaksi' => '0']],
    ['label' => 'PPh 23 nilai besar', 'jenis' => 'pph23', 'summary' => 'Pajak', 'expected' => 'pajak', 'input' => ['kode_objek' => '24-101-01', 'nilai_transaksi' => '100000000000']],
    ['label' => 'PPh 22 impor Non-NPWP', 'jenis' => 'pph22', 'summary' => 'Pajak', 'expected' => 'pajak', 'input' => ['kode_objek' => '22-100-01', 'nilai_transaksi' => '1000000', 'non_npwp' => '1']],
    ['label' => 'PPh 24 batas KPLN multi-negara', 'jenis' => 'pph24', 'summary' => 'PPh Kurang Bayar', 'expected' => 'kurang_bayar', 'input' => ['jenis_wp' => 'badan_22', 'ptkp_op' => '54000000', 'status_dn' => 'laba', 'penghasilan_dn' => '200000000', 'negara_nama' => ['Singapura', 'Malaysia'], 'negara_neto' => ['100000000', '50000000'], 'negara_pajak' => ['30000000', '10000000']]],
    ['label' => 'PPh 24 cegah formula injection', 'jenis' => 'pph24', 'summary' => 'Total PPh Terutang', 'expected' => 'pajak', 'input' => ['jenis_wp' => 'badan_22', 'ptkp_op' => '54000000', 'status_dn' => 'laba', 'penghasilan_dn' => '200000000', 'negara_nama' => ['=HYPERLINK("https://contoh.invalid","klik")'], 'negara_neto' => ['100000000'], 'negara_pajak' => ['30000000']]],
    ['label' => 'PPh 25 skema OPPT', 'jenis' => 'pph25', 'summary' => 'Angsuran Bulanan', 'expected' => 'pajak', 'input' => ['skema_pph25' => 'oppt', 'omzet_bulanan' => '10000000']],
    ['label' => 'PPh 25 skema OP umum', 'jenis' => 'pph25', 'summary' => 'Angsuran Bulanan', 'expected' => 'pajak', 'input' => ['skema_pph25' => 'umum_op', 'neto_fiskal' => '100000000', 'penghasilan_tidak_teratur' => '0', 'kompensasi_kerugian' => '0', 'ptkp_op' => '54000000', 'jumlah_bulan' => '12', 'kredit_pph21' => '0', 'kredit_pph22' => '0', 'kredit_pph23' => '0', 'kredit_pph24' => '0']],
    ['label' => 'PPh 26 memakai P3B', 'jenis' => 'pph26', 'summary' => 'PPh Pasal 26', 'expected' => 'pajak', 'input' => ['kode_objek' => '27-100-03', 'nilai_transaksi' => '1000000', 'pakai_p3b' => '1', 'negara_mitra' => 'Singapura', 'tarif_p3b' => '10']],
    ['label' => 'PPh 26 perkiraan neto', 'jenis' => 'pph26', 'summary' => 'PPh Pasal 26', 'expected' => 'pajak', 'input' => ['kode_objek' => '27-100-10', 'nilai_transaksi' => '1000000']],
    ['label' => 'PPh 4(2) UMKM OP', 'jenis' => 'pph4-ayat2', 'summary' => 'PPh Final Pasal 4 Ayat (2)', 'expected' => 'pajak', 'input' => ['kode_objek' => '28-423-01', 'jenis_wp_umkm' => 'op', 'akumulasi_omzet' => '499000000', 'nilai_transaksi' => '10000000']],
    ['label' => 'PPh 21 bulanan TER', 'jenis' => 'pph21', 'summary' => 'PPh 21', 'expected' => 'pajak', 'input' => ['jenis_pemotongan' => 'bulanan', 'kode_objek' => '21-100-01', 'penghasilan' => '12000000', 'skema' => 'gross', 'ptkp' => 'TK/0', 'dipotong_ada' => 'tidak']],
    ['label' => 'PPh 21 gross-up TER', 'jenis' => 'pph21', 'summary' => 'PPh 21', 'expected' => 'pajak', 'input' => ['jenis_pemotongan' => 'bulanan', 'kode_objek' => '21-100-01', 'penghasilan' => '12000000', 'skema' => 'gross_up', 'ptkp' => 'TK/0', 'dipotong_ada' => 'tidak']],
    ['label' => 'PPh 21 progresif', 'jenis' => 'pph21', 'summary' => 'PPh 21', 'expected' => 'pajak', 'input' => ['jenis_pemotongan' => 'tidak_final', 'kode_objek' => '21-100-07', 'penghasilan' => '10000000']],
    ['label' => 'PPh 21 PTT non-bulanan', 'jenis' => 'pph21', 'summary' => 'PPh 21', 'expected' => 'pajak', 'input' => ['jenis_pemotongan' => 'tidak_final', 'kode_objek' => '21-100-03', 'jenis_ptt' => 'non_bulanan', 'penghasilan' => '1500000']],
    ['label' => 'PPh 21 pesangon', 'jenis' => 'pph21', 'summary' => 'PPh 21', 'expected' => 'pajak', 'input' => ['jenis_pemotongan' => 'final', 'kode_objek' => '21-401-01', 'penghasilan' => '300000000', 'akumulasi_ada' => 'tidak', 'transaksi_2_tahun' => 'tidak']],
    ['label' => 'PPh 24 OP progresif', 'jenis' => 'pph24', 'summary' => 'Total PPh Terutang', 'expected' => 'pajak', 'input' => ['jenis_wp' => 'op', 'ptkp_op' => '54000000', 'status_dn' => 'laba', 'penghasilan_dn' => '120000000', 'negara_nama' => ['Jepang'], 'negara_neto' => ['0'], 'negara_pajak' => ['0']]],
    ['label' => 'PPh 21 tahunan', 'jenis' => 'pph21', 'summary' => 'PPh 21', 'expected' => 'pajak', 'input' => ['jenis_pemotongan' => 'tahunan', 't_gaji' => '120000000', 't_tunj_pph' => '0', 't_tunj_lain' => '0', 't_honor' => '0', 't_premi' => '0', 't_natura' => '0', 't_bonus' => '0', 't_biaya_jabatan' => '0', 't_iuran' => '0', 't_zakat' => '0', 't_neto_sebelumnya' => '0', 't_pph_sebelumnya' => '0', 'ptkp_tahunan' => '54000000', 'status_perhitungan' => 'setahun', 'masa_awal' => '1', 'masa_akhir' => '12']],
];

$lulus = 0;
echo str_pad('Kasus', 31) . ' | Status | Hasil web | Hasil Excel', PHP_EOL;
echo str_repeat('-', 82), PHP_EOL;
foreach ($kasus as $kasusUji) {
    $payload = base64_encode(json_encode($kasusUji, JSON_UNESCAPED_UNICODE));
    $command = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__FILE__) . ' --kasus ' . escapeshellarg($payload);
    $proses = proc_open($command, [0 => ['pipe', 'r'], 1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes, dirname(__DIR__));
    if (!is_resource($proses)) {
        throw new RuntimeException('Proses tes kasus tidak dapat dimulai.');
    }
    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $status = proc_close($proses);
    $hasil = json_decode($stdout, true);

    if ($status === 0 && is_array($hasil) && !empty($hasil['lulus'])) {
        $lulus++;
        echo str_pad($kasusUji['label'], 31) . ' | LULUS  | ' . $hasil['web'] . ' | ' . $hasil['excel'], PHP_EOL;
    } else {
        $pesan = is_array($hasil) ? ($hasil['pesan'] ?? $stderr) : trim($stderr . ' ' . $stdout);
        echo str_pad($kasusUji['label'], 31) . ' | GAGAL  | ' . $pesan, PHP_EOL;
    }
}

echo PHP_EOL . "Ringkasan: {$lulus}/" . count($kasus) . " kasus lulus." . PHP_EOL;
exit($lulus === count($kasus) ? 0 : 1);

function jalankanKasus(string $payload): void
{
    try {
        $kasus = json_decode(base64_decode($payload, true), true, 512, JSON_THROW_ON_ERROR);
        $_SERVER['DOCUMENT_ROOT'] = dirname(__DIR__);
        $_SERVER['HTTP_HOST'] = 'localhost';
        $_SERVER['REQUEST_METHOD'] = 'POST';

        require dirname(__DIR__) . '/config/koneksi.php';
        require dirname(__DIR__) . '/includes/validasi_export_excel.php';
        require dirname(__DIR__) . '/includes/export_excel.php';
        require dirname(__DIR__) . '/includes/export_excel_builders.php';
        require dirname(__DIR__) . '/includes/hitung_export_excel.php';

        $input = validasiInputExport($kasus['jenis'], $kasus['input']);
        ob_start();
        $hasilWeb = hitungUlangUntukExport($kasus['jenis'], $input);
        ob_end_clean();

        $namaPajak = [
            'pph21' => 'PPh Pasal 21',
            'pph22' => 'PPh Pasal 22',
            'pph23' => 'PPh Pasal 23',
            'pph24' => 'PPh Pasal 24',
            'pph25' => 'PPh Pasal 25',
            'pph26' => 'PPh Pasal 26',
            'pph4-ayat2' => 'PPh Final Pasal 4 Ayat (2)',
        ];
        $book = buatWorkbookDasar('Uji Export PajakKita', $namaPajak[$kasus['jenis']]);
        buatRangkumanExcel($book, $kasus['jenis'], $input, $hasilWeb);

        $pathSementara = tempnam(sys_get_temp_dir(), 'pajakkita_');
        if ($pathSementara === false) {
            throw new RuntimeException('File sementara tes tidak dapat dibuat.');
        }
        $pathXlsx = $pathSementara . '.xlsx';
        try {
            (new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($book))->save($pathXlsx);
            $bacaUlang = \PhpOffice\PhpSpreadsheet\IOFactory::load($pathXlsx);
            $ringkasan = $bacaUlang->getSheetByName('Ringkasan');
            $nomorBaris = null;
            for ($row = 7; $row <= $ringkasan->getHighestRow(); $row++) {
                if ($ringkasan->getCell('A' . $row)->getValue() === $kasus['summary']) {
                    $nomorBaris = $row;
                    break;
                }
            }
            if ($nomorBaris === null) {
                throw new RuntimeException('Baris hasil ringkasan tidak ditemukan.');
            }
            if ($kasus['jenis'] === 'pph24' && strpos($kasus['input']['negara_nama'][0], '=') === 0) {
                $negara = $bacaUlang->getSheetByName('Perhitungan')->getCell('B10');
                if ($negara->getDataType() !== \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING) {
                    throw new RuntimeException('Teks dari pengguna dieksekusi sebagai formula.');
                }
            }

            $rumus = $ringkasan->getCell('B' . $nomorBaris)->getValue();
            if (!is_string($rumus) || $rumus === '' || $rumus[0] !== '=') {
                throw new RuntimeException('Hasil Ringkasan tidak menggunakan rumus Excel.');
            }
            $hasilExcel = $ringkasan->getCell('B' . $nomorBaris)->getCalculatedValue();
            $hasilWebAngka = (float) $hasilWeb[$kasus['expected']];
            if (!is_numeric($hasilExcel) || abs((float) $hasilExcel - $hasilWebAngka) > 0.01) {
                throw new RuntimeException('Hasil rumus tidak sama dengan perhitungan server.');
            }
            if ($kasus['jenis'] === 'pph23') {
                $perhitungan = $bacaUlang->getSheetByName('Perhitungan');
                $dppBaru = (float) $perhitungan->getCell('B5')->getValue() + 1000;
                $perhitungan->setCellValue('B5', $dppBaru);
                $bacaUlang->getCalculationEngine()->clearCalculationCache();
                $hasilSetelahUbahInput = $perhitungan->getCell('B10')->getCalculatedValue();
                $ekspektasiBaru = floor($dppBaru * (float) $perhitungan->getCell('B9')->getCalculatedValue());
                if (abs((float) $hasilSetelahUbahInput - $ekspektasiBaru) > 0.01) {
                    throw new RuntimeException('Rumus Excel tidak menghitung ulang setelah nilai input diubah.');
                }
            }

            echo json_encode([
                'lulus' => true,
                'web' => (string) $hasilWebAngka,
                'excel' => (string) $hasilExcel,
            ], JSON_UNESCAPED_UNICODE);
        } finally {
            if (is_file($pathSementara)) {
                unlink($pathSementara);
            }
            if (is_file($pathXlsx)) {
                unlink($pathXlsx);
            }
        }
    } catch (Throwable $exception) {
        echo json_encode(['lulus' => false, 'pesan' => $exception->getMessage()], JSON_UNESCAPED_UNICODE);
        exit(1);
    }
}
