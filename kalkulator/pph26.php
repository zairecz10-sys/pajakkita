<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/export_excel_form.php';

function parseRupiahPph26($val) {
    $clean = preg_replace('/[^0-9]/', '', (string) $val);
    return $clean !== '' ? (float) $clean : 0.0;
}

function parsePersenInputPph26($val) {
    $clean = str_replace(',', '.', trim((string) $val));
    $clean = preg_replace('/[^0-9.]/', '', $clean);
    if ($clean === '' || !is_numeric($clean)) {
        return 0.0;
    }
    return max(0.0, min(100.0, (float) $clean));
}

function formatPersenPph26($desimal) {
    if ($desimal <= 0) {
        return '0';
    }
    $formatted = rtrim(rtrim(number_format($desimal * 100, 2, ',', '.'), '0'), ',');
    return $formatted !== '' ? $formatted : '0';
}

function oldPph26($key, $default = '') {
    return $_POST[$key] ?? $default;
}

$masterObjekPPh26 = [
    // A. Pasal 26 Ayat (1) — Dari Penghasilan Bruto
    '27-100-01' => ['nama' => 'Dividen yang Diterima Wajib Pajak Luar Negeri', 'tarif' => 0.20, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (1) huruf a'],
    '27-100-02' => ['nama' => 'Bunga (Premium, Diskonto & Imbalan Jaminan Utang)', 'tarif' => 0.20, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (1) huruf b'],
    '27-100-03' => ['nama' => 'Royalti', 'tarif' => 0.20, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (1) huruf c'],
    '27-100-04' => ['nama' => 'Sewa & Penghasilan Sehubungan Penggunaan Harta', 'tarif' => 0.20, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (1) huruf c'],
    '27-100-05' => ['nama' => 'Imbalan Jasa, Pekerjaan & Kegiatan WPLN', 'tarif' => 0.20, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (1) huruf d'],
    '27-100-06' => ['nama' => 'Hadiah dan Penghargaan yang Diterima WPLN', 'tarif' => 0.20, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (1) huruf e'],
    '27-100-07' => ['nama' => 'Pensiun dan Pembayaran Berkala Lainnya', 'tarif' => 0.20, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (1) huruf f'],
    '27-100-08' => ['nama' => 'Premi Swap dan Transaksi Lindung Nilai', 'tarif' => 0.20, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (1) huruf g'],
    '27-100-09' => ['nama' => 'Keuntungan Karena Pembebasan Utang', 'tarif' => 0.20, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (1) huruf h'],
    '27-102-01' => ['nama' => 'Bunga Obligasi WPLN (PP No. 91 Tahun 2021)', 'tarif' => 0.10, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (1) jo. PP No. 91 Tahun 2021'],

    // B. Pasal 26 Ayat (2) — Dari Perkiraan Penghasilan Neto
    '27-100-10' => ['nama' => 'Penjualan Harta Mewah di Indonesia > Rp 10 Jt (20% x 25% Neto)', 'tarif' => 0.05, 'p3b' => false, 'neto_persen' => 25, 'dasar' => 'UU PPh Pasal 26 ayat (2) jo. PMK No. 82/PMK.03/2009'],
    '27-100-11' => ['nama' => 'Penjualan Saham Perusahaan Antara / Conduit (20% x 25% Neto)', 'tarif' => 0.05, 'p3b' => false, 'neto_persen' => 25, 'dasar' => 'UU PPh Pasal 26 ayat (2) jo. KMK No. 434/KMK.04/1999'],
    '27-100-12' => ['nama' => 'Premi Asuransi Dibayar Tertanggung ke Asuransi LN (20% x 50% Neto)', 'tarif' => 0.10, 'p3b' => false, 'neto_persen' => 50, 'dasar' => 'UU PPh Pasal 26 ayat (2) jo. KMK No. 624/KMK.04/1994'],
    '27-100-13' => ['nama' => 'Premi Asuransi Dibayar Asuransi Indonesia ke LN (20% x 10% Neto)', 'tarif' => 0.02, 'p3b' => false, 'neto_persen' => 10, 'dasar' => 'UU PPh Pasal 26 ayat (2) jo. KMK No. 624/KMK.04/1994'],
    '27-100-14' => ['nama' => 'Premi Reasuransi Dibayar Reasuransi Indonesia ke LN (20% x 5% Neto)', 'tarif' => 0.01, 'p3b' => false, 'neto_persen' => 5, 'dasar' => 'UU PPh Pasal 26 ayat (2) jo. KMK No. 624/KMK.04/1994'],

    // C. Pasal 26 Ayat (4) — Branch Profit Tax (BUT)
    '27-101-01' => ['nama' => 'Laba Setelah Pajak Bentuk Usaha Tetap (BUT)', 'tarif' => 0.20, 'p3b' => true, 'neto_persen' => null, 'dasar' => 'UU PPh Pasal 26 ayat (4)'],
];

$nilaiTransaksi     = 0;
$hasilPajak         = null;
$kodeObjek          = null;
$skemaLabel         = '';
$persenEfektifLabel = null;
$keteranganTarif    = '';
$langkahHitung      = '';
$dasarHukum         = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kodeDipilih    = $_POST['kode_objek'] ?? '';
    $nilaiTransaksi = parseRupiahPph26($_POST['nilai_transaksi'] ?? 0);
    $pakaiP3b       = isset($_POST['pakai_p3b']) && $_POST['pakai_p3b'] == '1';
    $negaraMitra    = trim((string) ($_POST['negara_mitra'] ?? ''));
    $tarifP3bInput  = parsePersenInputPph26($_POST['tarif_p3b'] ?? '10');

    if (isset($masterObjekPPh26[$kodeDipilih])) {
        $obj        = $masterObjekPPh26[$kodeDipilih];
        $kodeObjek  = $kodeDipilih;
        $gunakanP3b = $obj['p3b'] && $pakaiP3b;

        if ($gunakanP3b) {
            $tarifAkhir         = $tarifP3bInput / 100;
            $persenEfektifLabel = formatPersenPph26($tarifAkhir);
            $skemaLabel         = $negaraMitra !== '' ? "Tarif P3B ({$negaraMitra})" : 'Tarif P3B (Form DGT)';
            $dasarHukum         = ($negaraMitra !== '' ? "P3B (Tax Treaty) Indonesia – {$negaraMitra}" : 'P3B (Tax Treaty)') . ' jo. PER-25/PJ/2018';
            $keteranganTarif    = $obj['nama'] . " — {$skemaLabel} ({$persenEfektifLabel}%)";

            $hasilPajak    = floor($nilaiTransaksi * $tarifAkhir);
            $langkahHitung = "Objek: {$kodeObjek} — {$obj['nama']}<br>"
                . "Penghasilan Bruto: Rp " . number_format($nilaiTransaksi, 0, ',', '.') . "<br>"
                . "Tarif Domestik UU PPh: " . formatPersenPph26($obj['tarif']) . "% &rarr; Diganti {$skemaLabel}: {$persenEfektifLabel}%<br>"
                . "Perhitungan: Rp " . number_format($nilaiTransaksi, 0, ',', '.') . " &times; {$persenEfektifLabel}%<br>"
                . "<strong>PPh Pasal 26 Dipotong (Final): Rp " . number_format($hasilPajak, 0, ',', '.') . "</strong>";
        } else {
            $tarifAkhir         = $obj['tarif'];
            $persenEfektifLabel = formatPersenPph26($tarifAkhir);
            $dasarHukum         = $obj['dasar'];
            $hasilPajak         = floor($nilaiTransaksi * $tarifAkhir);

            if ($obj['neto_persen'] !== null) {
                $perkiraanNeto   = floor($nilaiTransaksi * ($obj['neto_persen'] / 100));
                $skemaLabel      = "Perkiraan Neto {$obj['neto_persen']}% (Tarif Efektif {$persenEfektifLabel}%)";
                $keteranganTarif = $obj['nama'];
                $langkahHitung   = "Objek: {$kodeObjek} — {$obj['nama']}<br>"
                    . "Penghasilan Bruto: Rp " . number_format($nilaiTransaksi, 0, ',', '.') . "<br>"
                    . "Perkiraan Penghasilan Neto ({$obj['neto_persen']}%): Rp " . number_format($perkiraanNeto, 0, ',', '.') . "<br>"
                    . "Perhitungan: 20% &times; Rp " . number_format($perkiraanNeto, 0, ',', '.') . " (Efektif {$persenEfektifLabel}%)<br>"
                    . "<strong>PPh Pasal 26 Dipotong (Final): Rp " . number_format($hasilPajak, 0, ',', '.') . "</strong>";
            } else {
                $skemaLabel      = "Tarif Domestik ({$persenEfektifLabel}%)";
                $keteranganTarif = $obj['nama'] . " (Tarif Domestik {$persenEfektifLabel}%)";
                $langkahHitung   = "Objek: {$kodeObjek} — {$obj['nama']}<br>"
                    . "Penghasilan Bruto: Rp " . number_format($nilaiTransaksi, 0, ',', '.') . "<br>"
                    . "Tarif Berlaku: {$persenEfektifLabel}%<br>"
                    . "Perhitungan: Rp " . number_format($nilaiTransaksi, 0, ',', '.') . " &times; {$persenEfektifLabel}%<br>"
                    . "<strong>PPh Pasal 26 Dipotong (Final): Rp " . number_format($hasilPajak, 0, ',', '.') . "</strong>";
            }
        }
    }
}

$pageTitle  = 'Kalkulator PPh Pasal 26 — PajakKita';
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
            <a href="<?= $baseUrl ?>/kalkulator/pph26.php" class="px-4 py-2 rounded-xl text-sm font-extrabold bg-slate-900 text-white shadow-xs">
                PPh Pasal 26
            </a>
            <a href="<?= $baseUrl ?>/kalkulator/pph4-ayat2.php" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-600 hover:bg-stone-200/70 transition-colors">
                PPh Pasal 4(2)
            </a>
        </div>

        <!-- Layout 2 Kolom: Kiri Form (7 Kolom), Kanan Rincian Struk (5 Kolom) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- KOLOM KIRI: FORM INPUT PPH 26 -->
            <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-2xl border border-stone-200/90 shadow-sm">
                <div class="mb-6 pb-5 border-b border-stone-100">
                    <span class="inline-block px-2.5 py-1 bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider rounded-md mb-2">
                        Pasal 26 UU PPh &amp; P3B (Tax Treaty)
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kalkulator PPh 26</h1>
                    <p class="text-sm text-slate-500 mt-1">Hitung pemotongan pajak atas penghasilan Wajib Pajak Luar Negeri (WPLN) beserta simulasi tarif P3B.</p>
                </div>

                <form action="" method="POST" id="formPPh26" class="space-y-6">

                    <!-- 1. Kode Objek Pajak (Custom Searchable Dropdown) -->
                    <div class="relative" id="dropdown_objek_container">
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Kode Objek Pajak PPh 26
                        </label>

                        <input type="hidden" name="kode_objek" id="kode_objek" value="<?= e(oldPph26('kode_objek')) ?>" required>

                        <button type="button" id="dropdown_trigger"
                                class="w-full flex items-center justify-between gap-3 rounded-xl border border-stone-300 bg-white px-4 py-3.5 text-left text-sm font-semibold text-slate-800 hover:border-slate-400 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 transition-colors cursor-pointer">
                            <span id="dropdown_selected_text" class="truncate text-slate-500">
                                -- Pilih Kode Objek Pajak PPh 26 --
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
                                    <input type="text" id="filter_objek" placeholder="Cari kode atau objek WPLN (misal: dividen, bunga, jasa, asuransi, BUT)..."
                                           class="w-full rounded-lg border border-stone-300 bg-white pl-9 pr-3 py-2 text-xs text-slate-800 focus:outline-none focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                </div>
                            </div>

                            <div id="dropdown_list" class="max-h-72 overflow-y-auto divide-y divide-stone-100"></div>
                            <div id="dropdown_empty" class="hidden py-6 text-center text-xs text-slate-400">
                                Objek pajak PPh 26 tidak ditemukan.
                            </div>
                        </div>

                        <!-- Info Pill Ringkas -->
                        <div id="info_objek_badge" class="hidden mt-2.5 flex flex-wrap items-center gap-2 text-xs">
                            <span class="px-2.5 py-1 rounded-md bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold">
                                Tarif UU PPh: <span id="badge_tarif">-</span>
                            </span>
                            <span class="px-2.5 py-1 rounded-md bg-stone-100 border border-stone-200 text-slate-700 font-semibold">
                                Sifat: Final
                            </span>
                        </div>
                    </div>

                    <!-- 2. Jumlah Penghasilan Bruto / Nilai Transaksi -->
                    <div>
                        <label for="nilai_transaksi" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Jumlah Penghasilan Bruto / Nilai Transaksi (Rupiah)
                        </label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                            <input type="text" name="nilai_transaksi" id="nilai_transaksi" required value="<?= e(oldPph26('nilai_transaksi')) ?>"
                                   class="w-full rounded-xl border border-stone-300 bg-white py-3.5 pl-12 pr-4 text-base font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah" placeholder="0">
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1.5">
                            Masukkan nilai transaksi yang telah dikonversi menggunakan <strong>Kurs Menteri Keuangan (KMK)</strong> pada saat terutang/pembayaran.
                        </p>
                    </div>

                    <!-- 3. Opsi Tarif P3B / Tax Treaty (Form DGT) -->
                    <div id="wrap_p3b_section" class="bg-stone-50/80 p-4 rounded-xl border border-stone-200 space-y-3">
                        <label class="inline-flex items-start gap-2.5 cursor-pointer select-none group">
                            <input type="checkbox" name="pakai_p3b" id="pakai_p3b" value="1" <?= oldPph26('pakai_p3b') ? 'checked' : '' ?>
                                   onchange="toggleInputP3b()"
                                   class="mt-0.5 rounded border-stone-300 text-emerald-700 focus:ring-emerald-600">
                            <span class="text-xs text-slate-700 group-hover:text-slate-900 leading-relaxed">
                                Gunakan <strong>Tarif P3B (Tax Treaty)</strong> <span class="text-slate-500">&mdash; WPLN melampirkan Surat Keterangan Domisili (Form DGT) yang sah</span>
                            </span>
                        </label>

                        <div id="wrap_p3b_fields" class="<?= oldPph26('pakai_p3b') ? '' : 'hidden' ?> grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2 border-t border-stone-200">
                            <div>
                                <label for="negara_mitra" class="block text-[11px] font-bold text-slate-600 mb-1">Negara Mitra P3B (Opsional)</label>
                                <input type="text" name="negara_mitra" id="negara_mitra" value="<?= e(oldPph26('negara_mitra')) ?>"
                                       class="w-full rounded-lg border border-stone-300 bg-white px-3 py-2 text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-600"
                                       placeholder="Misal: Singapura, Jepang, Belanda">
                            </div>
                            <div>
                                <label for="tarif_p3b" class="block text-[11px] font-bold text-slate-600 mb-1">Tarif Sesuai P3B (%)</label>
                                <div class="relative">
                                    <input type="text" name="tarif_p3b" id="tarif_p3b" value="<?= e(oldPph26('tarif_p3b', '10')) ?>"
                                           class="w-full rounded-lg border border-stone-300 bg-white py-2 pl-3 pr-8 text-xs font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600"
                                           placeholder="10">
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-3 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="flex-1 bg-slate-900 hover:bg-emerald-700 text-white font-bold py-3.5 px-6 rounded-xl shadow-sm hover:shadow transition-all duration-200 flex justify-center items-center gap-2 text-sm cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span>Hitung PPh 26</span>
                        </button>
                        <a href="<?= $baseUrl ?>/kalkulator/pph26.php" class="px-5 py-3.5 bg-stone-100 hover:bg-stone-200/80 text-slate-700 font-bold text-sm rounded-xl text-center transition-colors">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- KOLOM KANAN: RINCIAN HASIL ALA STRUK MODERN (5 Kolom) -->
            <div class="lg:col-span-5 lg:sticky lg:top-24">
                <?php
                    $tampilBruto = $nilaiTransaksi ?? 0;
                    $tampilPajak = $hasilPajak ?? 0;
                    $nilaiBersih = max(0, $tampilBruto - $tampilPajak);
                ?>

                <div id="hasilPerhitungan" class="bg-stone-100/90 border border-stone-200/90 rounded-2xl p-6 sm:p-8 relative shadow-xs">
                    <div class="text-center pb-5">
                        <h2 class="text-lg font-extrabold text-slate-900 underline decoration-2 decoration-slate-900 underline-offset-4">
                            Rincian Hasil
                        </h2>
                        <?php if ($kodeObjek !== null): ?>
                            <p class="text-xs font-semibold text-emerald-700 mt-2">Kode Objek <?= e($kodeObjek) ?> &mdash; <?= e($skemaLabel) ?></p>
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
                            <span class="text-slate-500 font-medium">Tarif Efektif Berlaku</span>
                            <span class="font-bold text-slate-900">
                                <?= $persenEfektifLabel !== null ? e($persenEfektifLabel) . '%' : '-' ?>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Pemotongan PPh 26 (Final)</span>
                            <span class="font-extrabold text-rose-600">Rp <?= number_format($tampilPajak, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <!-- Garis Sobekan Struk (Ticket Divider) -->
                    <div class="relative my-6 flex items-center">
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-r border-stone-200 -ml-9 sm:-ml-11"></div>
                        <div class="flex-1 border-t-2 border-dashed border-stone-300 mx-2"></div>
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-l border-stone-200 -mr-9 sm:-mr-11"></div>
                    </div>

                    <!-- Total Penghasilan Bersih Ditransfer ke WPLN -->
                    <div class="pt-1">
                        <span class="block text-[11px] font-extrabold uppercase tracking-wider text-slate-500 mb-1">
                            Penghasilan Bersih Diterima WPLN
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
                            <?= formUnduhExcel('pph26', $_POST) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-[11px] italic text-slate-400 mt-6">
                            *Pemotongan PPh Pasal 26 bersifat final, kecuali penghasilan kantor pusat/BUT tertentu.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    const daftarObjekPPh26 = [
        { kategori: 'A. Pasal 26 Ayat (1) — Dari Penghasilan Bruto', items: [
            { kode: '27-100-01', nama: 'Dividen yang Diterima Wajib Pajak Luar Negeri', tarif: '20%', p3b: true },
            { kode: '27-100-02', nama: 'Bunga (Premium, Diskonto & Imbalan Jaminan Utang)', tarif: '20%', p3b: true },
            { kode: '27-100-03', nama: 'Royalti', tarif: '20%', p3b: true },
            { kode: '27-100-04', nama: 'Sewa & Penghasilan Sehubungan Penggunaan Harta', tarif: '20%', p3b: true },
            { kode: '27-100-05', nama: 'Imbalan Jasa, Pekerjaan & Kegiatan WPLN', tarif: '20%', p3b: true },
            { kode: '27-100-06', nama: 'Hadiah dan Penghargaan yang Diterima WPLN', tarif: '20%', p3b: true },
            { kode: '27-100-07', nama: 'Pensiun dan Pembayaran Berkala Lainnya', tarif: '20%', p3b: true },
            { kode: '27-100-08', nama: 'Premi Swap dan Transaksi Lindung Nilai', tarif: '20%', p3b: true },
            { kode: '27-100-09', nama: 'Keuntungan Karena Pembebasan Utang', tarif: '20%', p3b: true },
            { kode: '27-102-01', nama: 'Bunga Obligasi WPLN (PP No. 91 Tahun 2021)', tarif: '10%', p3b: true },
        ]},
        { kategori: 'B. Pasal 26 Ayat (2) — Dari Perkiraan Penghasilan Neto', items: [
            { kode: '27-100-10', nama: 'Penjualan Harta Mewah di Indonesia > Rp 10 Jt (20% x 25% Neto)', tarif: '5%', p3b: false },
            { kode: '27-100-11', nama: 'Penjualan Saham Perusahaan Antara / Conduit (20% x 25% Neto)', tarif: '5%', p3b: false },
            { kode: '27-100-12', nama: 'Premi Asuransi Dibayar Tertanggung ke Asuransi LN (20% x 50% Neto)', tarif: '10%', p3b: false },
            { kode: '27-100-13', nama: 'Premi Asuransi Dibayar Asuransi Indonesia ke LN (20% x 10% Neto)', tarif: '2%', p3b: false },
            { kode: '27-100-14', nama: 'Premi Reasuransi Dibayar Reasuransi Indonesia ke LN (20% x 5% Neto)', tarif: '1%', p3b: false },
        ]},
        { kategori: 'C. Pasal 26 Ayat (4) — Branch Profit Tax (BUT)', items: [
            { kode: '27-101-01', nama: 'Laba Setelah Pajak Bentuk Usaha Tetap (BUT)', tarif: '20%', p3b: true },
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
    const wrapP3bSection = document.getElementById('wrap_p3b_section');
    const checkboxP3b = document.getElementById('pakai_p3b');

    function renderList(keyword = '') {
        listContainer.innerHTML = '';
        const q = keyword.toLowerCase().trim();
        let totalMatch = 0;

        daftarObjekPPh26.forEach(group => {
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

        if (item.p3b) {
            wrapP3bSection.classList.remove('hidden');
            checkboxP3b.disabled = false;
        } else {
            checkboxP3b.checked = false;
            checkboxP3b.disabled = true;
            wrapP3bSection.classList.add('hidden');
            toggleInputP3b();
        }

        tutupDropdown();
        renderList(filterInput.value);
    }

    function toggleInputP3b() {
        const fields = document.getElementById('wrap_p3b_fields');
        fields.classList.toggle('hidden', !checkboxP3b.checked);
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
        if (hiddenInput.value) {
            for (const g of daftarObjekPPh26) {
                const found = g.items.find(i => i.kode === hiddenInput.value);
                if (found) { pilihObjek(found); break; }
            }
        }
        toggleInputP3b();
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>