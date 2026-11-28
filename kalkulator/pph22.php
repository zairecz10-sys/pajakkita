<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/export_excel_form.php';

function parseRupiahPph22($val) {
    $clean = preg_replace('/[^0-9]/', '', (string) $val);
    return $clean !== '' ? (float) $clean : 0.0;
}

function oldPph22($key, $default = '') {
    return $_POST[$key] ?? $default;
}

$masterObjekPPh22 = [
    '22-100-01' => ['nama' => 'Impor Barang Menggunakan API', 'tarif' => 0.025, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017 jo. PMK 41/PMK.010/2022'],
    '22-100-02' => ['nama' => 'Impor Barang Non-API / Tidak Dikuasai', 'tarif' => 0.075, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017 jo. PMK 41/PMK.010/2022'],
    '22-100-03' => ['nama' => 'Impor Kedelai, Gandum & Tepung Terigu API', 'tarif' => 0.005, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-04' => ['nama' => 'Pembelian Barang oleh Instansi Pemerintah', 'tarif' => 0.015, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 59/PMK.03/2022'],
    '22-900-01' => ['nama' => 'Pembelian Barang/Bahan oleh BUMN / Badan Tertentu', 'tarif' => 0.015, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-07' => ['nama' => 'Penjualan Hasil Produksi Industri Semen', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-08' => ['nama' => 'Penjualan Hasil Produksi Industri Baja', 'tarif' => 0.003, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-09' => ['nama' => 'Penjualan Hasil Produksi Industri Otomotif', 'tarif' => 0.0045, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-10' => ['nama' => 'Penjualan Hasil Produksi Industri Farmasi', 'tarif' => 0.003, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-11' => ['nama' => 'Penjualan Hasil Produksi Industri Kertas', 'tarif' => 0.001, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-12' => ['nama' => 'Penjualan Kendaraan Bermotor ATPM/APM/Importir', 'tarif' => 0.0045, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-13' => ['nama' => 'Pembelian Batubara, Mineral Logam & Non-Logam', 'tarif' => 0.015, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-15' => ['nama' => 'Pembelian Bahan Hasil Kehutanan', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-16' => ['nama' => 'Pembelian Bahan Hasil Perkebunan', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-17' => ['nama' => 'Pembelian Bahan Hasil Pertanian', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-18' => ['nama' => 'Pembelian Bahan Hasil Peternakan', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-19' => ['nama' => 'Pembelian Bahan Hasil Perikanan', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-404-01' => ['nama' => 'Ekspor Komoditas Tambang Batubara & Mineral', 'tarif' => 0.015, 'sifat' => 'Tidak Final', 'sanksi' => false, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-14' => ['nama' => 'Penjualan Emas Batangan oleh Badan Usaha', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => false, 'dasar' => 'PMK No. 48 Tahun 2023'],
    '22-100-25' => ['nama' => 'Penjualan Emas Batangan oleh Pengusaha Emas', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => false, 'dasar' => 'PMK No. 48 Tahun 2023'],
    '22-100-26' => ['nama' => 'Penjualan Emas Perhiasan oleh Pengusaha Emas', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => false, 'dasar' => 'PMK No. 48 Tahun 2023'],
    '22-100-27' => ['nama' => 'Penjualan Perhiasan Non-Emas & Batu Permata', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => false, 'dasar' => 'PMK No. 48 Tahun 2023'],
    '22-100-28' => ['nama' => 'Pembelian Emas Batangan oleh LJK Bulion', 'tarif' => 0.0025, 'sifat' => 'Tidak Final', 'sanksi' => false, 'dasar' => 'PMK No. 48 Tahun 2023'],
    '22-100-20' => ['nama' => 'Penjualan BBM Pertamina ke Selain SPBU/Agen', 'tarif' => 0.003, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-21' => ['nama' => 'Penjualan BBM Non-Pertamina ke Selain SPBU/Agen', 'tarif' => 0.003, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-22' => ['nama' => 'Penjualan Pelumas oleh Importir / Produsen', 'tarif' => 0.003, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-24' => ['nama' => 'Penjualan BBG ke Selain SPBU/Agen', 'tarif' => 0.003, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-401-01' => ['nama' => 'Penjualan BBM Pertamina kepada SPBU', 'tarif' => 0.0025, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-401-02' => ['nama' => 'Penjualan BBM Non-Pertamina ke SPBU/Agen', 'tarif' => 0.003, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-401-03' => ['nama' => 'Penjualan BBG kepada SPBU/Agen', 'tarif' => 0.003, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-401-04' => ['nama' => 'Penjualan BBM Pertamina ke Agen Selain SPBU', 'tarif' => 0.003, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-401-05' => ['nama' => 'Penjualan BBM Non-Pertamina Proyek Hibah/Pinjaman LN', 'tarif' => 0.003, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 34/PMK.010/2017'],
    '22-100-23' => ['nama' => 'Penjualan Pulsa & Kartu Perdana Distribusi Tk. II', 'tarif' => 0.005, 'sifat' => 'Tidak Final', 'sanksi' => false, 'dasar' => 'PMK 6/PMK.03/2021'],
    '22-101-01' => ['nama' => 'Pengadaan Pemerintah melalui Pihak Lain / SIPP', 'tarif' => 0.005, 'sifat' => 'Tidak Final', 'sanksi' => false, 'dasar' => 'PMK 58/PMK.03/2022'],
    '22-102-01' => ['nama' => 'Transaksi Pedagang Dalam Negeri via E-Commerce / PMSE', 'tarif' => 0.005, 'sifat' => 'Tidak Final', 'sanksi' => false, 'dasar' => 'PMK No. 37 Tahun 2025'],
    '22-405-01' => ['nama' => 'Aset Kripto PPMSE Pedagang Fisik Terdaftar', 'tarif' => 0.001, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 68/PMK.03/2022'],
    '22-405-02' => ['nama' => 'Aset Kripto PPMSE Bukan Pedagang Fisik', 'tarif' => 0.002, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 68/PMK.03/2022'],
    '22-405-03' => ['nama' => 'Penghasilan Aset Kripto Setor Sendiri', 'tarif' => 0.001, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 68/PMK.03/2022'],
    '22-405-04' => ['nama' => 'Aset Kripto PPMSE Dalam Negeri (PAKD)', 'tarif' => 0.001, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 81 Tahun 2024'],
    '22-405-05' => ['nama' => 'Aset Kripto PPMSE Luar Negeri Pemungut Pajak', 'tarif' => 0.002, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 81 Tahun 2024'],
    '22-405-06' => ['nama' => 'Aset Kripto di PPMSE Dalam Negeri Setor Sendiri', 'tarif' => 0.001, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 81 Tahun 2024'],
    '22-405-07' => ['nama' => 'Aset Kripto di PPMSE Luar Negeri Setor Sendiri', 'tarif' => 0.002, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PMK 81 Tahun 2024'],
    '22-403-01' => ['nama' => 'Barang Sangat Mewah Non-Hunian (Pesawat, Kapal, Mobil Mewah)', 'tarif' => 0.05, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 92/PMK.03/2019'],
    '22-403-02' => ['nama' => 'Hunian Sangat Mewah (Rumah / Apartemen > Rp 30 Miliar)', 'tarif' => 0.01, 'sifat' => 'Tidak Final', 'sanksi' => true, 'dasar' => 'PMK 92/PMK.03/2019'],
    '22-406-01' => ['nama' => 'Kontraktor Utama Proyek Pemerintah Hibah/Pinjaman LN', 'tarif' => 0.015, 'sifat' => 'Final', 'sanksi' => false, 'dasar' => 'PP 42/1995 jo. PP 25/2001'],
];

$dpp             = 0;
$hasilPajak      = null;
$kodeObjek       = null;
$sifatPajak      = '';
$keteranganTarif = '';
$langkahHitung   = '';
$dasarHukum      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeDipilih = $_POST['kode_objek'] ?? '';
    $dpp         = parseRupiahPph22($_POST['nilai_transaksi'] ?? 0);
    $isNonNpwp   = isset($_POST['non_npwp']) && $_POST['non_npwp'] == '1';

    if (isset($masterObjekPPh22[$kodeDipilih])) {
        $obj         = $masterObjekPPh22[$kodeDipilih];
        $kodeObjek   = $kodeDipilih;
        $sifatPajak  = $obj['sifat'];
        $dasarHukum  = $obj['dasar'];
        $tarifDasar  = $obj['tarif'];
        $kenaSanksi  = $obj['sanksi'] && $isNonNpwp;
        $tarifAkhir  = $kenaSanksi ? ($tarifDasar * 2) : $tarifDasar;
        $hasilPajak  = floor($dpp * $tarifAkhir);

        $persenDasar = rtrim(rtrim(number_format($tarifDasar * 100, 3, ',', '.'), '0'), ',') . '%';
        $persenAkhir = rtrim(rtrim(number_format($tarifAkhir * 100, 3, ',', '.'), '0'), ',') . '%';

        $keteranganTarif = $obj['nama'] . ($kenaSanksi ? " (Tarif Non-NPWP +100%)" : " (Tarif Normal {$persenDasar})");
        $langkahHitung   = "Objek: {$kodeObjek} — {$obj['nama']}<br>"
            . "DPP / Nilai Transaksi: Rp " . number_format($dpp, 0, ',', '.') . "<br>"
            . "Tarif Normal: {$persenDasar}" . ($kenaSanksi ? " &times; 2 (Sanksi Non-NPWP) = {$persenAkhir}" : "") . "<br>"
            . "Perhitungan: Rp " . number_format($dpp, 0, ',', '.') . " &times; {$persenAkhir}<br>"
            . "<strong>PPh Pasal 22 Dipungut: Rp " . number_format($hasilPajak, 0, ',', '.') . "</strong>";
    }
}

$pageTitle  = 'Kalkulator PPh Pasal 22 — PajakKita';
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
            <a href="<?= $baseUrl ?>/kalkulator/pph22.php" class="px-4 py-2 rounded-xl text-sm font-extrabold bg-slate-900 text-white shadow-xs">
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

        <!-- Layout 2 Kolom: Kiri Form, Kanan Rincian Struk -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- KOLOM KIRI: FORM INPUT RINGKAS (7 Kolom) -->
            <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-2xl border border-stone-200/90 shadow-sm">
                <div class="mb-6 pb-5 border-b border-stone-100">
                    <span class="inline-block px-2.5 py-1 bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider rounded-md mb-2">
                        e-Bupot Unifikasi &amp; Coretax
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kalkulator PPh 22</h1>
                    <p class="text-sm text-slate-500 mt-1">Hitung estimasi pemungutan pajak penghasilan Pasal 22 Anda dengan akurat.</p>
                </div>

                <form action="" method="POST" id="formPPh22" class="space-y-6">

                    <!-- 1. Kode Objek Pajak (Custom Searchable Dropdown) -->
                    <div class="relative" id="dropdown_objek_container">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Kode Objek Pajak
                        </label>

                        <!-- Hidden Input yang dikirim ke PHP -->
                        <input type="hidden" name="kode_objek" id="kode_objek" value="<?= e(oldPph22('kode_objek')) ?>" required>

                        <!-- Tombol Pemicu Dropdown -->
                        <button type="button" id="dropdown_trigger"
                                class="w-full flex items-center justify-between gap-3 rounded-xl border border-stone-300 bg-white px-4 py-3.5 text-left text-sm font-semibold text-slate-800 hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors cursor-pointer">
                            <span id="dropdown_selected_text" class="truncate text-slate-500">
                                -- Pilih Kode Objek Pajak PPh 22 --
                            </span>
                            <svg id="dropdown_arrow" class="w-4 h-4 text-slate-400 shrink-0 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <!-- Panel Menu Dropdown -->
                        <div id="dropdown_menu" class="hidden absolute left-0 right-0 z-30 mt-2 bg-white rounded-xl border border-stone-200 shadow-xl overflow-hidden">
                            <div class="p-2.5 bg-stone-50 border-b border-stone-200">
                                <div class="relative">
                                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                    <input type="text" id="filter_objek" placeholder="Cari kode atau nama objek (misal: impor, emas, kripto)..."
                                           class="w-full rounded-lg border border-stone-300 bg-white pl-9 pr-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                </div>
                            </div>

                            <div id="dropdown_list" class="max-h-72 overflow-y-auto divide-y divide-stone-100">
                            </div>
                            <div id="dropdown_empty" class="hidden py-6 text-center text-xs text-slate-400">
                                Objek pajak tidak ditemukan.
                            </div>
                        </div>

                        <!-- Info Pill Ringkas -->
                        <div id="info_objek_badge" class="hidden mt-2.5 flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2.5 py-1 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold">
                                Tarif Normal: <span id="badge_tarif">-</span>
                            </span>
                            <span class="px-2.5 py-1 rounded-md bg-stone-100 border border-stone-200 text-slate-700 font-semibold">
                                Sifat: <span id="badge_sifat">-</span>
                            </span>
                        </div>
                    </div>

                    <!-- 2. Penghasilan Bruto / Nilai Transaksi (DPP) -->
                    <div>
                        <label for="nilai_transaksi" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Penghasilan Bruto / Nilai Transaksi (DPP)
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                            <input type="text" name="nilai_transaksi" id="nilai_transaksi" required value="<?= e(oldPph22('nilai_transaksi')) ?>" 
                                   class="w-full rounded-xl border border-stone-300 bg-white py-3.5 pl-12 pr-4 text-base font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah" placeholder="0">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1.5">
                            Nilai transaksi sebelum PPN (atau Nilai Impor CIF + Bea Masuk khusus transaksi impor).
                        </p>
                    </div>

                    <!-- 3. Checkbox Opsional Non-NPWP -->
                    <div id="wrap_non_npwp" class="pt-1">
                        <label class="inline-flex items-start gap-2.5 cursor-pointer select-none group">
                            <input type="checkbox" name="non_npwp" id="non_npwp" value="1" <?= oldPph22('non_npwp') ? 'checked' : '' ?>
                                   class="mt-0.5 rounded border-stone-300 text-emerald-700 focus:ring-emerald-600">
                            <span class="text-xs text-slate-600 group-hover:text-slate-900 leading-relaxed">
                                Pihak yang dipungut <strong>tidak memiliki NPWP / NIK</strong> <span class="text-slate-400">(dikenakan tarif +100% sesuai Pasal 22 ayat 3 UU PPh)</span>
                            </span>
                        </label>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-3 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="flex-1 bg-slate-900 hover:bg-emerald-700 text-white font-bold py-3.5 px-6 rounded-xl shadow-sm hover:shadow transition-all duration-200 flex justify-center items-center gap-2 text-sm cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span>Hitung PPh 22</span>
                        </button>
                        <a href="<?= $baseUrl ?>/kalkulator/pph22.php" class="px-5 py-3.5 bg-stone-100 hover:bg-stone-200/80 text-slate-700 font-bold text-sm rounded-xl text-center transition-colors">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- KOLOM KANAN: RINCIAN HASIL ALA STRUK MODERN (5 Kolom) -->
            <div class="lg:col-span-5">
                <?php
                    $tampilDpp   = $dpp ?? 0;
                    $tampilPajak = $hasilPajak ?? 0;
                    $nilaiBersih = max(0, $tampilDpp - $tampilPajak);
                ?>

                <div id="hasilPerhitungan" class="bg-stone-100/90 border border-stone-200/90 rounded-2xl p-6 sm:p-8 relative shadow-xs">
                    <div class="text-center pb-5">
                        <h2 class="text-lg font-extrabold text-slate-900 underline decoration-2 decoration-slate-900 underline-offset-4">
                            Rincian Hasil
                        </h2>
                        <?php if ($kodeObjek !== null): ?>
                            <p class="text-xs font-semibold text-emerald-700 mt-2">Kode Objek <?= e($kodeObjek) ?> (<?= e($sifatPajak) ?>)</p>
                        <?php else: ?>
                            <p class="text-xs text-slate-400 mt-2">Masukkan data di samping untuk melihat simulasi</p>
                        <?php endif; ?>
                    </div>

                    <!-- Rincian Angka -->
                    <div class="space-y-3.5 text-sm pt-2">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Nilai Transaksi (DPP)</span>
                            <span class="font-bold text-slate-900">Rp <?= number_format($tampilDpp, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Tarif PPh 22 Berlaku</span>
                            <span class="font-bold text-slate-900" id="hasil_tarif_text">
                                <?php if ($hasilPajak !== null && $tampilDpp > 0): ?>
                                    <?= rtrim(rtrim(number_format(($tampilPajak / $tampilDpp) * 100, 3, ',', '.'), '0'), ',') ?>%
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Pemungutan PPh 22</span>
                            <span class="font-extrabold text-rose-600">Rp <?= number_format($tampilPajak, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <!-- Garis Sobekan Struk (Ticket Divider) -->
                    <div class="relative my-6 flex items-center">
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-r border-stone-200 -ml-9 sm:-ml-11"></div>
                        <div class="flex-1 border-t-2 border-dashed border-stone-300 mx-2"></div>
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-l border-stone-200 -mr-9 sm:-mr-11"></div>
                    </div>

                    <!-- Total Nilai Bersih Setelah PPh 22 -->
                    <div class="pt-1">
                        <span class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">
                            Nilai Bersih Setelah PPh 22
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
                            <?= formUnduhExcel('pph22', $_POST) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-[11px] italic text-slate-400 mt-6">
                            *Perhitungan ini bersifat estimasi berdasarkan regulasi DJP terbaru.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const daftarObjekPPh22 = [
        { kategori: 'A. Impor & Pengadaan Instansi Pemerintah / BUMN', items: [
            { kode: '22-100-01', nama: 'Impor Barang Menggunakan API', tarif: '2,5%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-02', nama: 'Impor Barang Non-API / Tidak Dikuasai', tarif: '7,5%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-03', nama: 'Impor Kedelai, Gandum & Tepung Terigu API', tarif: '0,5%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-04', nama: 'Pembelian Barang oleh Instansi Pemerintah', tarif: '1,5%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-900-01', nama: 'Pembelian Barang/Bahan oleh BUMN / Badan Tertentu', tarif: '1,5%', sifat: 'Tidak Final', sanksi: true },
        ]},
        { kategori: 'B. Industri Tertentu & Kendaraan Bermotor', items: [
            { kode: '22-100-07', nama: 'Penjualan Hasil Produksi Industri Semen', tarif: '0,25%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-08', nama: 'Penjualan Hasil Produksi Industri Baja', tarif: '0,3%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-09', nama: 'Penjualan Hasil Produksi Industri Otomotif', tarif: '0,45%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-10', nama: 'Penjualan Hasil Produksi Industri Farmasi', tarif: '0,3%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-11', nama: 'Penjualan Hasil Produksi Industri Kertas', tarif: '0,1%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-12', nama: 'Penjualan Kendaraan Bermotor ATPM/APM/Importir', tarif: '0,45%', sifat: 'Tidak Final', sanksi: true },
        ]},
        { kategori: 'C. Komoditas Tambang & Hasil Bumi', items: [
            { kode: '22-100-13', nama: 'Pembelian Batubara, Mineral Logam & Non-Logam', tarif: '1,5%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-15', nama: 'Pembelian Bahan Hasil Kehutanan', tarif: '0,25%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-16', nama: 'Pembelian Bahan Hasil Perkebunan', tarif: '0,25%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-17', nama: 'Pembelian Bahan Hasil Pertanian', tarif: '0,25%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-18', nama: 'Pembelian Bahan Hasil Peternakan', tarif: '0,25%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-19', nama: 'Pembelian Bahan Hasil Perikanan', tarif: '0,25%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-404-01', nama: 'Ekspor Komoditas Tambang Batubara & Mineral', tarif: '1,5%', sifat: 'Tidak Final', sanksi: false },
        ]},
        { kategori: 'D. Emas Batangan & Perhiasan (PMK 48/2023)', items: [
            { kode: '22-100-14', nama: 'Penjualan Emas Batangan oleh Badan Usaha', tarif: '0,25%', sifat: 'Tidak Final', sanksi: false },
            { kode: '22-100-25', nama: 'Penjualan Emas Batangan oleh Pengusaha Emas', tarif: '0,25%', sifat: 'Tidak Final', sanksi: false },
            { kode: '22-100-26', nama: 'Penjualan Emas Perhiasan oleh Pengusaha Emas', tarif: '0,25%', sifat: 'Tidak Final', sanksi: false },
            { kode: '22-100-27', nama: 'Penjualan Perhiasan Non-Emas & Batu Permata', tarif: '0,25%', sifat: 'Tidak Final', sanksi: false },
            { kode: '22-100-28', nama: 'Pembelian Emas Batangan oleh LJK Bulion', tarif: '0,25%', sifat: 'Tidak Final', sanksi: false },
        ]},
        { kategori: 'E. BBM, BBG & Pelumas (Tidak Final & Final)', items: [
            { kode: '22-100-20', nama: 'Penjualan BBM Pertamina ke Selain SPBU/Agen', tarif: '0,3%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-21', nama: 'Penjualan BBM Non-Pertamina ke Selain SPBU/Agen', tarif: '0,3%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-22', nama: 'Penjualan Pelumas oleh Importir / Produsen', tarif: '0,3%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-100-24', nama: 'Penjualan BBG ke Selain SPBU/Agen', tarif: '0,3%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-401-01', nama: 'Penjualan BBM Pertamina kepada SPBU', tarif: '0,25%', sifat: 'Final', sanksi: false },
            { kode: '22-401-02', nama: 'Penjualan BBM Non-Pertamina ke SPBU/Agen', tarif: '0,3%', sifat: 'Final', sanksi: false },
            { kode: '22-401-03', nama: 'Penjualan BBG kepada SPBU/Agen', tarif: '0,3%', sifat: 'Final', sanksi: false },
            { kode: '22-401-04', nama: 'Penjualan BBM Pertamina ke Agen Selain SPBU', tarif: '0,3%', sifat: 'Final', sanksi: false },
            { kode: '22-401-05', nama: 'Penjualan BBM Non-Pertamina Proyek Hibah/Pinjaman LN', tarif: '0,3%', sifat: 'Final', sanksi: false },
        ]},
        { kategori: 'F. Transaksi Digital (SIPP/PMSE), Pulsa & Aset Kripto', items: [
            { kode: '22-100-23', nama: 'Penjualan Pulsa & Kartu Perdana Distribusi Tk. II', tarif: '0,5%', sifat: 'Tidak Final', sanksi: false },
            { kode: '22-101-01', nama: 'Pengadaan Pemerintah melalui Pihak Lain / SIPP', tarif: '0,5%', sifat: 'Tidak Final', sanksi: false },
            { kode: '22-102-01', nama: 'Transaksi Pedagang Dalam Negeri via E-Commerce / PMSE', tarif: '0,5%', sifat: 'Tidak Final', sanksi: false },
            { kode: '22-405-01', nama: 'Aset Kripto PPMSE Pedagang Fisik Terdaftar', tarif: '0,1%', sifat: 'Final', sanksi: false },
            { kode: '22-405-02', nama: 'Aset Kripto PPMSE Bukan Pedagang Fisik', tarif: '0,2%', sifat: 'Final', sanksi: false },
            { kode: '22-405-03', nama: 'Penghasilan Aset Kripto Setor Sendiri', tarif: '0,1%', sifat: 'Final', sanksi: false },
            { kode: '22-405-04', nama: 'Aset Kripto PPMSE Dalam Negeri (PAKD)', tarif: '0,1%', sifat: 'Final', sanksi: false },
            { kode: '22-405-05', nama: 'Aset Kripto PPMSE Luar Negeri Pemungut Pajak', tarif: '0,2%', sifat: 'Final', sanksi: false },
            { kode: '22-405-06', nama: 'Aset Kripto di PPMSE Dalam Negeri Setor Sendiri', tarif: '0,1%', sifat: 'Final', sanksi: false },
            { kode: '22-405-07', nama: 'Aset Kripto di PPMSE Luar Negeri Setor Sendiri', tarif: '0,2%', sifat: 'Final', sanksi: false },
        ]},
        { kategori: 'G. Barang Sangat Mewah & Proyek Hibah Luar Negeri', items: [
            { kode: '22-403-01', nama: 'Barang Sangat Mewah Non-Hunian (Pesawat, Kapal, Mobil Mewah)', tarif: '5%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-403-02', nama: 'Hunian Sangat Mewah (Rumah / Apartemen > Rp 30 Miliar)', tarif: '1%', sifat: 'Tidak Final', sanksi: true },
            { kode: '22-406-01', nama: 'Kontraktor Utama Proyek Pemerintah Hibah/Pinjaman LN', tarif: '1,5%', sifat: 'Final', sanksi: false },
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
    const badgeSifat = document.getElementById('badge_sifat');
    const wrapNonNpwp = document.getElementById('wrap_non_npwp');
    const checkboxNonNpwp = document.getElementById('non_npwp');

    function renderList(keyword = '') {
        listContainer.innerHTML = '';
        const q = keyword.toLowerCase().trim();
        let totalMatch = 0;

        daftarObjekPPh22.forEach(group => {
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
        badgeSifat.textContent = item.sifat;

        if (item.sanksi) {
            wrapNonNpwp.classList.remove('hidden');
            checkboxNonNpwp.disabled = false;
        } else {
            checkboxNonNpwp.checked = false;
            checkboxNonNpwp.disabled = true;
            wrapNonNpwp.classList.add('hidden');
        }

        tutupDropdown();
        renderList(filterInput.value);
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
        input.addEventListener('input', function() {
            const raw = this.value.replace(/[^0-9]/g, '');
            this.value = raw !== '' ? new Intl.NumberFormat('id-ID').format(raw) : '';
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        renderList();
        if (hiddenInput.value) {
            for (const g of daftarObjekPPh22) {
                const found = g.items.find(i => i.kode === hiddenInput.value);
                if (found) { pilihObjek(found); break; }
            }
        }
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>