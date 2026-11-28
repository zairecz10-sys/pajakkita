<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/rumus_pajak.php';
require_once __DIR__ . '/../includes/export_excel_form.php';

function parseRupiahPph23($val) {
    $clean = preg_replace('/[^0-9]/', '', (string) $val);
    return $clean !== '' ? (float) $clean : 0.0;
}

function oldPph23($key, $default = '') {
    return $_POST[$key] ?? $default;
}

$masterObjekPPh23 = daftarMasterObjekPph23();

$dpp             = 0;
$hasilPajak      = null;
$kodeObjek       = null;
$sifatPajak      = '';
$keteranganTarif = '';
$langkahHitung   = '';
$dasarHukum      = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeDipilih = $_POST['kode_objek'] ?? '';
    $dpp         = parseRupiahPph23($_POST['nilai_transaksi'] ?? 0);
    $isNonNpwp   = isset($_POST['non_npwp']) && $_POST['non_npwp'] == '1';

    if (isset($masterObjekPPh23[$kodeDipilih])) {
        $hasilHitung = hitungPph23($kodeDipilih, $dpp, $isNonNpwp);
        $kodeObjek   = $hasilHitung['kode_objek'];
        $sifatPajak  = $hasilHitung['sifat_pajak'];
        $dasarHukum  = $hasilHitung['dasar_hukum'];
        $tarifDasar  = $hasilHitung['tarif_dasar'];
        $tarifAkhir  = $hasilHitung['tarif_akhir'];
        $kenaSanksi  = $hasilHitung['kena_sanksi'];
        $hasilPajak  = $hasilHitung['pajak'];

        $persenDasar = rtrim(rtrim(number_format($tarifDasar * 100, 2, ',', '.'), '0'), ',') . '%';
        $persenAkhir = rtrim(rtrim(number_format($tarifAkhir * 100, 2, ',', '.'), '0'), ',') . '%';

        $keteranganTarif = $hasilHitung['nama_objek'] . ($kenaSanksi ? " (Tarif Non-NPWP +100%)" : " (Tarif Normal {$persenDasar})");
        $langkahHitung   = "Objek: {$kodeObjek} — {$hasilHitung['nama_objek']}<br>"
            . "Penghasilan Bruto (DPP): Rp " . number_format($dpp, 0, ',', '.') . "<br>"
            . "Tarif Normal: {$persenDasar}" . ($kenaSanksi ? " &times; 2 (Sanksi Non-NPWP Pasal 23 ayat 1a) = {$persenAkhir}" : "") . "<br>"
            . "Perhitungan: Rp " . number_format($dpp, 0, ',', '.') . " &times; {$persenAkhir}<br>"
            . "<strong>PPh Pasal 23 Dipotong: Rp " . number_format($hasilPajak, 0, ',', '.') . "</strong>";
    }
}

$pageTitle  = 'Kalkulator PPh Pasal 23 — PajakKita';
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
            <a href="<?= $baseUrl ?>/kalkulator/pph23.php" class="px-4 py-2 rounded-xl text-sm font-extrabold bg-slate-900 text-white shadow-xs">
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
                        e-Bupot Unifikasi &amp; PMK 141/2015
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kalkulator PPh 23</h1>
                    <p class="text-sm text-slate-500 mt-1">Hitung estimasi pemotongan pajak atas dividen, royalti, sewa harta, dan jasa secara instan.</p>
                </div>

                <form action="" method="POST" id="formPPh23" class="space-y-6">

                    <!-- 1. Kode Objek Pajak (Custom Searchable Dropdown) -->
                    <div class="relative" id="dropdown_objek_container">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Kode Objek Pajak
                        </label>

                        <input type="hidden" name="kode_objek" id="kode_objek" value="<?= e(oldPph23('kode_objek')) ?>" required>

                        <button type="button" id="dropdown_trigger"
                                class="w-full flex items-center justify-between gap-3 rounded-xl border border-stone-300 bg-white px-4 py-3.5 text-left text-sm font-semibold text-slate-800 hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors cursor-pointer">
                            <span id="dropdown_selected_text" class="truncate text-slate-500">
                                -- Pilih Kode Objek Pajak PPh 23 --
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
                                    <input type="text" id="filter_objek" placeholder="Cari kode atau jenis jasa/penghasilan (misal: sewa, katering, IT, royalti)..."
                                           class="w-full rounded-lg border border-stone-300 bg-white pl-9 pr-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                </div>
                            </div>

                            <div id="dropdown_list" class="max-h-72 overflow-y-auto divide-y divide-stone-100">
                            </div>
                            <div id="dropdown_empty" class="hidden py-6 text-center text-xs text-slate-400">
                                Objek pajak PPh 23 tidak ditemukan.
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

                    <!-- 2. Jumlah Penghasilan Bruto -->
                    <div>
                        <label for="nilai_transaksi" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Jumlah Penghasilan Bruto (DPP)
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                            <input type="text" name="nilai_transaksi" id="nilai_transaksi" required value="<?= e(oldPph23('nilai_transaksi')) ?>" 
                                   class="w-full rounded-xl border border-stone-300 bg-white py-3.5 pl-12 pr-4 text-base font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah" placeholder="0">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1.5">
                            Seluruh jumlah penghasilan yang dibayarkan/terutang, <strong>tidak termasuk PPN</strong> (khusus jasa katering termasuk seluruh nilai tagihan).
                        </p>
                    </div>

                    <!-- 3. Checkbox Opsional Non-NPWP -->
                    <div id="wrap_non_npwp" class="pt-1">
                        <label class="inline-flex items-start gap-2.5 cursor-pointer select-none group">
                            <input type="checkbox" name="non_npwp" id="non_npwp" value="1" <?= oldPph23('non_npwp') ? 'checked' : '' ?>
                                   class="mt-0.5 rounded border-stone-300 text-emerald-700 focus:ring-emerald-600">
                            <span class="text-xs text-slate-600 group-hover:text-slate-900 leading-relaxed">
                                Penerima penghasilan <strong>tidak memiliki NPWP / NIK</strong> <span class="text-slate-400">(dikenakan tarif +100% lebih tinggi sesuai Pasal 23 ayat 1a UU PPh)</span>
                            </span>
                        </label>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-3 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="flex-1 bg-slate-900 hover:bg-emerald-700 text-white font-bold py-3.5 px-6 rounded-xl shadow-sm hover:shadow transition-all duration-200 flex justify-center items-center gap-2 text-sm cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span>Hitung PPh 23</span>
                        </button>
                        <a href="<?= $baseUrl ?>/kalkulator/pph23.php" class="px-5 py-3.5 bg-stone-100 hover:bg-stone-200/80 text-slate-700 font-bold text-sm rounded-xl text-center transition-colors">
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
                            <span class="text-slate-500 font-medium">Penghasilan Bruto (DPP)</span>
                            <span class="font-bold text-slate-900">Rp <?= number_format($tampilDpp, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Tarif PPh 23 Berlaku</span>
                            <span class="font-bold text-slate-900" id="hasil_tarif_text">
                                <?php if ($hasilPajak !== null && $tampilDpp > 0): ?>
                                    <?= rtrim(rtrim(number_format(($tampilPajak / $tampilDpp) * 100, 2, ',', '.'), '0'), ',') ?>%
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Pemotongan PPh 23</span>
                            <span class="font-extrabold text-rose-600">Rp <?= number_format($tampilPajak, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <!-- Garis Sobekan Struk (Ticket Divider) -->
                    <div class="relative my-6 flex items-center">
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-r border-stone-200 -ml-9 sm:-ml-11"></div>
                        <div class="flex-1 border-t-2 border-dashed border-stone-300 mx-2"></div>
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-l border-stone-200 -mr-9 sm:-mr-11"></div>
                    </div>

                    <!-- Total Nilai Bersih Diterima -->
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
                            <?= formUnduhExcel('pph23', $_POST) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-[11px] italic text-slate-400 mt-6">
                            *Perhitungan ini bersifat estimasi berdasarkan UU PPh &amp; PMK 141/PMK.03/2015.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const daftarObjekPPh23 = [
        { kategori: 'A. Tarif 15% — Modal, Royalti & Hadiah', items: [
            { kode: '24-101-01', nama: 'Dividen (Selain yang Dikecualikan UU HPP)', tarif: '15%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-102-01', nama: 'Bunga (Termasuk Premium, Diskonto & Jaminan Utang)', tarif: '15%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-103-01', nama: 'Royalti', tarif: '15%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-100-01', nama: 'Hadiah, Penghargaan, Bonus (Selain Objek PPh 21)', tarif: '15%', sifat: 'Tidak Final', sanksi: true },
        ]},
        { kategori: 'B. Tarif 2% — Sewa Harta & Jasa Utama', items: [
            { kode: '24-100-02', nama: 'Sewa & Penggunaan Harta (Kecuali Tanah/Bangunan)', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-01', nama: 'Jasa Teknik', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-02', nama: 'Jasa Manajemen', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-03', nama: 'Jasa Konsultan (Selain Konsultan Konstruksi)', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
        ]},
        { kategori: 'C. Tarif 2% — Jasa Lain (PMK 141/PMK.03/2015)', items: [
            { kode: '24-104-04', nama: 'Jasa Penilai (Appraisal) & Aktuaris', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-05', nama: 'Jasa Akuntansi, Pembukuan & Atestasi Laporan Keuangan', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-06', nama: 'Jasa Hukum & Perpajakan', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-07', nama: 'Jasa Arsitektur, Perencanaan Kota & Lanskap', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-08', nama: 'Jasa Perancang (Design)', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-09', nama: 'Jasa Pengeboran & Penunjang Bidang Migas / Tambang', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-10', nama: 'Jasa Perantara dan/atau Keagenan', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-11', nama: 'Jasa Perdagangan Surat Berharga, Kustodian & Wali Amanat', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-12', nama: 'Jasa Pengisian Suara (Dubbing), Mixing Film & Sarana Promosi', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-13', nama: 'Jasa Pembuatan / Pengelolaan Website, Software & IT', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-14', nama: 'Jasa Internet & Sambungan Data', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-15', nama: 'Jasa Instalasi / Pemasangan Mesin, Listrik, Air, Gas & AC', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-16', nama: 'Jasa Perawatan / Perbaikan / Pemeliharaan Mesin & Kendaraan', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-17', nama: 'Jasa Maklon (Pembuatan Barang Sesuai Spesifikasi)', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-18', nama: 'Jasa Penyelidikan & Keamanan (Security)', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-19', nama: 'Jasa Penyelenggara Kegiatan (Event Organizer / EO)', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-20', nama: 'Jasa Penyediaan Tempat/Waktu Media untuk Iklan', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-21', nama: 'Jasa Pembasmian Hama, Cleaning Service & Pengelolaan Limbah', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-22', nama: 'Jasa Penyedia Tenaga Kerja (Outsourcing)', 'tarif': '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-23', nama: 'Jasa Katering atau Tata Boga', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-24', nama: 'Jasa Freight Forwarding, Ekspedisi & Logistik', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-25', nama: 'Jasa Pengepakan, Penyimpanan & Pergudangan', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-26', nama: 'Jasa Pencetakan / Penerbitan', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-27', nama: 'Jasa Penerjemahan (Translation)', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-28', nama: 'Jasa Pelayanan Kepelabuhanan, Bandara & Transportasi', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
            { kode: '24-104-29', nama: 'Jasa Lainnya PMK 141/2015 (Sertifikasi, Kalibrasi, dll.)', tarif: '2%', sifat: 'Tidak Final', sanksi: true },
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

        daftarObjekPPh23.forEach(group => {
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
            for (const g of daftarObjekPPh23) {
                const found = g.items.find(i => i.kode === hiddenInput.value);
                if (found) { pilihObjek(found); break; }
            }
        }
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>