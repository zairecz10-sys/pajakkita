<?php

const BATAS_NILAI_EXCEL = 999999999999999;

function validasiInputExport(string $jenis, array $input): array
{
    $fieldDiizinkan = [
        'pph21' => ['jenis_pemotongan', 'kode_objek', 'penghasilan', 'jenis_ptt', 'skema', 'ptkp', 'golongan', 'transaksi_2_tahun', 'akumulasi_ada', 'nominal_akumulasi', 'dipotong_ada', 'nominal_dipotong', 'ptkp_tahunan', 'status_perhitungan', 'masa_awal', 'masa_akhir', 't_gaji', 't_tunj_pph', 't_tunj_lain', 't_honor', 't_premi', 't_natura', 't_bonus', 't_biaya_jabatan', 't_iuran', 't_zakat', 't_neto_sebelumnya', 't_pph_sebelumnya'],
        'pph22' => ['kode_objek', 'nilai_transaksi', 'non_npwp'],
        'pph23' => ['kode_objek', 'nilai_transaksi', 'non_npwp'],
        'pph24' => ['jenis_wp', 'ptkp_op', 'status_dn', 'penghasilan_dn', 'negara_nama', 'negara_neto', 'negara_pajak'],
        'pph25' => ['skema_pph25', 'omzet_bulanan', 'ptkp_op', 'neto_fiskal', 'penghasilan_tidak_teratur', 'kompensasi_kerugian', 'jumlah_bulan', 'kredit_pph21', 'kredit_pph22', 'kredit_pph23', 'kredit_pph24'],
        'pph26' => ['kode_objek', 'nilai_transaksi', 'pakai_p3b', 'negara_mitra', 'tarif_p3b'],
        'pph4-ayat2' => ['kode_objek', 'jenis_wp_umkm', 'akumulasi_omzet', 'nilai_transaksi'],
    ];

    if (!isset($fieldDiizinkan[$jenis])) {
        throw new InvalidArgumentException('Jenis kalkulator tidak dikenali.');
    }

    $input = array_intersect_key($input, array_flip($fieldDiizinkan[$jenis]));

    $wajib = [];
    if (in_array($jenis, ['pph22', 'pph23', 'pph26', 'pph4-ayat2'], true)) {
        $wajib = ['kode_objek', 'nilai_transaksi'];
    } elseif ($jenis === 'pph24') {
        $wajib = ['jenis_wp', 'status_dn', 'penghasilan_dn', 'negara_nama', 'negara_neto', 'negara_pajak'];
    } elseif ($jenis === 'pph25') {
        $wajib = [($input['skema_pph25'] ?? '') === 'oppt' ? 'omzet_bulanan' : 'neto_fiskal'];
    } elseif ($jenis === 'pph21') {
        $mode = $input['jenis_pemotongan'] ?? '';
        $wajib = ['jenis_pemotongan'];
        if ($mode === 'tahunan') {
            $wajib = array_merge($wajib, ['t_gaji', 't_tunj_pph', 't_tunj_lain', 't_honor', 't_premi', 't_natura', 't_bonus']);
        } else {
            $wajib[] = 'kode_objek';
            $wajib[] = 'penghasilan';
        }
    }

    foreach ($wajib as $nama) {
        if (!array_key_exists($nama, $input) || $input[$nama] === '' || $input[$nama] === null) {
            throw new InvalidArgumentException('Data wajib "' . $nama . '" belum diisi.');
        }
    }

    if (in_array($jenis, ['pph22', 'pph23'], true) && isset($input['non_npwp']) && (!is_scalar($input['non_npwp']) || (string) $input['non_npwp'] !== '1')) {
        throw new InvalidArgumentException('Status NPWP tidak valid.');
    }

    $fieldUang = [
        'pph21' => ['penghasilan', 'nominal_dipotong', 'nominal_akumulasi', 't_gaji', 't_tunj_pph', 't_tunj_lain', 't_honor', 't_premi', 't_natura', 't_bonus', 't_biaya_jabatan', 't_iuran', 't_zakat', 't_neto_sebelumnya', 't_pph_sebelumnya'],
        'pph22' => ['nilai_transaksi'],
        'pph23' => ['nilai_transaksi'],
        'pph24' => ['penghasilan_dn'],
        'pph25' => ['omzet_bulanan', 'neto_fiskal', 'penghasilan_tidak_teratur', 'kompensasi_kerugian', 'kredit_pph21', 'kredit_pph22', 'kredit_pph23', 'kredit_pph24'],
        'pph26' => ['nilai_transaksi'],
        'pph4-ayat2' => ['akumulasi_omzet', 'nilai_transaksi'],
    ];

    if (!isset($fieldUang[$jenis])) {
        throw new InvalidArgumentException('Jenis kalkulator tidak dikenali.');
    }

    foreach ($fieldUang[$jenis] as $nama) {
        if (array_key_exists($nama, $input)) {
            $input[$nama] = nilaiUangExcel($input[$nama], $nama);
        }
    }

    if ($jenis === 'pph21') {
        $uangPph21 = array_intersect_key($input, array_flip($fieldUang['pph21']));
        if (($input['jenis_pemotongan'] ?? '') === 'tahunan') {
            pastikanJumlahWajar($uangPph21, 'Total input PPh 21 tahunan');
        } else {
            pastikanJumlahWajar(array_intersect_key($uangPph21, array_flip(['penghasilan', 'nominal_dipotong', 'nominal_akumulasi'])), 'Total input PPh 21');
        }
        foreach (['ptkp', 'ptkp_tahunan'] as $nama) {
            if (isset($input[$nama]) && (!is_scalar($input[$nama]) || !in_array((string) $input[$nama], ['TK/0', 'TK/1', 'TK/2', 'TK/3', 'K/0', 'K/1', 'K/2', 'K/3', '54000000', '58500000', '63000000', '67500000', '72000000'], true))) {
                throw new InvalidArgumentException('Pilihan PTKP PPh 21 tidak valid.');
            }
        }
        foreach (['masa_awal', 'masa_akhir'] as $nama) {
            if (isset($input[$nama]) && (!is_scalar($input[$nama]) || !ctype_digit((string) $input[$nama]) || (int) $input[$nama] < 1 || (int) $input[$nama] > 12)) {
                throw new InvalidArgumentException('Masa pajak harus antara 1 dan 12.');
            }
        }
        validasiPilihanExport($input, 'jenis_pemotongan', ['bulanan', 'final', 'tidak_final', 'tahunan'], 'Jenis pemotongan PPh 21 tidak valid.');
        validasiPilihanExport($input, 'skema', ['gross', 'gross_up'], 'Skema PPh 21 tidak valid.');
        validasiPilihanExport($input, 'dipotong_ada', ['ada', 'tidak'], 'Status pemotongan sebelumnya tidak valid.');
        validasiPilihanExport($input, 'akumulasi_ada', ['ada', 'tidak'], 'Status akumulasi tidak valid.');
        validasiPilihanExport($input, 'jenis_ptt', ['bulanan', 'non_bulanan'], 'Jenis PTT tidak valid.');
        validasiPilihanExport($input, 'transaksi_2_tahun', ['ya', 'tidak'], 'Pilihan transaksi dua tahun tidak valid.');
        validasiPilihanExport($input, 'status_perhitungan', ['setahun', 'disetahunkan'], 'Status perhitungan tahunan tidak valid.');
        validasiPilihanExport($input, 'golongan', ['I', 'II', 'III', 'IV'], 'Golongan PNS tidak valid.');
        validasiPilihanExport($input, 'ptkp', ['TK/0', 'TK/1', 'TK/2', 'TK/3', 'K/0', 'K/1', 'K/2', 'K/3'], 'Pilihan PTKP PPh 21 tidak valid.');
    }

    if ($jenis === 'pph24') {
        validasiPilihanExport($input, 'jenis_wp', ['op', 'badan_22', 'badan_umkm_50'], 'Jenis wajib pajak PPh 24 tidak valid.');
        validasiPilihanExport($input, 'status_dn', ['laba', 'rugi'], 'Status penghasilan dalam negeri tidak valid.');
        if (isset($input['ptkp_op']) && (!is_scalar($input['ptkp_op']) || !in_array((string) $input['ptkp_op'], ['54000000', '58500000', '63000000', '67500000', '72000000'], true))) {
            throw new InvalidArgumentException('Nilai PTKP PPh 24 tidak valid.');
        }
        foreach (['negara_nama', 'negara_neto', 'negara_pajak'] as $nama) {
            if (!is_array($input[$nama]) || count($input[$nama]) === 0 || count($input[$nama]) > 20) {
                throw new InvalidArgumentException('Data negara PPh 24 tidak valid; isi minimal satu baris dan maksimal 20 negara.');
            }
        }
        if (array_keys($input['negara_nama']) !== array_keys($input['negara_neto']) || array_keys($input['negara_nama']) !== array_keys($input['negara_pajak'])) {
            throw new InvalidArgumentException('Baris nama negara, penghasilan, dan pajak harus berpasangan.');
        }
        foreach (['negara_neto', 'negara_pajak'] as $nama) {
            foreach ($input[$nama] as $nilai) {
                if (!is_scalar($nilai) || trim((string) $nilai) === '') {
                    throw new InvalidArgumentException('Nilai penghasilan dan pajak setiap negara harus diisi; gunakan 0 bila tidak ada.');
                }
            }
        }
        foreach (['negara_neto', 'negara_pajak'] as $nama) {
            $input[$nama] = array_map(
                static function ($nilai) use ($nama): float {
                    return nilaiUangExcel($nilai, $nama);
                },
                is_array($input[$nama] ?? null) ? $input[$nama] : []
            );
        }
        $namaNegara = is_array($input['negara_nama'] ?? null) ? $input['negara_nama'] : [];
        if (count($namaNegara) > 20 || count($input['negara_neto']) > 20 || count($input['negara_pajak']) > 20) {
            throw new InvalidArgumentException('Maksimal 20 negara dapat dimasukkan.');
        }
        foreach ($namaNegara as $nama) {
            if (!is_scalar($nama) || trim((string) $nama) === '' || strlen((string) $nama) > 80) {
                throw new InvalidArgumentException('Nama negara tidak valid atau terlalu panjang.');
            }
        }
        $input['negara_nama'] = array_values($namaNegara);
        $input['negara_neto'] = array_values($input['negara_neto']);
        $input['negara_pajak'] = array_values($input['negara_pajak']);
        pastikanJumlahWajar(array_merge([$input['penghasilan_dn']], $input['negara_neto']), 'Total penghasilan neto PPh 24');
        pastikanJumlahWajar($input['negara_pajak'], 'Total pajak dibayar di luar negeri');
    }

    if ($jenis === 'pph26' && !empty($input['pakai_p3b']) && isset($input['tarif_p3b'])) {
        if (!is_scalar($input['tarif_p3b'])) {
            throw new InvalidArgumentException('Tarif P3B harus berupa angka antara 0 dan 100 persen.');
        }
        $tarif = str_replace(',', '.', trim((string) $input['tarif_p3b']));
        if (!preg_match('/^[0-9.]+$/', $tarif) || !is_numeric($tarif) || (float) $tarif < 0 || (float) $tarif > 100) {
            throw new InvalidArgumentException('Tarif P3B harus berupa angka antara 0 dan 100 persen.');
        }
        $input['tarif_p3b'] = (string) (float) $tarif;
    }

    if ($jenis === 'pph25') {
        validasiPilihanExport($input, 'skema_pph25', ['oppt', 'umum_op', 'umum_badan_31e', 'umum_badan'], 'Skema PPh 25 tidak valid.');
        if (isset($input['ptkp_op']) && (!is_scalar($input['ptkp_op']) || !in_array((string) $input['ptkp_op'], ['54000000', '58500000', '63000000', '67500000', '72000000'], true))) {
            throw new InvalidArgumentException('Nilai PTKP PPh 25 tidak valid.');
        }
        if (isset($input['jumlah_bulan']) && (!is_scalar($input['jumlah_bulan']) || !ctype_digit((string) $input['jumlah_bulan']) || (int) $input['jumlah_bulan'] < 1 || (int) $input['jumlah_bulan'] > 12)) {
            throw new InvalidArgumentException('Jumlah bulan harus antara 1 dan 12.');
        }
        pastikanJumlahWajar(array_intersect_key($input, array_flip($fieldUang['pph25'])), 'Total input PPh 25');
    }

    if ($jenis === 'pph4-ayat2') {
        validasiPilihanExport($input, 'jenis_wp_umkm', ['op', 'badan'], 'Jenis wajib pajak UMKM tidak valid.');
        pastikanJumlahWajar(array_intersect_key($input, array_flip(['nilai_transaksi', 'akumulasi_omzet'])), 'Total omzet PPh Final');
    }

    if ($jenis === 'pph26') {
        if (isset($input['pakai_p3b']) && (!is_scalar($input['pakai_p3b']) || (string) $input['pakai_p3b'] !== '1')) {
            throw new InvalidArgumentException('Pilihan penggunaan P3B tidak valid.');
        }
        if (isset($input['negara_mitra']) && (!is_scalar($input['negara_mitra']) || strlen((string) $input['negara_mitra']) > 80)) {
            throw new InvalidArgumentException('Nama negara mitra tidak valid atau terlalu panjang.');
        }
    }

    return $input;
}

function validasiPilihanExport(array $input, string $nama, array $pilihan, string $pesan): void
{
    if (isset($input[$nama]) && (!is_scalar($input[$nama]) || !in_array((string) $input[$nama], $pilihan, true))) {
        throw new InvalidArgumentException($pesan);
    }
}

function pastikanJumlahWajar(array $nilai, string $deskripsi): void
{
    $total = array_sum(array_map('floatval', $nilai));
    if ($total > BATAS_NILAI_EXCEL) {
        throw new InvalidArgumentException($deskripsi . ' melebihi batas akurasi Excel (Rp 999.999.999.999.999).');
    }
}

function nilaiUangExcel($nilai, string $namaField): float
{
    if (!is_scalar($nilai)) {
        throw new InvalidArgumentException('Nilai ' . $namaField . ' tidak valid.');
    }

    $nilai = trim((string) $nilai);
    if ($nilai === '') {
        return 0.0;
    }

    if (!preg_match('/^[0-9.,\sRp]+$/i', $nilai)) {
        throw new InvalidArgumentException('Nilai ' . $namaField . ' hanya boleh berisi angka dan pemisah rupiah.');
    }

    $angka = preg_replace('/\D/', '', $nilai);
    if ($angka === '') {
        throw new InvalidArgumentException('Nilai ' . $namaField . ' tidak valid.');
    }

    $angka = ltrim($angka, '0');
    $angka = $angka === '' ? '0' : $angka;
    if (strlen($angka) > 15 || (float) $angka > BATAS_NILAI_EXCEL) {
        throw new InvalidArgumentException('Nilai ' . $namaField . ' melebihi batas akurasi Excel (Rp 999.999.999.999.999).');
    }

    return (float) $angka;
}
