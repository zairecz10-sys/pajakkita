<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/export_excel_form.php';

function parseRupiahPph4($val) {
    $clean = preg_replace('/[^0-9]/', '', (string) $val);
    return $clean !== '' ? (float) $clean : 0.0;
}

function formatPersenPph4($desimal) {
    if ($desimal <= 0) {
        return '0';
    }
    $formatted = rtrim(rtrim(number_format($desimal * 100, 2, ',', '.'), '0'), ',');
    return $formatted !== '' ? $formatted : '0';
}

function oldPph4($key, $default = '') {
    return $_POST[$key] ?? $default;
}

$masterObjekPPh4 = [
    // A. PPh Final UMKM (PP No. 55 Tahun 2022)
    '28-423-01' => ['nama' => 'Peredaran Bruto Tertentu / UMKM (0,5% dengan Bebas Rp 500 Jt WP OP)', 'tarif' => 0.005, 'umkm' => true, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 55 Tahun 2022'],

    // B. Tanah, Bangunan & Jasa Konstruksi
    '28-403-01' => ['nama' => 'Persewaan Tanah dan/atau Bangunan (PP 34/2017)', 'tarif' => 0.10, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 34 Tahun 2017'],
    '28-402-01' => ['nama' => 'Pengalihan Hak atas Tanah dan/atau Bangunan — Umum', 'tarif' => 0.025, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 34 Tahun 2016'],
    '28-402-02' => ['nama' => 'Pengalihan Rumah Sederhana / Rusun Sederhana (Pengembang)', 'tarif' => 0.01, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 34 Tahun 2016'],
    '28-409-01' => ['nama' => 'Jasa Pelaksanaan Konstruksi — Kualifikasi Kecil / Sertifikat Standar', 'tarif' => 0.0175, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 9 Tahun 2022'],
    '28-409-02' => ['nama' => 'Jasa Pelaksanaan Konstruksi — Kualifikasi Menengah & Besar', 'tarif' => 0.0265, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 9 Tahun 2022'],
    '28-409-03' => ['nama' => 'Jasa Pelaksanaan Konstruksi — Tanpa Sertifikat / Kualifikasi', 'tarif' => 0.04, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 9 Tahun 2022'],
    '28-409-04' => ['nama' => 'Jasa Konsultansi Konstruksi — Memiliki Sertifikat', 'tarif' => 0.035, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 9 Tahun 2022'],
    '28-409-05' => ['nama' => 'Jasa Konsultansi Konstruksi — Tanpa Sertifikat', 'tarif' => 0.06, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 9 Tahun 2022'],
    '28-409-06' => ['nama' => 'Pekerjaan Konstruksi Terintegrasi (EPC) — Memiliki Sertifikat', 'tarif' => 0.0265, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 9 Tahun 2022'],
    '28-409-07' => ['nama' => 'Pekerjaan Konstruksi Terintegrasi (EPC) — Tanpa Sertifikat', 'tarif' => 0.04, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 9 Tahun 2022'],

    // C. Dividen, Bunga, Saham & Hadiah Undian
    '28-419-01' => ['nama' => 'Dividen yang Diterima WP Orang Pribadi Dalam Negeri', 'tarif' => 0.10, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. UU HPP'],
    '28-404-01' => ['nama' => 'Bunga Deposito / Tabungan dan Diskonto SBI (> Rp 7,5 Jt)', 'tarif' => 0.20, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 123 Tahun 2015'],
    '28-401-01' => ['nama' => 'Bunga / Diskonto Obligasi dan SUN (PP 91/2021)', 'tarif' => 0.10, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 91 Tahun 2021'],
    '28-405-01' => ['nama' => 'Hadiah Undian (Penyelenggaraan Undian)', 'tarif' => 0.25, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 132 Tahun 2000'],
    '28-407-01' => ['nama' => 'Penjualan Saham di Bursa Efek — Bukan Saham Pendiri', 'tarif' => 0.001, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 14 Tahun 1997'],
    '28-407-02' => ['nama' => 'Penjualan Saham di Bursa Efek — Saham Pendiri', 'tarif' => 0.006, 'umkm' => false, 'dasar' => 'UU PPh Pasal 4 ayat (2) jo. PP No. 14 Tahun 1997'],
];

$nilaiTransaksi     = 0;
$dppKenaPajak       = 0;
$hasilPajak         = null;
$kodeObjek          = null;
$persenEfektifLabel = null;
$keteranganTarif    = '';
$langkahHitung      = '';
$dasarHukum         = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeDipilih    = $_POST['kode_objek'] ?? '28-423-01';
    $nilaiTransaksi = parseRupiahPph4($_POST['nilai_transaksi'] ?? 0);
    $jenisWpUmkm    = $_POST['jenis_wp_umkm'] ?? 'op';
    $akumulasiOmzet = parseRupiahPph4($_POST['akumulasi_omzet'] ?? 0);

    if (isset($masterObjekPPh4[$kodeDipilih])) {
        $obj        = $masterObjekPPh4[$kodeDipilih];
        $kodeObjek  = $kodeDipilih;
        $dasarHukum = $obj['dasar'];

        if ($obj['umkm']) {
            if ($jenisWpUmkm === 'op') {
                $batasBebasPajak    = 500000000;
                $sisaKuotaBebas     = max(0, $batasBebasPajak - $akumulasiOmzet);
                $dppKenaPajak       = max(0, $nilaiTransaksi - $sisaKuotaBebas);
                $hasilPajak         = floor($dppKenaPajak * 0.005);
                $persenEfektifLabel = $dppKenaPajak > 0 ? '0,5' : '0';
                $keteranganTarif    = 'PPh Final UMKM WP Orang Pribadi (Tarif 0,5% di atas Omzet Rp 500 Juta/Tahun)';

                $langkahHitung = "Objek: {$kodeObjek} — UMKM WP Orang Pribadi<br>"
                    . "Akumulasi Omzet Sebelumnya: Rp " . number_format($akumulasiOmzet, 0, ',', '.') . "<br>"
                    . "Omzet Bulan Ini: Rp " . number_format($nilaiTransaksi, 0, ',', '.') . "<br>"
                    . "Sisa Kuota Bebas Pajak (dari Rp 500 Jt): Rp " . number_format($sisaKuotaBebas, 0, ',', '.') . "<br>"
                    . "DPP Kena Pajak Bulan Ini: Rp " . number_format($dppKenaPajak, 0, ',', '.') . "<br>"
                    . "Perhitungan: Rp " . number_format($dppKenaPajak, 0, ',', '.') . " &times; 0,5%<br>"
                    . "<strong>PPh Final Pasal 4(2) Terutang: Rp " . number_format($hasilPajak, 0, ',', '.') . "</strong>";
            } else {
                $dppKenaPajak       = $nilaiTransaksi;
                $hasilPajak         = floor($dppKenaPajak * 0.005);
                $persenEfektifLabel = '0,5';
                $keteranganTarif    = 'PPh Final UMKM WP Badan (Tarif 0,5% dari Seluruh Peredaran Bruto)';

                $langkahHitung = "Objek: {$kodeObjek} — UMKM WP Badan<br>"
                    . "Omzet Bulan Ini (DPP): Rp " . number_format($dppKenaPajak, 0, ',', '.') . "<br>"
                    . "Tarif PPh Final UMKM: 0,5%<br>"
                    . "Perhitungan: Rp " . number_format($dppKenaPajak, 0, ',', '.') . " &times; 0,5%<br>"
                    . "<strong>PPh Final Pasal 4(2) Terutang: Rp " . number_format($hasilPajak, 0, ',', '.') . "</strong>";
            }
        } else {
            $dppKenaPajak       = $nilaiTransaksi;
            $hasilPajak         = floor($dppKenaPajak * $obj['tarif']);
            $persenEfektifLabel = formatPersenPph4($obj['tarif']);
            $keteranganTarif    = $obj['nama'] . " (Tarif {$persenEfektifLabel}%)";

            $langkahHitung = "Objek: {$kodeObjek} — {$obj['nama']}<br>"
                . "Nilai Transaksi / DPP: Rp " . number_format($dppKenaPajak, 0, ',', '.') . "<br>"
                . "Tarif PPh Final: {$persenEfektifLabel}%<br>"
                . "Perhitungan: Rp " . number_format($dppKenaPajak, 0, ',', '.') . " &times; {$persenEfektifLabel}%<br>"
                . "<strong>PPh Final Pasal 4(2) Terutang: Rp " . number_format($hasilPajak, 0, ',', '.') . "</strong>";
        }
    }
}

$pageTitle  = 'Kalkulator PPh Pasal 4 Ayat (2) — PajakKita';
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
            <a href="<?= $baseUrl ?>/kalkulator/pph21.php" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-stone-200/70 transition-colors">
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
            <a href="<?= $baseUrl ?>/kalkulator/pph4-ayat2.php" class="px-4 py-2 rounded-xl text-sm font-extrabold bg-slate-900 text-white shadow-xs">
                PPh Pasal 4(2)
            </a>
        </div>

        <!-- Layout 2 Kolom: Kiri Form (7 Kolom), Kanan Rincian Struk (5 Kolom) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- KOLOM KIRI: FORM INPUT PPH PASAL 4 AYAT (2) -->
            <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-2xl border border-stone-200/90 shadow-sm">
                <div class="mb-6 pb-5 border-b border-stone-100">
                    <span class="inline-block px-2.5 py-1 bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider rounded-md mb-2">
                        PPh Final &amp; UMKM 0,5% (PP 55/2022)
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kalkulator PPh Pasal 4 Ayat (2)</h1>
                    <p class="text-sm text-slate-500 mt-1">Hitung PPh Final atas omzet UMKM, sewa tanah/bangunan, jasa konstruksi, dividen WP OP, hingga deposito.</p>
                </div>

                <form action="" method="POST" id="formPPh4" class="space-y-6">

                    <!-- 1. Kode Objek Pajak (Custom Searchable Dropdown) -->
                    <div class="relative" id="dropdown_objek_container">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Jenis Penghasilan / Kode Objek PPh Final
                        </label>

                        <input type="hidden" name="kode_objek" id="kode_objek" value="<?= e(oldPph4('kode_objek', '28-423-01')) ?>" required>

                        <button type="button" id="dropdown_trigger"
                                class="w-full flex items-center justify-between gap-3 rounded-xl border border-stone-300 bg-white px-4 py-3.5 text-left text-sm font-semibold text-slate-800 hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors cursor-pointer">
                            <span id="dropdown_selected_text" class="truncate text-slate-500">
                                -- Pilih Objek PPh Final Pasal 4 Ayat (2) --
                            </span>
                            <svg id="dropdown_arrow" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div id="dropdown_menu" class="hidden absolute left-0 right-0 z-30 mt-2 bg-white rounded-xl border border-stone-200 shadow-xl overflow-hidden">
                            <div class="p-2.5 bg-stone-50 border-b border-stone-200">
                                <div class="relative">
                                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <input type="text" id="filter_objek" placeholder="Cari objek (misal: UMKM, sewa, konstruksi, tanah, dividen, deposito)..."
                                           class="w-full rounded-lg border border-stone-300 bg-white pl-9 pr-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                </div>
                            </div>

                            <div id="dropdown_list" class="max-h-72 overflow-y-auto divide-y divide-stone-100"></div>
                            <div id="dropdown_empty" class="hidden py-6 text-center text-xs text-slate-400">
                                Objek PPh Final tidak ditemukan.
                            </div>
                        </div>

                        <!-- Info Pill Ringkas -->
                        <div id="info_objek_badge" class="hidden mt-2.5 flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2.5 py-1 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold">
                                Tarif Normal: <span id="badge_tarif">-</span>
                            </span>
                            <span class="px-2.5 py-1 rounded-md bg-stone-100 border border-stone-200 text-slate-700 font-semibold">
                                Sifat: Final (Tidak Dapat Dikreditkan)
                            </span>
                        </div>
                    </div>

                    <!-- PANEL KHUSUS UMKM PP 55/2022 -->
                    <div id="wrap_umkm_panel" class="bg-emerald-50/60 p-5 rounded-xl border border-emerald-200/80 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-emerald-900">
                                Pengaturan Wajib Pajak UMKM (PP 55/2022)
                            </span>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 mb-1.5">Status Subjek Pajak UMKM</label>
                            <select name="jenis_wp_umkm" id="jenis_wp_umkm" onchange="toggleAkumulasiUmkm()"
                                    class="w-full rounded-lg border border-stone-300 bg-white p-3 text-xs font-bold text-slate-800 focus:ring-2 focus:ring-emerald-600">
                                <option value="op" <?= oldPph4('jenis_wp_umkm', 'op') == 'op' ? 'selected' : '' ?>>WP Orang Pribadi — Bebas Pajak untuk Omzet s.d. Rp 500 Juta/Tahun</option>
                                <option value="badan" <?= oldPph4('jenis_wp_umkm') == 'badan' ? 'selected' : '' ?>>WP Badan (CV, Firma, Koperasi, PT) — Tarif 0,5% dari Seluruh Omzet</option>
                            </select>
                        </div>

                        <div id="wrap_akumulasi_umkm">
                            <label for="akumulasi_omzet" class="block text-[11px] font-bold text-slate-700 mb-1">
                                Akumulasi Omzet dari Bulan Januari s.d. Bulan Sebelumnya
                            </label>
                            <div class="relative">
                                <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                <input type="text" name="akumulasi_omzet" id="akumulasi_omzet" value="<?= e(oldPph4('akumulasi_omzet', '0')) ?>"
                                       class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                            </div>
                            <p class="text-[11px] text-emerald-800 mt-1.5">
                                Sistem otomatis memotong kuota bebas pajak <strong>Rp 500.000.000</strong> sebelum mengenakan tarif 0,5%.
                            </p>
                        </div>
                    </div>

                    <!-- 2. Jumlah Penghasilan Bruto / Omzet / Nilai Transaksi -->
                    <div>
                        <label for="nilai_transaksi" id="label_nilai_transaksi" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Peredaran Bruto (Omzet) Bulan Ini / Nilai Transaksi
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                            <input type="text" name="nilai_transaksi" id="nilai_transaksi" required value="<?= e(oldPph4('nilai_transaksi')) ?>"
                                   class="w-full rounded-xl border border-stone-300 bg-white py-3.5 pl-12 pr-4 text-base font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah" placeholder="0">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1.5">
                            Masukkan nilai bruto transaksi / omzet masa pajak (tidak termasuk PPN).
                        </p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-3 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="flex-1 bg-slate-900 hover:bg-emerald-700 text-white font-bold py-3.5 px-6 rounded-xl shadow-sm hover:shadow transition-all duration-200 flex justify-center items-center gap-2 text-sm cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span>Hitung PPh Pasal 4(2)</span>
                        </button>
                        <a href="<?= $baseUrl ?>/kalkulator/pph4-ayat2.php" class="px-5 py-3.5 bg-stone-100 hover:bg-stone-200/80 text-slate-700 font-bold text-sm rounded-xl text-center transition-colors">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- KOLOM KANAN: RINCIAN HASIL ALA STRUK MODERN (5 Kolom) -->
            <div class="lg:col-span-5 lg:sticky lg:top-24">
                <?php
                    $tampilBruto   = $nilaiTransaksi ?? 0;
                    $tampilDppKena = $dppKenaPajak ?? 0;
                    $tampilPajak   = $hasilPajak ?? 0;
                    $nilaiBersih   = max(0, $tampilBruto - $tampilPajak);
                ?>

                <div id="hasilPerhitungan" class="bg-stone-100/90 border border-stone-200/90 rounded-2xl p-6 sm:p-8 relative shadow-xs">
                    <div class="text-center pb-5">
                        <h2 class="text-lg font-extrabold text-slate-900 underline decoration-2 decoration-slate-900 underline-offset-4">
                            Rincian Hasil
                        </h2>
                        <?php if ($kodeObjek !== null): ?>
                            <p class="text-xs font-semibold text-emerald-700 mt-2">Kode Objek <?= e($kodeObjek) ?> (PPh Final)</p>
                        <?php else: ?>
                            <p class="text-xs text-slate-400 mt-2">Masukkan data di samping untuk melihat simulasi</p>
                        <?php endif; ?>
                    </div>

                    <!-- Rincian Angka -->
                    <div class="space-y-3.5 text-sm pt-2">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Nilai Transaksi / Omzet</span>
                            <span class="font-bold text-slate-900">Rp <?= number_format($tampilBruto, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">DPP Kena Pajak</span>
                            <span class="font-bold text-slate-900">Rp <?= number_format($tampilDppKena, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Tarif Efektif Berlaku</span>
                            <span class="font-bold text-slate-900">
                                <?= $persenEfektifLabel !== null ? e($persenEfektifLabel) . '%' : '-' ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">PPh Final Pasal 4(2)</span>
                            <span class="font-extrabold text-rose-600">Rp <?= number_format($tampilPajak, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <!-- Garis Sobekan Struk (Ticket Divider) -->
                    <div class="relative my-6 flex items-center">
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-r border-stone-200 -ml-9 sm:-ml-11"></div>
                        <div class="flex-1 border-t-2 border-dashed border-stone-300 mx-2"></div>
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-l border-stone-200 -mr-9 sm:-mr-11"></div>
                    </div>

                    <!-- Total Nilai Bersih Setelah PPh Final -->
                    <div class="pt-1">
                        <span class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">
                            Nilai Bersih Setelah PPh Final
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
                            <?= formUnduhExcel('pph4-ayat2', $_POST) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-[11px] italic text-slate-400 mt-6">
                            *PPh Pasal 4 ayat (2) bersifat final dan pelunasannya selesai pada saat pemotongan/penyetoran.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const daftarObjekPPh4 = [
        { kategori: 'A. PPh Final UMKM (PP No. 55 Tahun 2022)', items: [
            { kode: '28-423-01', nama: 'Peredaran Bruto Tertentu / UMKM (0,5% dengan Bebas Rp 500 Jt WP OP)', tarif: '0,5%', umkm: true },
        ]},
        { kategori: 'B. Tanah, Bangunan & Jasa Konstruksi', items: [
            { kode: '28-403-01', nama: 'Persewaan Tanah dan/atau Bangunan (PP 34/2017)', tarif: '10%', umkm: false },
            { kode: '28-402-01', nama: 'Pengalihan Hak atas Tanah dan/atau Bangunan — Umum', tarif: '2,5%', umkm: false },
            { kode: '28-402-02', nama: 'Pengalihan Rumah Sederhana / Rusun Sederhana (Pengembang)', tarif: '1%', umkm: false },
            { kode: '28-409-01', nama: 'Jasa Pelaksanaan Konstruksi — Kualifikasi Kecil / Sertifikat Standar', tarif: '1,75%', umkm: false },
            { kode: '28-409-02', nama: 'Jasa Pelaksanaan Konstruksi — Kualifikasi Menengah & Besar', tarif: '2,65%', umkm: false },
            { kode: '28-409-03', nama: 'Jasa Pelaksanaan Konstruksi — Tanpa Sertifikat / Kualifikasi', tarif: '4%', umkm: false },
            { kode: '28-409-04', nama: 'Jasa Konsultansi Konstruksi — Memiliki Sertifikat', tarif: '3,5%', umkm: false },
            { kode: '28-409-05', nama: 'Jasa Konsultansi Konstruksi — Tanpa Sertifikat', tarif: '6%', umkm: false },
            { kode: '28-409-06', nama: 'Pekerjaan Konstruksi Terintegrasi (EPC) — Memiliki Sertifikat', tarif: '2,65%', umkm: false },
            { kode: '28-409-07', nama: 'Pekerjaan Konstruksi Terintegrasi (EPC) — Tanpa Sertifikat', tarif: '4%', umkm: false },
        ]},
        { kategori: 'C. Dividen, Bunga, Saham & Hadiah Undian', items: [
            { kode: '28-419-01', nama: 'Dividen yang Diterima WP Orang Pribadi Dalam Negeri', tarif: '10%', umkm: false },
            { kode: '28-404-01', nama: 'Bunga Deposito / Tabungan dan Diskonto SBI (> Rp 7,5 Jt)', tarif: '20%', umkm: false },
            { kode: '28-401-01', nama: 'Bunga / Diskonto Obligasi dan SUN (PP 91/2021)', tarif: '10%', umkm: false },
            { kode: '28-405-01', nama: 'Hadiah Undian (Penyelenggaraan Undian)', tarif: '25%', umkm: false },
            { kode: '28-407-01', nama: 'Penjualan Saham di Bursa Efek — Bukan Saham Pendiri', tarif: '0,1%', umkm: false },
            { kode: '28-407-02', nama: 'Penjualan Saham di Bursa Efek — Saham Pendiri', tarif: '0,6%', umkm: false },
        ]}
    ];

    const containerDropdown = document.getElementById('dropdown_objek_container');
    const triggerBtn = document.getElementById('dropdown_trigger');
    const menuPanel = document.getElementById('dropdown_menu');
    const arrowIcon = document.getElementById('dropdown_arrow');
    const listContainer = document.getElementById('dropdown_list');
    const emptyState = document.getElementById('dropdown_empty');
    const filterInput = document.getElementById('filter_objek');
    const hiddenInput = document.getElementById('kode_objek');
    const selectedText = document.getElementById('dropdown_selected_text');

    const infoBadge = document.getElementById('info_objek_badge');
    const badgeTarif = document.getElementById('badge_tarif');
    const wrapUmkmPanel = document.getElementById('wrap_umkm_panel');
    const labelNilaiTransaksi = document.getElementById('label_nilai_transaksi');

    function renderList(keyword = '') {
        listContainer.innerHTML = '';
        const q = keyword.toLowerCase().trim();
        let totalMatch = 0;

        daftarObjekPPh4.forEach(group => {
            const matchedItems = group.items.filter(item =>
                item.kode.toLowerCase().includes(q) || item.nama.toLowerCase().includes(q)
            );

            if (matchedItems.length > 0) {
                totalMatch += matchedItems.length;
                const header = document.createElement('div');
                header.className = 'px-3.5 py-2 bg-stone-50/90 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 sticky top-0';
                header.textContent = group.kategori;
                listContainer.appendChild(header);

                matchedItems.forEach(item => {
                    const isSelected = hiddenInput.value === item.kode;
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = `w-full px-3.5 py-2.5 text-left flex items-start justify-between gap-3 hover:bg-emerald-50/80 transition-colors cursor-pointer ${isSelected ? 'bg-emerald-50' : ''}`;
                    btn.innerHTML = `
                        <div class="text-xs leading-relaxed">
                            <span class="font-extrabold text-slate-900">${item.kode}</span>
                            <span class="text-slate-600"> - ${item.nama}</span>
                        </div>
                        <span class="shrink-0 px-2 py-0.5 rounded bg-stone-100 text-slate-700 font-bold text-[11px]">
                            ${item.tarif}
                        </span>
                    `;
                    btn.addEventListener('click', () => pilihObjek(item));
                    listContainer.appendChild(btn);
                });
            }
        });

        emptyState.classList.toggle('hidden', totalMatch > 0);
    }

    function pilihObjek(item) {
        hiddenInput.value = item.kode;
        selectedText.textContent = `${item.kode} - ${item.nama}`;
        selectedText.classList.remove('text-slate-500');
        selectedText.classList.add('text-slate-900');

        infoBadge.classList.remove('hidden');
        badgeTarif.textContent = item.tarif;

        if (item.umkm) {
            wrapUmkmPanel.classList.remove('hidden');
            labelNilaiTransaksi.textContent = 'Peredaran Bruto (Omzet) Bulan Ini';
            toggleAkumulasiUmkm();
        } else {
            wrapUmkmPanel.classList.add('hidden');
            labelNilaiTransaksi.textContent = 'Jumlah Penghasilan Bruto / Nilai Transaksi';
        }

        tutupDropdown();
        renderList(filterInput.value);
    }

    function toggleAkumulasiUmkm() {
        const jenisWp = document.getElementById('jenis_wp_umkm').value;
        const wrapAkumulasi = document.getElementById('wrap_akumulasi_umkm');
        wrapAkumulasi.classList.toggle('hidden', jenisWp !== 'op');
    }

    function bukaDropdown() {
        menuPanel.classList.remove('hidden');
        arrowIcon.classList.add('rotate-180');
        setTimeout(() => filterInput.focus(), 50);
    }

    function tutupDropdown() {
        menuPanel.classList.add('hidden');
        arrowIcon.classList.remove('rotate-180');
    }

    triggerBtn.addEventListener('click', () => {
        menuPanel.classList.contains('hidden') ? bukaDropdown() : tutupDropdown();
    });

    filterInput.addEventListener('input', (e) => renderList(e.target.value));

    document.addEventListener('click', (e) => {
        if (!containerDropdown.contains(e.target)) tutupDropdown();
    });

    document.querySelectorAll('.input-rupiah').forEach(input => {
        input.addEventListener('input', function () {
            const raw = this.value.replace(/[^0-9]/g, '');
            this.value = raw !== '' ? new Intl.NumberFormat('id-ID').format(raw) : '';
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        renderList();
        const defaultKode = hiddenInput.value || '28-423-01';
        for (const g of daftarObjekPPh4) {
            const found = g.items.find(i => i.kode === defaultKode);
            if (found) { pilihObjek(found); break; }
        }
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>