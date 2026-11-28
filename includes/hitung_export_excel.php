<?php

function hitungUlangUntukExport(string $jenis, array $input): array
{
    $baseUrl = $GLOBALS['baseUrl'];
    $fileKalkulator = [
        'pph21' => __DIR__ . '/../kalkulator/pph21.php',
        'pph22' => __DIR__ . '/../kalkulator/pph22.php',
        'pph23' => __DIR__ . '/../kalkulator/pph23.php',
        'pph24' => __DIR__ . '/../kalkulator/pph24.php',
        'pph25' => __DIR__ . '/../kalkulator/pph25.php',
        'pph26' => __DIR__ . '/../kalkulator/pph26.php',
        'pph4-ayat2' => __DIR__ . '/../kalkulator/pph4-ayat2.php',
    ];

    if (!isset($fileKalkulator[$jenis])) {
        throw new InvalidArgumentException('Jenis kalkulator tidak dikenali.');
    }

    $_POST = $input;
    $_SERVER['REQUEST_METHOD'] = 'POST';
    ob_start();
    include $fileKalkulator[$jenis];
    ob_end_clean();

    if ($jenis === 'pph22' || $jenis === 'pph23') {
        if ($kodeObjek === null) {
            throw new InvalidArgumentException('Pilih objek pajak yang tersedia pada kalkulator.');
        }
        if ($jenis === 'pph23') {
            $master = daftarMasterObjekPph23();
            return [
                'kode_objek' => $kodeObjek,
                'nama_objek' => $hasilHitung['nama_objek'],
                'dpp' => $dpp,
                'tarif_dasar' => $hasilHitung['tarif_dasar'],
                'sanksi' => $master[$kodeObjek]['sanksi'],
                'sifat_pajak' => $sifatPajak,
                'dasar_hukum' => $dasarHukum,
                'pajak' => $hasilPajak,
            ];
        }
        return [
            'kode_objek' => $kodeObjek,
            'nama_objek' => $obj['nama'],
            'dpp' => $dpp,
            'tarif_dasar' => $tarifDasar,
            'sanksi' => $obj['sanksi'],
            'sifat_pajak' => $sifatPajak,
            'dasar_hukum' => $dasarHukum,
            'pajak' => $hasilPajak,
        ];
    }

    if ($jenis === 'pph21') {
        if ($hasilPajak === null) {
            throw new InvalidArgumentException('Pilih jenis penghasilan PPh 21 yang tersedia dan periksa kembali input.');
        }
        return [
            'kode_objek' => $kodeObjek,
            'bruto' => $bruto,
            'pajak' => $hasilPajak,
            'keterangan_tarif' => $keteranganTarif,
            'dasar_hukum' => $dasarHukum,
        ];
    }

    if ($jenis === 'pph24') {
        return [
            'label' => $labelSkemaWp,
            'dasar_hukum' => $dasarHukum,
            'pajak' => $pphTerutangTotal,
            'kurang_bayar' => $pphKurangBayar,
            'pkp' => $pkpTotal,
            'kpln' => $totalKplnDiperbolehkan,
        ];
    }

    if ($jenis === 'pph25') {
        if ($angsuranBulanan === null) {
            throw new InvalidArgumentException('Data PPh 25 tidak dapat dihitung. Periksa kembali input.');
        }
        return [
            'skema' => $skemaPph25,
            'label' => $labelSkema,
            'dasar_hukum' => $dasarHukum,
            'pajak' => $angsuranBulanan,
        ];
    }

    if ($jenis === 'pph26') {
        if ($kodeObjek === null) {
            throw new InvalidArgumentException('Pilih objek pajak yang tersedia pada kalkulator.');
        }
        return [
            'kode_objek' => $kodeObjek,
            'objek' => $obj,
            'nilai_transaksi' => $nilaiTransaksi,
            'skema' => $skemaLabel,
            'dasar_hukum' => $dasarHukum,
            'pajak' => $hasilPajak,
        ];
    }

    if ($jenis === 'pph4-ayat2') {
        if ($kodeObjek === null) {
            throw new InvalidArgumentException('Pilih objek pajak yang tersedia pada kalkulator.');
        }
        return [
            'kode_objek' => $kodeObjek,
            'objek' => $obj,
            'nilai_transaksi' => $nilaiTransaksi,
            'dasar_hukum' => $dasarHukum,
            'pajak' => $hasilPajak,
        ];
    }

    throw new InvalidArgumentException('Jenis kalkulator belum didukung.');
}
