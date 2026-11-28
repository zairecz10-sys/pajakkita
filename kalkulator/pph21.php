<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/export_excel_form.php';

function parseRupiahPph21($val) {
    $clean = preg_replace('/[^0-9]/', '', (string) $val);
    return $clean !== '' ? (float) $clean : 0.0;
}

function oldVal($key, $default = '') {
    return $_POST[$key] ?? $default;
}

function getKategoriTer($ptkp) {
    if (in_array($ptkp, ['TK/0', 'TK/1', 'K/0'])) return 'A';
    if (in_array($ptkp, ['TK/2', 'TK/3', 'K/1', 'K/2'])) return 'B';
    if ($ptkp === 'K/3') return 'C';
    return 'A';
}

function getTarifTER($penghasilan, $ptkp) {
    $kategori = getKategoriTer($ptkp);

    $tabelTER = [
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
            [695000000, 0.31], [910000000, 0.32], [1400000000, 0.33], [PHP_FLOAT_MAX, 0.34]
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
            [704000000, 0.31], [957000000, 0.32], [1405000000, 0.33], [PHP_FLOAT_MAX, 0.34]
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
            [PHP_FLOAT_MAX, 0.34]
        ]
    ];

    foreach ($tabelTER[$kategori] as $lapis) {
        if ($penghasilan <= $lapis[0]) {
            return $lapis[1];
        }
    }
    return 0;
}

function hitungTarifPasal17($pkp) {
    $pajak = 0;
    $langkah = "";
    $sisa = max(0, $pkp);

    if ($sisa > 0) {
        $lapis = min($sisa, 60000000);
        $pajak += $lapis * 0.05;
        $langkah .= "5% x Rp " . number_format($lapis, 0, ',', '.') . "<br>";
        $sisa -= $lapis;
    }
    if ($sisa > 0) {
        $lapis = min($sisa, 190000000); // 250jt - 60jt
        $pajak += $lapis * 0.15;
        $langkah .= "15% x Rp " . number_format($lapis, 0, ',', '.') . "<br>";
        $sisa -= $lapis;
    }
    if ($sisa > 0) {
        $lapis = min($sisa, 250000000); // 500jt - 250jt
        $pajak += $lapis * 0.25;
        $langkah .= "25% x Rp " . number_format($lapis, 0, ',', '.') . "<br>";
        $sisa -= $lapis;
    }
    if ($sisa > 0) {
        $lapis = min($sisa, 4500000000); // 5M - 500jt
        $pajak += $lapis * 0.30;
        $langkah .= "30% x Rp " . number_format($lapis, 0, ',', '.') . "<br>";
        $sisa -= $lapis;
    }
    if ($sisa > 0) {
        $pajak += $sisa * 0.35;
        $langkah .= "35% x Rp " . number_format($sisa, 0, ',', '.') . "<br>";
    }

    return ['pajak' => $pajak, 'langkah' => $langkah];
}

function hitungPajakPesangon($pkp) {
    $pajak = 0;
    $langkah = "";
    $sisa = max(0, $pkp);

    if ($sisa > 50000000) {
        $langkah .= "0% x Rp 50.000.000 (Bebas Pajak)<br>";
        $sisa -= 50000000;
    } else {
        $langkah .= "0% x Rp " . number_format($sisa, 0, ',', '.') . "<br>";
        $sisa = 0;
    }
    if ($sisa > 0) {
        $lapis = min($sisa, 50000000); // Lapis 50jt - 100jt
        $pajak += $lapis * 0.05;
        $langkah .= "5% x Rp " . number_format($lapis, 0, ',', '.') . "<br>";
        $sisa -= $lapis;
    }
    if ($sisa > 0) {
        $lapis = min($sisa, 400000000); // Lapis 100jt - 500jt
        $pajak += $lapis * 0.15;
        $langkah .= "15% x Rp " . number_format($lapis, 0, ',', '.') . "<br>";
        $sisa -= $lapis;
    }
    if ($sisa > 0) {
        $pajak += $sisa * 0.25; // Lapis > 500jt
        $langkah .= "25% x Rp " . number_format($sisa, 0, ',', '.') . "<br>";
    }

    return ['pajak' => $pajak, 'langkah' => $langkah];
}

function hitungPajakPensiunFinal($pkp) {
    $pajak = 0;
    $langkah = "";
    $sisa = max(0, $pkp);

    if ($sisa > 50000000) {
        $langkah .= "0% x Rp 50.000.000 (Bebas Pajak)<br>";
        $sisa -= 50000000;
        $pajak += $sisa * 0.05;
        $langkah .= "5% x Rp " . number_format($sisa, 0, ',', '.') . "<br>";
    } else {
        $langkah .= "0% x Rp " . number_format($sisa, 0, ',', '.') . "<br>";
    }

    return ['pajak' => $pajak, 'langkah' => $langkah];
}

$hasilPajak      = null;
$bruto           = 0;
$tarifTampil     = null;
$keteranganTarif = '';
$langkahHitung   = '';
$dasarHukum      = 'PP No. 58/2023 & PMK No. 168/2023';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenisPemotongan = $_POST['jenis_pemotongan'] ?? 'bulanan';
    $kodeObjek       = ($jenisPemotongan === 'tahunan') ? '1721-A1' : ($_POST['kode_objek'] ?? '21-100-01');
    $bruto           = parseRupiahPph21($_POST['penghasilan'] ?? 0);

    switch ($kodeObjek) {
        // ==========================================
        // A. PPH 21 BULANAN & KOMISARIS (Sistem TER)
        // ==========================================
        case '21-100-01': // Pegawai Tetap
        case '21-100-02': // Penerima Pensiun Berkala
        case '21-100-10': // Anggota Dewan Komisaris
            $ptkp            = $_POST['ptkp'] ?? 'TK/0';
            $kategori        = getKategoriTer($ptkp);
            $skema           = $_POST['skema'] ?? 'gross';
            $dipotongAda     = $_POST['dipotong_ada'] ?? 'tidak';
            $nominalDipotong = ($dipotongAda === 'ada') ? parseRupiahPph21($_POST['nominal_dipotong'] ?? 0) : 0;

            if ($skema === 'gross') {
                $tarifTER  = getTarifTER($bruto, $ptkp);
                $pajakAwal = $bruto * $tarifTER;
                $persenStr = rtrim(rtrim(number_format($tarifTER * 100, 2, ',', '.'), '0'), ',') ?: '0';

                $keteranganTarif = "TER Bulanan — Kategori {$kategori} ({$persenStr}%) - Skema: Gross";
                $langkahHitung   = "PTKP {$ptkp} &rarr; TER Bulanan Kategori {$kategori}<br>";
                $langkahHitung  .= "Rp " . number_format($bruto, 0, ',', '.') . " x {$persenStr}%";
            } else {
                // Skema Gross Up (Pencarian Tarif Dinamis sesuai rumus Controller)
                $tarifDitemukan = getTarifTER($bruto, $ptkp);
                $tunjanganPajak = 0;
                $brutoGrossUp   = $bruto;

                for ($i = 0; $i < 5; $i++) {
                    if ($tarifDitemukan >= 1) break;
                    $tunjanganPajak = ($bruto * $tarifDitemukan) / (1 - $tarifDitemukan);
                    $brutoGrossUp   = $bruto + $tunjanganPajak;
                    $tarifBaru      = getTarifTER($brutoGrossUp, $ptkp);

                    if ($tarifBaru == $tarifDitemukan) {
                        break;
                    }
                    $tarifDitemukan = $tarifBaru;
                }

                $pajakAwal = $tunjanganPajak;
                $tarifTER  = $tarifDitemukan;
                $persenStr = rtrim(rtrim(number_format($tarifTER * 100, 2, ',', '.'), '0'), ',') ?: '0';

                $keteranganTarif = "TER Bulanan — Kategori {$kategori} ({$persenStr}%) - Skema: Gross Up";
                $langkahHitung   = "1. Bruto Awal: Rp " . number_format($bruto, 0, ',', '.') . "<br>";
                $langkahHitung  .= "2. Pencarian Tarif (PTKP {$ptkp} / Kategori {$kategori}): Naik ke {$persenStr}%<br>";
                $langkahHitung  .= "3. Rumus Tunj. Pajak: (Rp " . number_format($bruto, 0, ',', '.') . " x {$persenStr}%) / (1 - {$persenStr}%)<br>";
                $langkahHitung  .= "4. Bruto + Tunjangan: Rp " . number_format($brutoGrossUp, 0, ',', '.');
            }

            if ($nominalDipotong > 0) {
                $langkahHitung .= "<br>5. Dikurangi PPh dipotong sebelumnya: -Rp " . number_format($nominalDipotong, 0, ',', '.');
            }

            $hasilPajak  = $pajakAwal - $nominalDipotong;
            $tarifTampil = $persenStr . '%';
            $dasarHukum  = 'PP No. 58/2023 & PMK No. 168/2023';
            break;

        // ==========================================
        // B. PPH 21 FINAL (Pesangon & Manfaat Pensiun)
        // ==========================================
        case '21-401-01': // Pesangon
        case '21-401-02': // Manfaat Pensiun
            $akumulasiAda     = $_POST['akumulasi_ada'] ?? 'tidak';
            $nominalAkumulasi = ($akumulasiAda === 'ada') ? parseRupiahPph21($_POST['nominal_akumulasi'] ?? 0) : 0;
            $transaksi2Tahun  = $_POST['transaksi_2_tahun'] ?? 'tidak';

            $dasarPengenaan = $bruto;
            if ($akumulasiAda === 'ada' && $transaksi2Tahun === 'ya') {
                $dasarPengenaan += $nominalAkumulasi;
            }

            if ($kodeObjek === '21-401-01') {
                $hasilPesangon   = hitungPajakPesangon($dasarPengenaan);
                $hasilPajak      = $hasilPesangon['pajak'];
                $keteranganTarif = "Tarif Progresif Pesangon PP 68/2009";
                $langkahHitung   = ($akumulasiAda === 'ada' && $transaksi2Tahun === 'ya' && $nominalAkumulasi > 0
                                    ? "Dasar Pengenaan Gabungan: Rp " . number_format($dasarPengenaan, 0, ',', '.') . "<br>" : "")
                                 . $hasilPesangon['langkah'];
            } else {
                $hasilPensiun    = hitungPajakPensiunFinal($dasarPengenaan);
                $hasilPajak      = $hasilPensiun['pajak'];
                $keteranganTarif = "Tarif Progresif Manfaat Pensiun PP 68/2009";
                $langkahHitung   = ($akumulasiAda === 'ada' && $transaksi2Tahun === 'ya' && $nominalAkumulasi > 0
                                    ? "Dasar Pengenaan Gabungan: Rp " . number_format($dasarPengenaan, 0, ',', '.') . "<br>" : "")
                                 . $hasilPensiun['langkah'];
            }

            $tarifEfektif = ($dasarPengenaan > 0) ? round(($hasilPajak / $dasarPengenaan) * 100, 2) : 0;
            $tarifTampil  = rtrim(rtrim(number_format($tarifEfektif, 2, ',', '.'), '0'), ',') ?: '0';
            $tarifTampil .= '% (Progresif)';
            $dasarHukum   = 'PP No. 68 Tahun 2009';
            break;

        // ==========================================
        // B. PPH 21 FINAL (Honor PNS)
        // ==========================================
        case '21-402-01':
            $golongan = $_POST['golongan'] ?? 'I';
            $tarif    = 0;
            if ($golongan === 'I' || $golongan === 'II') $tarif = 0;
            elseif ($golongan === 'III') $tarif = 0.05;
            elseif ($golongan === 'IV')  $tarif = 0.15;

            $persenStr       = rtrim(rtrim(number_format($tarif * 100, 2, ',', '.'), '0'), ',') ?: '0';
            $hasilPajak      = $bruto * $tarif;
            $tarifTampil     = $persenStr . '%';
            $keteranganTarif = "Honor PNS Golongan " . $golongan . " ({$persenStr}%)";
            $langkahHitung   = "Rp " . number_format($bruto, 0, ',', '.') . " x {$persenStr}%";
            $dasarHukum      = 'PP No. 80 Tahun 2010';
            break;

        // ==========================================
        // C. PPH 21 TIDAK FINAL (PTT, Bukan Pegawai, MLM)
        // ==========================================
        case '21-100-03': // Pegawai Tidak Tetap (PTT)
            $jenisPtt = $_POST['jenis_ptt'] ?? 'non_bulanan';
            if ($jenisPtt === 'bulanan') {
                $tarifTER        = getTarifTER($bruto, 'TK/0');
                $persenStr       = rtrim(rtrim(number_format($tarifTER * 100, 2, ',', '.'), '0'), ',') ?: '0';
                $hasilPajak      = $bruto * $tarifTER;
                $tarifTampil     = $persenStr . '%';
                $keteranganTarif = "PTT Bulanan - TER Bulanan Kategori A ({$persenStr}%)";
                $langkahHitung   = "Rp " . number_format($bruto, 0, ',', '.') . " x {$persenStr}%";
            } else {
                if ($bruto <= 450000) {
                    $hasilPajak      = 0;
                    $tarifTampil     = '0%';
                    $keteranganTarif = "PTT Non Bulanan <= Rp 450.000 (TER Harian 0%)";
                    $langkahHitung   = "Bruto s.d. Rp 450.000/hari dikenakan tarif 0% (PMK 168/2023)";
                } elseif ($bruto <= 2500000) {
                    $hasilPajak      = $bruto * 0.005;
                    $tarifTampil     = '0,5%';
                    $keteranganTarif = "PTT Non Bulanan > Rp 450 rb s.d. Rp 2,5 Jt (TER Harian 0,5%)";
                    $langkahHitung   = "Rp " . number_format($bruto, 0, ',', '.') . " x 0,5%";
                } else {
                    $dpp          = $bruto * 0.5;
                    $hasilPsl17   = hitungTarifPasal17($dpp);
                    $hasilPajak   = $hasilPsl17['pajak'];
                    $tarifEfektif = ($dpp > 0) ? round(($hasilPajak / $dpp) * 100, 2) : 0;
                    $persenEffStr = rtrim(rtrim(number_format($tarifEfektif, 2, ',', '.'), '0'), ',') ?: '0';

                    $tarifTampil     = $persenEffStr . '% (Pasal 17)';
                    $keteranganTarif = "PTT Non Bulanan > Rp 2,5 Jt (Pasal 17 x 50% Bruto | Efektif {$persenEffStr}%)";
                    $langkahHitung   = "DPP (50% x Rp " . number_format($bruto, 0, ',', '.') . ") = Rp " . number_format($dpp, 0, ',', '.') . "<br>" . $hasilPsl17['langkah'];
                }
            }
            $dasarHukum = 'PP No. 58/2023 & PMK No. 168 Tahun 2023';
            break;

        case '21-100-04': // Distributor Pemasaran Berjenjang (MLM)
        case '21-100-05': // Agen Asuransi
        case '21-100-06': // Penjaja Barang Dagangan
        case '21-100-07': // Tenaga Ahli
        case '21-100-08': // Seniman / Hiburan
        case '21-100-09': // Bukan Pegawai Lainnya
            $dpp          = $bruto * 0.5;
            $hasilPsl17   = hitungTarifPasal17($dpp);
            $hasilPajak   = $hasilPsl17['pajak'];
            $tarifEfektif = ($dpp > 0) ? round(($hasilPajak / $dpp) * 100, 2) : 0;
            $persenEffStr = rtrim(rtrim(number_format($tarifEfektif, 2, ',', '.'), '0'), ',') ?: '0';

            $tarifTampil     = $persenEffStr . '% (Pasal 17)';
            $keteranganTarif = "Bukan Pegawai - Pasal 17 x 50% Bruto (Efektif {$persenEffStr}%)";
            $langkahHitung   = "DPP (50% x Rp " . number_format($bruto, 0, ',', '.') . ") = Rp " . number_format($dpp, 0, ',', '.') . "<br>" . $hasilPsl17['langkah'];
            $dasarHukum      = 'Pasal 17 UU PPh jo. PMK No. 168/2023';
            break;

        case '21-100-11': // Mantan Pegawai (Jasa Produksi, Tantiem, Bonus)
        case '21-100-12': // Pegawai yang melakukan penarikan dana pensiun
        case '21-100-13': // Peserta Kegiatan (Lomba, Rapat, Seminar, dll.)
            $hasilPsl17   = hitungTarifPasal17($bruto);
            $hasilPajak   = $hasilPsl17['pajak'];
            $tarifEfektif = ($bruto > 0) ? round(($hasilPajak / $bruto) * 100, 2) : 0;
            $persenEffStr = rtrim(rtrim(number_format($tarifEfektif, 2, ',', '.'), '0'), ',') ?: '0';

            $tarifTampil     = $persenEffStr . '% (Pasal 17)';
            $keteranganTarif = "Tarif Progresif Pasal 17 x 100% Penghasilan Bruto";
            $langkahHitung   = "DPP = Rp " . number_format($bruto, 0, ',', '.') . "<br>" . $hasilPsl17['langkah'];
            $dasarHukum      = 'Pasal 17 UU PPh jo. PMK No. 168/2023';
            break;

        // ==========================================
        // D. PPH 21 TAHUNAN (1721-A1)
        // ==========================================
        case '1721-A1':
            $masaAwal     = (int) ($_POST['masa_awal'] ?? 1);
            $masaAkhir    = (int) ($_POST['masa_akhir'] ?? 12);
            $jumlahBulan  = max(1, $masaAkhir - $masaAwal + 1);
            $ptkpTahunan  = (float) ($_POST['ptkp_tahunan'] ?? 54000000);
            $statusHitung = $_POST['status_perhitungan'] ?? 'setahun';

            // 1. Penghasilan Bruto
            $gaji     = parseRupiahPph21($_POST['t_gaji'] ?? 0);
            $tunjPph  = parseRupiahPph21($_POST['t_tunj_pph'] ?? 0);
            $tunjLain = parseRupiahPph21($_POST['t_tunj_lain'] ?? 0);
            $honor    = parseRupiahPph21($_POST['t_honor'] ?? 0);
            $premi    = parseRupiahPph21($_POST['t_premi'] ?? 0);
            $natura   = parseRupiahPph21($_POST['t_natura'] ?? 0);
            $bonus    = parseRupiahPph21($_POST['t_bonus'] ?? 0);

            $totalBruto = $gaji + $tunjPph + $tunjLain + $honor + $premi + $natura + $bonus;
            $bruto      = $totalBruto;

            // 2. Pengurangan
            $biayaJabatanInput = parseRupiahPph21($_POST['t_biaya_jabatan'] ?? 0);
            if ($biayaJabatanInput > 0) {
                $biayaJabatan = $biayaJabatanInput;
            } else {
                $biayaJabatan    = $totalBruto * 0.05;
                $maxBiayaJabatan = 500000 * $jumlahBulan;
                if ($biayaJabatan > $maxBiayaJabatan) {
                    $biayaJabatan = $maxBiayaJabatan;
                }
            }

            $iuran            = parseRupiahPph21($_POST['t_iuran'] ?? 0);
            $zakat            = parseRupiahPph21($_POST['t_zakat'] ?? 0);
            $totalPengurangan = $biayaJabatan + $iuran + $zakat;

            // 3. Penghasilan Neto
            $neto           = $totalBruto - $totalPengurangan;
            $netoSebelumnya = parseRupiahPph21($_POST['t_neto_sebelumnya'] ?? 0);
            $netoTotal      = $neto + $netoSebelumnya;

            $netoUntukPtkp = $netoTotal;
            if ($statusHitung === 'disetahunkan' && $jumlahBulan < 12) {
                $netoUntukPtkp = $netoTotal * (12 / $jumlahBulan);
            }

            // 4. PKP (Dibulatkan ke bawah ribuan penuh)
            $pkp = floor(($netoUntukPtkp - $ptkpTahunan) / 1000) * 1000;
            if ($pkp < 0) $pkp = 0;

            // 5. PPh 21 Setahun
            $hasilPajakSetahun = hitungTarifPasal17($pkp);
            $pphSetahun        = $hasilPajakSetahun['pajak'];

            if ($statusHitung === 'disetahunkan' && $jumlahBulan < 12) {
                $pphSetahun = $pphSetahun * ($jumlahBulan / 12);
            }

            // 6. PPh Kurang / Lebih Bayar
            $pphSebelumnya = parseRupiahPph21($_POST['t_pph_sebelumnya'] ?? 0);
            $hasilPajak    = $pphSetahun - $pphSebelumnya;

            $tarifEfektif = ($pkp > 0) ? round(($pphSetahun / $pkp) * 100, 2) : 0;
            $persenEffStr = rtrim(rtrim(number_format($tarifEfektif, 2, ',', '.'), '0'), ',') ?: '0';
            $tarifTampil  = $persenEffStr . '% (Pasal 17)';

            $keteranganTarif = "PPh 21 Tahunan (1721-A1) Masa {$masaAwal} - {$masaAkhir}";
            $dasarHukum      = 'Pasal 17 UU PPh & PER-2/PJ/2024';

            $langkahHitung  = "1. Total Bruto = Rp " . number_format($totalBruto, 0, ',', '.') . "<br>";
            $langkahHitung .= "2. Pengurangan (Biaya Jabatan, Iuran) = Rp " . number_format($totalPengurangan, 0, ',', '.') . "<br>";
            $langkahHitung .= "3. Penghasilan Neto = Rp " . number_format($netoTotal, 0, ',', '.') . "<br>";

            if ($statusHitung === 'disetahunkan' && $jumlahBulan < 12) {
                $langkahHitung .= "4. Neto Disetahunkan = Rp " . number_format($netoUntukPtkp, 0, ',', '.') . "<br>";
            }

            $langkahHitung .= "- PKP (Neto - PTKP) = Rp " . number_format($pkp, 0, ',', '.') . "<br>";
            $langkahHitung .= "- PPh 21 Setahun:<br>" . $hasilPajakSetahun['langkah'];

            if ($pphSebelumnya > 0) {
                $langkahHitung .= "- PPh Dipotong Sebelumnya = Rp " . number_format($pphSebelumnya, 0, ',', '.') . "<br>";
                $langkahHitung .= "<strong>- PPh Kurang/Lebih Bayar = Rp " . number_format($hasilPajak, 0, ',', '.') . "</strong>";
            }
            break;
    }
}

$pageTitle  = 'Kalkulator PPh Pasal 21 — PajakKita';
$activePage = 'kalkulator';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="bg-[#FAF9F6] min-h-screen py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Navigasi Tab Antar Kalkulator -->
        <div class="flex flex-wrap items-center gap-2 mb-8 border-b border-stone-200 pb-4">
            <a href="<?= $baseUrl ?>/kalkulator/index.php" class="px-3.5 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-stone-200/70 transition-colors">
                &larr; Daftar Kalkulator
            </a>
            <div class="h-4 w-px bg-stone-300 mx-1"></div>
            <a href="<?= $baseUrl ?>/kalkulator/pph21.php" class="px-4 py-2 rounded-xl text-sm font-extrabold bg-slate-900 text-white shadow-xs">
                PPh Pasal 21
            </a>
            <a href="<?= $baseUrl ?>/kalkulator/pph22.php" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-stone-200/70 transition-colors">
                PPh Pasal 22
            </a>
            <a href="<?= $baseUrl ?>/kalkulator/pph23.php" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-stone-200/70 transition-colors">
                PPh Pasal 23
            </a>
            <a href="<?= $baseUrl ?>/kalkulator/pph24.php" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-stone-200/70 transition-colors">
                PPh Pasal 24
            </a>
            <a href="<?= $baseUrl ?>/kalkulator/pph25.php" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-stone-200/70 transition-colors">
                PPh Pasal 25
            </a>
            <a href="<?= $baseUrl ?>/kalkulator/pph26.php" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-stone-200/70 transition-colors">
                PPh Pasal 26
            </a>
            <a href="<?= $baseUrl ?>/kalkulator/pph4-ayat2.php" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-stone-200/70 transition-colors">
                PPh Pasal 4(2)
            </a>
        </div>

        <!-- Layout 2 Kolom: Kiri Form (7 Kolom), Kanan Rincian Struk (5 Kolom) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- KOLOM KIRI: KOTAK FORMULIR PPH 21 -->
            <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-2xl border border-stone-200/90 shadow-sm">
                <div class="mb-6 pb-5 border-b border-stone-100">
                    <span class="inline-block px-2.5 py-1 bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider rounded-md mb-2">
                        PP 58/2023 &amp; PMK 168/2023 (TER)
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kalkulator PPh 21</h1>
                    <p class="text-sm text-slate-500 mt-1">Hitung estimasi potongan pajak bulanan (TER), final, bukan pegawai, hingga 1721-A1.</p>
                </div>

                <form action="" method="POST" id="formPajak">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- 1. JENIS PEMOTONGAN -->
                        <div class="md:col-span-2">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">Jenis Pemotongan</label>
                            <select id="jenis_pemotongan" name="jenis_pemotongan" class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600" onchange="updateFormUI()">
                                <option value="bulanan" <?= oldVal('jenis_pemotongan') == 'bulanan' ? 'selected' : '' ?>>PPh 21 Bulanan</option>
                                <option value="final" <?= oldVal('jenis_pemotongan') == 'final' ? 'selected' : '' ?>>PPh 21 Final</option>
                                <option value="tidak_final" <?= oldVal('jenis_pemotongan') == 'tidak_final' ? 'selected' : '' ?>>PPh 21 Tidak Final</option>
                                <option value="tahunan" <?= oldVal('jenis_pemotongan') == 'tahunan' ? 'selected' : '' ?>>PPh 21 Tahunan (1721-A1)</option>
                            </select>
                        </div>

                        <!-- 2. KODE OBJEK PAJAK -->
                        <div class="md:col-span-2" id="wrap_kode_objek">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">Kode Objek Pajak</label>
                            <select id="kode_objek" name="kode_objek" data-old="<?= e(oldVal('kode_objek')) ?>" class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600" onchange="updateFormUI()">
                                <!-- Opsi diisi oleh JavaScript -->
                            </select>
                        </div>

                        <!-- 8. PENGHASILAN BRUTO -->
                        <div id="wrap_bruto" class="md:col-span-2">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">Penghasilan Bruto</label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                                <input type="text" name="penghasilan" value="<?= e(oldVal('penghasilan')) ?>" class="w-full rounded-xl border border-stone-300 bg-white py-3.5 pl-12 pr-4 text-base font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah" placeholder="0">
                            </div>
                        </div>

                        <!-- 3. JENIS PEGAWAI TIDAK TETAP -->
                        <div id="wrap_jenis_ptt" class="hidden md:col-span-2">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">Jenis Upah</label>
                            <select name="jenis_ptt" class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-emerald-600">
                                <option value="non_bulanan" <?= oldVal('jenis_ptt') == 'non_bulanan' ? 'selected' : '' ?>>Upah Pegawai Tidak Tetap Non Bulanan</option>
                                <option value="bulanan" <?= oldVal('jenis_ptt') == 'bulanan' ? 'selected' : '' ?>>Upah Pegawai Tidak Tetap Bulanan</option>
                            </select>
                        </div>

                        <!-- 4. SKEMA PENGHITUNGAN -->
                        <div id="wrap_skema" class="hidden md:col-span-1">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">Skema Penghitungan</label>
                            <select name="skema" class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-emerald-600">
                                <option value="gross" <?= oldVal('skema') == 'gross' ? 'selected' : '' ?>>Gross (Ditanggung Karyawan)</option>
                                <option value="gross_up" <?= oldVal('skema') == 'gross_up' ? 'selected' : '' ?>>Gross Up (Tunjangan Pajak)</option>
                            </select>
                        </div>

                        <!-- 9. PTKP -->
                        <div id="wrap_ptkp" class="hidden md:col-span-1">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">Status PTKP</label>
                            <select name="ptkp" class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-emerald-600">
                                <?php
                                $ptkpOptions = [
                                    'TK/0' => 'TK/0 (Tidak Kawin, 0 Tanggungan)',
                                    'TK/1' => 'TK/1 (Tidak Kawin, 1 Tanggungan)',
                                    'TK/2' => 'TK/2 (Tidak Kawin, 2 Tanggungan)',
                                    'TK/3' => 'TK/3 (Tidak Kawin, 3 Tanggungan)',
                                    'K/0'  => 'K/0 (Kawin, 0 Tanggungan)',
                                    'K/1'  => 'K/1 (Kawin, 1 Tanggungan)',
                                    'K/2'  => 'K/2 (Kawin, 2 Tanggungan)',
                                    'K/3'  => 'K/3 (Kawin, 3 Tanggungan)',
                                ];
                                foreach ($ptkpOptions as $val => $label):
                                ?>
                                    <option value="<?= $val ?>" <?= oldVal('ptkp', 'TK/0') == $val ? 'selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <!-- 10. GOLONGAN -->
                        <div id="wrap_golongan" class="hidden md:col-span-2">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">Golongan / Pangkat PNS</label>
                            <select name="golongan" class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-emerald-600">
                                <option value="I" <?= oldVal('golongan') == 'I' ? 'selected' : '' ?>>Golongan I / II (Tarif 0%)</option>
                                <option value="III" <?= oldVal('golongan') == 'III' ? 'selected' : '' ?>>Golongan III (Tarif 5%)</option>
                                <option value="IV" <?= oldVal('golongan') == 'IV' ? 'selected' : '' ?>>Golongan IV (Tarif 15%)</option>
                            </select>
                        </div>

                        <!-- 7. TRANSAKSI 2 TAHUN -->
                        <div id="wrap_transaksi_2_tahun" class="hidden md:col-span-2">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">Transaksi Dilakukan Dalam Kurun Waktu 2 Tahun?</label>
                            <select name="transaksi_2_tahun" class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-emerald-600">
                                <option value="tidak" <?= oldVal('transaksi_2_tahun', 'tidak') == 'tidak' ? 'selected' : '' ?>>Tidak</option>
                                <option value="ya" <?= oldVal('transaksi_2_tahun') == 'ya' ? 'selected' : '' ?>>Ya</option>
                            </select>
                        </div>

                        <!-- 5. AKUMULASI PENGHASILAN SEBELUMNYA -->
                        <div id="wrap_akumulasi" class="hidden md:col-span-2 bg-stone-50/80 p-4 rounded-xl border border-stone-200">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">Akumulasi Penghasilan Bruto Sebelumnya</label>
                            <select id="akumulasi_ada" name="akumulasi_ada" class="w-full rounded-xl border border-stone-300 bg-white p-3 text-sm text-slate-800 focus:ring-2 focus:ring-emerald-600" onchange="toggleNominal('akumulasi_ada', 'wrap_nominal_akumulasi')">
                                <option value="tidak" <?= oldVal('akumulasi_ada', 'tidak') == 'tidak' ? 'selected' : '' ?>>Tidak Ada</option>
                                <option value="ada" <?= oldVal('akumulasi_ada') == 'ada' ? 'selected' : '' ?>>Ada</option>
                            </select>
                            <div id="wrap_nominal_akumulasi" class="mt-3 <?= oldVal('akumulasi_ada') == 'ada' ? '' : 'hidden' ?>">
                                <label class="block text-xs font-bold text-slate-500 mb-1">Nominal Akumulasi (Rp)</label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                                    <input type="text" name="nominal_akumulasi" value="<?= e(oldVal('nominal_akumulasi')) ?>" class="w-full rounded-xl border border-stone-300 bg-white p-3 pl-11 text-sm text-slate-900 font-bold focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                                </div>
                            </div>
                        </div>

                        <!-- 6. PENGHASILAN YANG TELAH DIPOTONG -->
                        <div id="wrap_dipotong" class="hidden md:col-span-2 bg-stone-50/80 p-4 rounded-xl border border-stone-200">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">Pajak (PPh 21) yang telah dipotong pada Masa Pajak yang sama</label>
                            <select id="dipotong_ada" name="dipotong_ada" class="w-full rounded-xl border border-stone-300 bg-white p-3 text-sm text-slate-800 focus:ring-2 focus:ring-emerald-600" onchange="toggleNominal('dipotong_ada', 'wrap_nominal_dipotong')">
                                <option value="tidak" <?= oldVal('dipotong_ada', 'tidak') == 'tidak' ? 'selected' : '' ?>>Tidak Ada</option>
                                <option value="ada" <?= oldVal('dipotong_ada') == 'ada' ? 'selected' : '' ?>>Ada</option>
                            </select>
                            <div id="wrap_nominal_dipotong" class="mt-3 <?= oldVal('dipotong_ada') == 'ada' ? '' : 'hidden' ?>">
                                <label class="block text-xs font-bold text-slate-500 mb-1">Nominal Pajak Dipotong (Rp)</label>
                                <div class="relative">
                                    <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                                    <input type="text" name="nominal_dipotong" value="<?= e(oldVal('nominal_dipotong')) ?>" class="w-full rounded-xl border border-stone-300 bg-white p-3 pl-11 text-sm text-slate-900 font-bold focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- 11. FORM TAHUNAN (1721-A1) -->
                    <div id="wrap_tahunan" class="hidden space-y-5 mt-5">

                        <!-- A. Informasi Pegawai -->
                        <div class="bg-stone-50/70 p-5 rounded-xl border border-stone-200">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 border-b border-stone-200 pb-2.5 mb-4">A. Informasi Pegawai &amp; Masa Pajak</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase">Status PTKP</label>
                                    <select name="ptkp_tahunan" id="ptkp_tahunan" class="w-full rounded-lg border border-stone-300 bg-white p-2.5 text-xs font-medium text-slate-800 focus:ring-emerald-600 focus:border-emerald-600">
                                        <option value="54000000" <?= oldVal('ptkp_tahunan', '54000000') == '54000000' ? 'selected' : '' ?>>TK/0 - Rp 54.000.000</option>
                                        <option value="58500000" <?= oldVal('ptkp_tahunan') == '58500000' ? 'selected' : '' ?>>TK/1 atau K/0 - Rp 58.500.000</option>
                                        <option value="63000000" <?= oldVal('ptkp_tahunan') == '63000000' ? 'selected' : '' ?>>TK/2 atau K/1 - Rp 63.000.000</option>
                                        <option value="67500000" <?= oldVal('ptkp_tahunan') == '67500000' ? 'selected' : '' ?>>TK/3 atau K/2 - Rp 67.500.000</option>
                                        <option value="72000000" <?= oldVal('ptkp_tahunan') == '72000000' ? 'selected' : '' ?>>K/3 - Rp 72.000.000</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase">Status Perhitungan</label>
                                    <select name="status_perhitungan" id="status_perhitungan" class="w-full rounded-lg border border-stone-300 bg-white p-2.5 text-xs font-medium text-slate-800 focus:ring-emerald-600 focus:border-emerald-600">
                                        <option value="setahun" <?= oldVal('status_perhitungan', 'setahun') == 'setahun' ? 'selected' : '' ?>>Setahun</option>
                                        <option value="disetahunkan" <?= oldVal('status_perhitungan') == 'disetahunkan' ? 'selected' : '' ?>>Disetahunkan</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 mb-1 uppercase">Masa Penghasilan</label>
                                    <div class="flex gap-1.5">
                                        <?php
                                        $daftarBulan = [1=>'Jan', 2=>'Feb', 3=>'Mar', 4=>'Apr', 5=>'Mei', 6=>'Jun', 7=>'Jul', 8=>'Agu', 9=>'Sep', 10=>'Okt', 11=>'Nov', 12=>'Des'];
                                        ?>
                                        <select name="masa_awal" id="masa_awal" class="w-1/2 rounded-lg border border-stone-300 bg-white p-2.5 text-xs font-medium text-slate-800 focus:ring-emerald-600">
                                            <?php foreach ($daftarBulan as $num => $nama): ?>
                                                <option value="<?= $num ?>" <?= oldVal('masa_awal', 1) == $num ? 'selected' : '' ?>><?= $nama ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <select name="masa_akhir" id="masa_akhir" class="w-1/2 rounded-lg border border-stone-300 bg-white p-2.5 text-xs font-medium text-slate-800 focus:ring-emerald-600">
                                            <?php foreach ($daftarBulan as $num => $nama): ?>
                                                <option value="<?= $num ?>" <?= oldVal('masa_akhir', 12) == $num ? 'selected' : '' ?>><?= $nama ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- B. Penghasilan Bruto -->
                        <div class="bg-stone-50/70 p-5 rounded-xl border border-stone-200">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 border-b border-stone-200 pb-2.5 mb-4">B. Penghasilan Bruto</h3>
                            <div class="space-y-3">
                                <?php
                                $brutoItems = [
                                    't_gaji'      => '1. GAJI / PENSIUN',
                                    't_tunj_pph'  => '2. TUNJANGAN PPh',
                                    't_tunj_lain' => '3. TUNJANGAN LAINNYA, UANG LEMBUR DSB.',
                                    't_honor'     => '4. HONORARIUM DAN IMBALAN LAIN SEJENISNYA',
                                    't_premi'     => '5. PREMI ASURANSI DIBAYAR PEMBERI KERJA',
                                    't_natura'    => '6. PENERIMAAN DALAM BENTUK NATURA',
                                    't_bonus'     => '7. TANTIEM, BONUS, GRATIFIKASI, JASA PRODUKSI & THR'
                                ];
                                foreach ($brutoItems as $fieldName => $label):
                                ?>
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                        <label class="text-xs font-semibold text-slate-600"><?= e($label) ?></label>
                                        <input type="text" name="<?= $fieldName ?>" value="<?= e(oldVal($fieldName, '0')) ?>" class="w-full sm:w-48 rounded-lg border border-stone-300 bg-white p-2 text-xs text-right font-semibold text-slate-900 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah input-bruto-tahunan">
                                    </div>
                                <?php endforeach; ?>
                                <div class="pt-2 border-t border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                    <label class="text-xs font-extrabold text-slate-900">8. JUMLAH PENGHASILAN BRUTO (1 S.D. 7)</label>
                                    <input type="text" readonly id="t_jumlah_bruto" class="w-full sm:w-48 rounded-lg border border-emerald-200 bg-emerald-50/80 p-2 text-xs text-right font-extrabold text-emerald-900" value="0">
                                </div>
                            </div>
                        </div>

                        <!-- C. Pengurangan -->
                        <div class="bg-stone-50/70 p-5 rounded-xl border border-stone-200">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 border-b border-stone-200 pb-2.5 mb-4">C. Pengurangan</h3>
                            <div class="space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                    <label class="text-xs font-semibold text-slate-600">9. BIAYA JABATAN <span class="text-emerald-700 font-normal">(0 = otomatis 5%)</span></label>
                                    <input type="text" name="t_biaya_jabatan" value="<?= e(oldVal('t_biaya_jabatan', '0')) ?>" class="w-full sm:w-48 rounded-lg border border-stone-300 bg-white p-2 text-xs text-right font-semibold text-slate-900 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah input-pengurangan-tahunan">
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                    <label class="text-xs font-semibold text-slate-600">10. IURAN PENSIUN / THT / JHT</label>
                                    <input type="text" name="t_iuran" value="<?= e(oldVal('t_iuran', '0')) ?>" class="w-full sm:w-48 rounded-lg border border-stone-300 bg-white p-2 text-xs text-right font-semibold text-slate-900 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah input-pengurangan-tahunan">
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                    <label class="text-xs font-semibold text-slate-600">11. ZAKAT / SUMBANGAN KEAGAMAAN</label>
                                    <input type="text" name="t_zakat" value="<?= e(oldVal('t_zakat', '0')) ?>" class="w-full sm:w-48 rounded-lg border border-stone-300 bg-white p-2 text-xs text-right font-semibold text-slate-900 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah input-pengurangan-tahunan">
                                </div>
                                <div class="pt-2 border-t border-stone-200 flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                    <label class="text-xs font-extrabold text-slate-900">12. JUMLAH PENGURANGAN (9 S.D. 11)</label>
                                    <input type="text" readonly id="t_jumlah_pengurangan" class="w-full sm:w-48 rounded-lg border border-stone-200 bg-stone-100 p-2 text-xs text-right font-extrabold text-slate-800" value="0">
                                </div>
                            </div>
                        </div>

                        <!-- D. Penghitungan PPh Pasal 21 -->
                        <div class="bg-stone-50/70 p-5 rounded-xl border border-stone-200">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 border-b border-stone-200 pb-2.5 mb-4">D. Penghitungan PPh Pasal 21</h3>
                            <div class="space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                    <label class="text-xs font-semibold text-slate-600">13. PENGHASILAN NETO (8 &minus; 12)</label>
                                    <input type="text" readonly id="t_neto" class="w-full sm:w-48 rounded-lg border border-stone-200 bg-stone-100 p-2 text-xs text-right font-bold text-slate-800" value="0">
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                    <label class="text-xs font-semibold text-slate-600">14. PENGHASILAN NETO MASA SEBELUMNYA</label>
                                    <input type="text" name="t_neto_sebelumnya" value="<?= e(oldVal('t_neto_sebelumnya', '0')) ?>" class="w-full sm:w-48 rounded-lg border border-stone-300 bg-white p-2 text-xs text-right font-semibold text-slate-900 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah input-tahunan-lain">
                                </div>
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1.5">
                                    <label class="text-xs font-semibold text-slate-600">15. PPh PASAL 21 YANG TELAH DIPOTONG SEBELUMNYA</label>
                                    <input type="text" name="t_pph_sebelumnya" value="<?= e(oldVal('t_pph_sebelumnya', '0')) ?>" class="w-full sm:w-48 rounded-lg border border-stone-300 bg-white p-2 text-xs text-right font-semibold text-slate-900 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah input-tahunan-lain">
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-6 mt-6 border-t border-stone-100 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="flex-1 bg-slate-900 hover:bg-emerald-700 text-white font-bold py-3.5 px-6 rounded-xl shadow-sm hover:shadow transition-all duration-200 flex justify-center items-center gap-2 text-sm cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span>Hitung PPh 21</span>
                        </button>
                        <a href="<?= $baseUrl ?>/kalkulator/pph21.php" class="px-5 py-3.5 bg-stone-100 hover:bg-stone-200/80 text-slate-700 font-bold text-sm rounded-xl text-center transition-colors">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- KOLOM KANAN: RINCIAN HASIL ALA STRUK MODERN (5 Kolom) -->
            <div class="lg:col-span-5 lg:sticky lg:top-24">
                <?php
                    $tampilBruto = $bruto ?? 0;
                    $tampilPajak = $hasilPajak ?? 0;
                    $nilaiBersih = max(0, $tampilBruto - max(0, $tampilPajak));
                ?>

                <div id="hasilPerhitungan" class="bg-stone-100/90 border border-stone-200/90 rounded-2xl p-6 sm:p-8 relative shadow-xs">
                    <div class="text-center pb-5">
                        <h2 class="text-lg font-extrabold text-slate-900 underline decoration-2 decoration-slate-900 underline-offset-4">
                            Rincian Hasil
                        </h2>
                        <?php if ($hasilPajak !== null): ?>
                            <p class="text-xs font-semibold text-emerald-700 mt-2"><?= e($keteranganTarif) ?></p>
                        <?php else: ?>
                            <p class="text-xs text-slate-400 mt-2">Masukkan data di samping untuk melihat simulasi</p>
                        <?php endif; ?>
                    </div>

                    <!-- Rincian Angka -->
                    <div class="space-y-3.5 text-sm pt-2">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Penghasilan Bruto</span>
                            <span class="font-bold text-slate-900">Rp <?= number_format($tampilBruto, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Tarif Efektif / Progresif</span>
                            <span class="font-bold text-slate-900">
                                <?= $tarifTampil !== null ? e($tarifTampil) : '-' ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Potongan PPh 21</span>
                            <span class="font-extrabold <?= $tampilPajak < 0 ? 'text-emerald-700' : 'text-rose-600' ?>">
                                <?= $tampilPajak < 0 ? '-Rp ' . number_format(abs($tampilPajak), 0, ',', '.') . ' (Lebih Bayar)' : 'Rp ' . number_format($tampilPajak, 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>

                    <!-- Garis Sobekan Struk (Ticket Divider) -->
                    <div class="relative my-6 flex items-center">
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-r border-stone-200 -ml-9 sm:-ml-11"></div>
                        <div class="flex-1 border-t-2 border-dashed border-stone-300 mx-2"></div>
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-l border-stone-200 -mr-9 sm:-mr-11"></div>
                    </div>

                    <!-- Total Penghasilan Bersih -->
                    <div class="pt-1">
                        <span class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">
                            Penghasilan Bersih Diterima
                        </span>
                        <div class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                            Rp <?= number_format($nilaiBersih, 0, ',', '.') ?>
                        </div>
                    </div>

                    <!-- Detail Dasar Hukum & Langkah Hitung -->
                    <?php if ($hasilPajak !== null): ?>
                        <div class="mt-6 pt-4 border-t border-stone-200/80 space-y-2">
                            <p class="text-xs font-bold text-slate-700"><?= e($keteranganTarif) ?></p>
                            <div class="text-[11px] text-slate-600 font-mono bg-white/80 p-3 rounded-xl border border-stone-200/80 leading-relaxed">
                                <?= $langkahHitung ?>
                            </div>
                            <p class="text-[11px] italic text-slate-400 pt-1">
                                *Dasar Hukum: <?= e($dasarHukum) ?>
                            </p>
                            <?= formUnduhExcel('pph21', $_POST) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-[11px] italic text-slate-400 mt-6">
                            *Simulasi mengacu pada ketentuan PP 58/2023, PMK 168/2023, dan UU HPP.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const opsiKodeObjek = {
        bulanan: [
            { value: '21-100-01', label: '21-100-01 (Pegawai Tetap)' },
            { value: '21-100-02', label: '21-100-02 (Penerima Pensiun Berkala)' }
        ],
        final: [
            { value: '21-401-01', label: '21-401-01 (Uang Pesangon yang Dibayarkan Sekaligus)' },
            { value: '21-401-02', label: '21-401-02 (Uang Manfaat Pensiun, THT, atau JHT yang Dibayarkan Sekaligus)' },
            { value: '21-402-01', label: '21-402-01 (Honorarium atau Imbalan Lain Pejabat Negara, PNS, TNI/POLRI)' }
        ],
        tidak_final: [
            { value: '21-100-03', label: '21-100-03 (Upah Pegawai Tidak Tetap atau Tenaga Kerja Lepas)' },
            { value: '21-100-04', label: '21-100-04 (Imbalan kepada Distributor Pemasaran Berjenjang / MLM)' },
            { value: '21-100-05', label: '21-100-05 (Imbalan kepada Agen Asuransi)' },
            { value: '21-100-06', label: '21-100-06 (Imbalan kepada Penjaja Barang Dagangan)' },
            { value: '21-100-07', label: '21-100-07 (Imbalan kepada Tenaga Ahli)' },
            { value: '21-100-08', label: '21-100-08 (Imbalan kepada Seniman / Pelaku Hiburan)' },
            { value: '21-100-09', label: '21-100-09 (Imbalan kepada Bukan Pegawai Lainnya)' },
            { value: '21-100-10', label: '21-100-10 (Imbalan kepada Anggota Dewan Komisaris / Pengawas)' },
            { value: '21-100-11', label: '21-100-11 (Imbalan kepada Mantan Pegawai: Jasa Produksi, Tantiem, Bonus)' },
            { value: '21-100-12', label: '21-100-12 (Penarikan Dana Pensiun oleh Pegawai)' },
            { value: '21-100-13', label: '21-100-13 (Imbalan kepada Peserta Kegiatan: Lomba, Rapat, Seminar, dll.)' }
        ]
    };

    function populateKodeObjek(jenis, preserveOld = false) {
        const selectObjek = document.getElementById('kode_objek');
        const oldKode = selectObjek.dataset.old || '';
        const list = opsiKodeObjek[jenis] || [];

        selectObjek.innerHTML = '';
        list.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.value;
            opt.textContent = item.label;
            if (preserveOld && item.value === oldKode) {
                opt.selected = true;
            }
            selectObjek.appendChild(opt);
        });
    }

    function toggleNominal(selectId, wrapId) {
        const val = document.getElementById(selectId).value;
        document.getElementById(wrapId).classList.toggle('hidden', val !== 'ada');
    }

    function updateFormUI(isInitial = false) {
        const jenis = document.getElementById('jenis_pemotongan').value;
        const selectObjek = document.getElementById('kode_objek');

        const allWraps = [
            'wrap_kode_objek', 'wrap_bruto', 'wrap_jenis_ptt', 'wrap_skema',
            'wrap_ptkp', 'wrap_golongan', 'wrap_transaksi_2_tahun',
            'wrap_akumulasi', 'wrap_dipotong', 'wrap_tahunan'
        ];
        allWraps.forEach(id => document.getElementById(id).classList.add('hidden'));

        if (jenis === 'tahunan') {
            document.getElementById('wrap_tahunan').classList.remove('hidden');
            hitungPreviewTahunan();
            return;
        }

        document.getElementById('wrap_kode_objek').classList.remove('hidden');
        document.getElementById('wrap_bruto').classList.remove('hidden');

        if (isInitial || !opsiKodeObjek[jenis]?.some(o => o.value === selectObjek.value)) {
            populateKodeObjek(jenis, isInitial);
        }

        const kode = selectObjek.value;

        if (jenis === 'bulanan') {
            document.getElementById('wrap_skema').classList.remove('hidden');
            document.getElementById('wrap_ptkp').classList.remove('hidden');
            document.getElementById('wrap_dipotong').classList.remove('hidden');
        } else if (jenis === 'final') {
            if (kode === '21-401-01' || kode === '21-401-02') {
                document.getElementById('wrap_transaksi_2_tahun').classList.remove('hidden');
                document.getElementById('wrap_akumulasi').classList.remove('hidden');
            } else if (kode === '21-402-01') {
                document.getElementById('wrap_golongan').classList.remove('hidden');
            }
        } else if (jenis === 'tidak_final') {
            if (kode === '21-100-03') {
                document.getElementById('wrap_jenis_ptt').classList.remove('hidden');
            } else if (kode === '21-100-10') {
                document.getElementById('wrap_skema').classList.remove('hidden');
                document.getElementById('wrap_ptkp').classList.remove('hidden');
                document.getElementById('wrap_dipotong').classList.remove('hidden');
            }
        }
    }

    function parseNum(str) {
        const clean = String(str || '').replace(/[^0-9]/g, '');
        return clean !== '' ? parseFloat(clean) : 0;
    }

    function formatId(num) {
        return new Intl.NumberFormat('id-ID').format(Math.round(num));
    }

    function hitungPreviewTahunan() {
        let totalBruto = 0;
        document.querySelectorAll('.input-bruto-tahunan').forEach(el => {
            totalBruto += parseNum(el.value);
        });
        document.getElementById('t_jumlah_bruto').value = formatId(totalBruto);

        const awal = parseInt(document.getElementById('masa_awal').value || '1', 10);
        const akhir = Math.max(awal, parseInt(document.getElementById('masa_akhir').value || '12', 10));
        const jmlBulan = Math.max(1, akhir - awal + 1);

        const inputBj = parseNum(document.querySelector('input[name="t_biaya_jabatan"]').value);
        const bj = inputBj > 0 ? inputBj : Math.min(totalBruto * 0.05, 500000 * jmlBulan);
        const iuran = parseNum(document.querySelector('input[name="t_iuran"]').value);
        const zakat = parseNum(document.querySelector('input[name="t_zakat"]').value);

        const totalKurang = bj + iuran + zakat;
        document.getElementById('t_jumlah_pengurangan').value = formatId(totalKurang);
        document.getElementById('t_neto').value = formatId(Math.max(0, totalBruto - totalKurang));
    }

    document.querySelectorAll('.input-rupiah').forEach(input => {
        input.addEventListener('input', function () {
            const raw = this.value.replace(/[^0-9]/g, '');
            this.value = raw !== '' ? new Intl.NumberFormat('id-ID').format(raw) : '';
            if (document.getElementById('jenis_pemotongan').value === 'tahunan') {
                hitungPreviewTahunan();
            }
        });
    });

    ['masa_awal', 'masa_akhir'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', hitungPreviewTahunan);
    });

    document.addEventListener('DOMContentLoaded', () => {
        updateFormUI(true);
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>