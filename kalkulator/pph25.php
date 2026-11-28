<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/export_excel_form.php';

function parseRupiahPph25($val) {
    $clean = preg_replace('/[^0-9]/', '', (string) $val);
    return $clean !== '' ? (float) $clean : 0.0;
}

function oldPph25($key, $default = '') {
    return $_POST[$key] ?? $default;
}

function hitungProgresifPasal17Pph25($pkp) {
    $pkp   = floor(max(0, $pkp) / 1000) * 1000;
    $pajak = 0;
    $sisa  = $pkp;

    if ($sisa > 5000000000) { $pajak += ($sisa - 5000000000) * 0.35; $sisa = 5000000000; }
    if ($sisa > 500000000)  { $pajak += ($sisa - 500000000) * 0.30;  $sisa = 500000000; }
    if ($sisa > 250000000)  { $pajak += ($sisa - 250000000) * 0.25;  $sisa = 250000000; }
    if ($sisa > 60000000)   { $pajak += ($sisa - 60000000) * 0.15;   $sisa = 60000000; }
    if ($sisa > 0)          { $pajak += $sisa * 0.05; }

    return floor($pajak);
}

$skemaPph25           = oldPph25('skema_pph25', 'umum_badan');
$pkpDasar             = 0;
$pphTerutangDasar     = 0;
$totalKreditPajak     = 0;
$dasarAngsuranSetahun = 0;
$angsuranBulanan      = null;
$labelSkema           = null;
$langkahHitung        = '';
$dasarHukum           = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $skemaPph25 = $_POST['skema_pph25'] ?? 'umum_badan';

    if ($skemaPph25 === 'oppt') {
        $omzetBulanan    = parseRupiahPph25($_POST['omzet_bulanan'] ?? 0);
        $pkpDasar        = $omzetBulanan;
        $angsuranBulanan = floor($omzetBulanan * 0.0075);
        $labelSkema      = 'WP Orang Pribadi Pengusaha Tertentu / OPPT (0,75%)';
        $dasarHukum      = 'Pasal 25 ayat (7) huruf c UU PPh jo. PMK No. 215/PMK.03/2018';

        $langkahHitung = "Omzet Masa Pajak Bulan Ini: Rp " . number_format($omzetBulanan, 0, ',', '.') . "<br>"
            . "Tarif Angsuran OPPT: 0,75%<br>"
            . "Perhitungan: Rp " . number_format($omzetBulanan, 0, ',', '.') . " &times; 0,75%<br>"
            . "<strong>Angsuran PPh Pasal 25: Rp " . number_format($angsuranBulanan, 0, ',', '.') . " / bulan</strong>";
    } else {
        $netoFiskal     = parseRupiahPph25($_POST['neto_fiskal'] ?? 0);
        $tidakTeratur   = parseRupiahPph25($_POST['penghasilan_tidak_teratur'] ?? 0);
        $kompensasiRugi = parseRupiahPph25($_POST['kompensasi_kerugian'] ?? 0);
        $ptkpOp         = (float) ($_POST['ptkp_op'] ?? 54000000);
        $jumlahBulan    = max(1, min(12, (int) ($_POST['jumlah_bulan'] ?? 12)));

        $kredit21         = parseRupiahPph25($_POST['kredit_pph21'] ?? 0);
        $kredit22         = parseRupiahPph25($_POST['kredit_pph22'] ?? 0);
        $kredit23         = parseRupiahPph25($_POST['kredit_pph23'] ?? 0);
        $kredit24         = parseRupiahPph25($_POST['kredit_pph24'] ?? 0);
        $totalKreditPajak = $kredit21 + $kredit22 + $kredit23 + $kredit24;

        $netoTeratur = max(0, $netoFiskal - $tidakTeratur - $kompensasiRugi);

        if ($skemaPph25 === 'umum_op') {
            $pkpDasar         = floor(max(0, $netoTeratur - $ptkpOp) / 1000) * 1000;
            $pphTerutangDasar = hitungProgresifPasal17Pph25($pkpDasar);
            $labelSkema       = 'WP Orang Pribadi Pengusaha / Pekerjaan Bebas (Tarif Pasal 17)';
        } elseif ($skemaPph25 === 'umum_badan_31e') {
            $pkpDasar         = floor(max(0, $netoTeratur) / 1000) * 1000;
            $pphTerutangDasar = floor($pkpDasar * 0.11);
            $labelSkema       = 'WP Badan Fasilitas Pasal 31E — Tarif 11%';
        } else {
            $pkpDasar         = floor(max(0, $netoTeratur) / 1000) * 1000;
            $pphTerutangDasar = floor($pkpDasar * 0.22);
            $labelSkema       = 'WP Badan Umum — Tarif 22% (UU HPP)';
        }

        $dasarAngsuranSetahun = max(0, $pphTerutangDasar - $totalKreditPajak);
        $angsuranBulanan      = floor($dasarAngsuranSetahun / $jumlahBulan);
        $dasarHukum           = 'Pasal 25 ayat (1) & (2) UU PPh jo. UU HPP';

        $langkahHitung = "Neto Fiskal Teratur: Rp " . number_format($netoTeratur, 0, ',', '.') . "<br>"
            . ($skemaPph25 === 'umum_op' ? "Dikurangi PTKP: Rp " . number_format($ptkpOp, 0, ',', '.') . "<br>" : "")
            . "PKP Dasar Angsuran: Rp " . number_format($pkpDasar, 0, ',', '.') . "<br>"
            . "PPh Terutang Dasar: Rp " . number_format($pphTerutangDasar, 0, ',', '.') . "<br>"
            . "Total Kredit Pajak (21, 22, 23, 24): &minus;Rp " . number_format($totalKreditPajak, 0, ',', '.') . "<br>"
            . "Dasar Penghitungan Setahun: Rp " . number_format($dasarAngsuranSetahun, 0, ',', '.') . "<br>"
            . "Dibagi {$jumlahBulan} Bulan: Rp " . number_format($dasarAngsuranSetahun, 0, ',', '.') . " &divide; {$jumlahBulan}<br>"
            . "<strong>Angsuran PPh Pasal 25: Rp " . number_format($angsuranBulanan, 0, ',', '.') . " / bulan</strong>";
    }
}

$pageTitle  = 'Kalkulator PPh Pasal 25 — PajakKita';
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
            <a href="<?= $baseUrl ?>/kalkulator/pph25.php" class="px-4 py-2 rounded-xl text-sm font-extrabold bg-slate-900 text-white shadow-xs">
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

            <!-- KOLOM KIRI: FORM INPUT PPH 25 -->
            <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-2xl border border-stone-200/90 shadow-sm">
                <div class="mb-6 pb-5 border-b border-stone-100">
                    <span class="inline-block px-2.5 py-1 bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider rounded-md mb-2">
                        Pasal 25 UU PPh &amp; PMK 215/PMK.03/2018
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kalkulator PPh 25</h1>
                    <p class="text-sm text-slate-500 mt-1">Hitung estimasi angsuran pajak penghasilan bulanan untuk meringankan beban pelunasan akhir tahun.</p>
                </div>

                <form action="" method="POST" id="formPPh25" class="space-y-6">

                    <!-- 1. Pilih Skema / Jenis Wajib Pajak -->
                    <div>
                        <label for="skema_pph25" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                            Kategori Wajib Pajak &amp; Skema Perhitungan
                        </label>
                        <select name="skema_pph25" id="skema_pph25" onchange="updateSkemaPph25()"
                                class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                            <option value="umum_badan" <?= oldPph25('skema_pph25', 'umum_badan') == 'umum_badan' ? 'selected' : '' ?>>WP Badan Umum — Tarif 22% (Berdasarkan SPT Tahunan Lalu)</option>
                            <option value="umum_badan_31e" <?= oldPph25('skema_pph25') == 'umum_badan_31e' ? 'selected' : '' ?>>WP Badan Fasilitas Pasal 31E — Diskon 50% (Tarif 11%)</option>
                            <option value="umum_op" <?= oldPph25('skema_pph25') == 'umum_op' ? 'selected' : '' ?>>WP Orang Pribadi Pengusaha / Pekerjaan Bebas (Tarif Pasal 17)</option>
                            <option value="oppt" <?= oldPph25('skema_pph25') == 'oppt' ? 'selected' : '' ?>>WP Orang Pribadi Pengusaha Tertentu / OPPT (0,75% x Omzet Bulanan)</option>
                        </select>
                    </div>

                    <!-- BLOK A: KHUSUS SKEMA OPPT (0,75% X OMZET BULANAN) -->
                    <div id="wrap_oppt" class="hidden space-y-4">
                        <div class="bg-stone-50/80 p-5 rounded-xl border border-stone-200 space-y-3">
                            <label for="omzet_bulanan" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">
                                Peredaran Bruto (Omzet) Masa Pajak Bulan Ini
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                                <input type="text" name="omzet_bulanan" id="omzet_bulanan" value="<?= e(oldPph25('omzet_bulanan')) ?>"
                                       class="w-full rounded-xl border border-stone-300 bg-white py-3.5 pl-12 pr-4 text-base font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah" placeholder="0">
                            </div>
                            <p class="text-[11px] text-slate-500">
                                Berlaku bagi WP Orang Pribadi yang melakukan usaha penjualan barang (pengecer/grosir) atau penyerahan jasa melalui satu atau lebih gerai/outlet (tarif <strong>0,75%</strong> dari omzet bulanan tiap tempat usaha).
                            </p>
                        </div>
                    </div>

                    <!-- BLOK B: SKEMA UMUM (BERDASARKAN SPT TAHUNAN TAHUN LALU) -->
                    <div id="wrap_skema_umum" class="space-y-5">

                        <!-- PTKP Khusus WP OP Umum -->
                        <div id="wrap_ptkp_op25" class="hidden">
                            <label for="ptkp_op" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                                Status PTKP (Wajib Pajak Orang Pribadi)
                            </label>
                            <select name="ptkp_op" id="ptkp_op"
                                    class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                <option value="54000000" <?= oldPph25('ptkp_op', '54000000') == '54000000' ? 'selected' : '' ?>>TK/0 — Rp 54.000.000</option>
                                <option value="58500000" <?= oldPph25('ptkp_op') == '58500000' ? 'selected' : '' ?>>TK/1 atau K/0 — Rp 58.500.000</option>
                                <option value="63000000" <?= oldPph25('ptkp_op') == '63000000' ? 'selected' : '' ?>>TK/2 atau K/1 — Rp 63.000.000</option>
                                <option value="67500000" <?= oldPph25('ptkp_op') == '67500000' ? 'selected' : '' ?>>TK/3 atau K/2 — Rp 67.500.000</option>
                                <option value="72000000" <?= oldPph25('ptkp_op') == '72000000' ? 'selected' : '' ?>>K/3 — Rp 72.000.000</option>
                            </select>
                        </div>

                        <!-- Data Penghasilan Neto & Penyesuaian -->
                        <div class="bg-stone-50/80 p-5 rounded-xl border border-stone-200 space-y-4">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 border-b border-stone-200 pb-2.5">
                                A. Penghasilan Neto &amp; Penyesuaian (SPT Tahun Lalu)
                            </h3>

                            <div>
                                <label for="neto_fiskal" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Penghasilan Neto Fiskal Setahun
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                                    <input type="text" name="neto_fiskal" id="neto_fiskal" value="<?= e(oldPph25('neto_fiskal')) ?>"
                                           class="w-full rounded-xl border border-stone-300 bg-white py-3 pl-12 pr-4 text-base font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah" placeholder="0">
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label for="penghasilan_tidak_teratur" class="block text-[11px] font-bold text-slate-600 mb-1">
                                        Penghasilan Tidak Teratur <span class="text-slate-400 font-normal">(Opsional)</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                        <input type="text" name="penghasilan_tidak_teratur" id="penghasilan_tidak_teratur" value="<?= e(oldPph25('penghasilan_tidak_teratur', '0')) ?>"
                                               class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                                    </div>
                                </div>
                                <div>
                                    <label for="kompensasi_kerugian" class="block text-[11px] font-bold text-slate-600 mb-1">
                                        Kompensasi Kerugian Fiskal <span class="text-slate-400 font-normal">(Opsional)</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                        <input type="text" name="kompensasi_kerugian" id="kompensasi_kerugian" value="<?= e(oldPph25('kompensasi_kerugian', '0')) ?>"
                                               class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Data Kredit Pajak Tahun Lalu -->
                        <div class="bg-stone-50/80 p-5 rounded-xl border border-stone-200 space-y-4">
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900 border-b border-stone-200 pb-2.5">
                                B. Kredit Pajak yang Dipotong/Dipungut Pihak Lain
                            </h3>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label for="kredit_pph21" class="block text-[11px] font-bold text-slate-600 mb-1">Kredit PPh Pasal 21</label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                        <input type="text" name="kredit_pph21" id="kredit_pph21" value="<?= e(oldPph25('kredit_pph21', '0')) ?>"
                                               class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                                    </div>
                                </div>
                                <div>
                                    <label for="kredit_pph22" class="block text-[11px] font-bold text-slate-600 mb-1">Kredit PPh Pasal 22</label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                        <input type="text" name="kredit_pph22" id="kredit_pph22" value="<?= e(oldPph25('kredit_pph22', '0')) ?>"
                                               class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                                    </div>
                                </div>
                                <div>
                                    <label for="kredit_pph23" class="block text-[11px] font-bold text-slate-600 mb-1">Kredit PPh Pasal 23</label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                        <input type="text" name="kredit_pph23" id="kredit_pph23" value="<?= e(oldPph25('kredit_pph23', '0')) ?>"
                                               class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                                    </div>
                                </div>
                                <div>
                                    <label for="kredit_pph24" class="block text-[11px] font-bold text-slate-600 mb-1">Kredit PPh Pasal 24 (KPLN)</label>
                                    <div class="relative">
                                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                        <input type="text" name="kredit_pph24" id="kredit_pph24" value="<?= e(oldPph25('kredit_pph24', '0')) ?>"
                                               class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-bold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                                    </div>
                                </div>
                            </div>

                            <div class="pt-1">
                                <label for="jumlah_bulan" class="block text-[11px] font-bold text-slate-600 mb-1">
                                    Jumlah Bulan Pembagi (Default: 12 Bulan)
                                </label>
                                <select name="jumlah_bulan" id="jumlah_bulan"
                                        class="w-full rounded-lg border border-stone-300 bg-white p-2.5 text-xs font-bold text-slate-800 focus:ring-emerald-600">
                                    <?php for ($b = 12; $b >= 1; $b--): ?>
                                        <option value="<?= $b ?>" <?= oldPph25('jumlah_bulan', 12) == $b ? 'selected' : '' ?>>
                                            <?= $b ?> Bulan <?= $b === 12 ? '(Tahun Pajak Penuh)' : '(Bagian Tahun Pajak)' ?>
                                        </option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-3 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="flex-1 bg-slate-900 hover:bg-emerald-700 text-white font-bold py-3.5 px-6 rounded-xl shadow-sm hover:shadow transition-all duration-200 flex justify-center items-center gap-2 text-sm cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span>Hitung Angsuran PPh 25</span>
                        </button>
                        <a href="<?= $baseUrl ?>/kalkulator/pph25.php" class="px-5 py-3.5 bg-stone-100 hover:bg-stone-200/80 text-slate-700 font-bold text-sm rounded-xl text-center transition-colors">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- KOLOM KANAN: RINCIAN HASIL ALA STRUK MODERN (5 Kolom) -->
            <div class="lg:col-span-5 lg:sticky lg:top-24">
                <?php
                    $tampilPkp          = $pkpDasar ?? 0;
                    $tampilPphTerutang  = $pphTerutangDasar ?? 0;
                    $tampilKredit       = $totalKreditPajak ?? 0;
                    $tampilDasarSetahun = $dasarAngsuranSetahun ?? 0;
                    $tampilAngsuran     = $angsuranBulanan ?? 0;
                ?>

                <div id="hasilPerhitungan" class="bg-stone-100/90 border border-stone-200/90 rounded-2xl p-6 sm:p-8 relative shadow-xs">
                    <div class="text-center pb-5">
                        <h2 class="text-lg font-extrabold text-slate-900 underline decoration-2 decoration-slate-900 underline-offset-4">
                            Rincian Angsuran PPh 25
                        </h2>
                        <?php if ($labelSkema !== null): ?>
                            <p class="text-xs font-semibold text-emerald-700 mt-2"><?= e($labelSkema) ?></p>
                        <?php else: ?>
                            <p class="text-xs text-slate-400 mt-2">Masukkan data di samping untuk melihat simulasi</p>
                        <?php endif; ?>
                    </div>

                    <!-- Rincian Angka -->
                    <div class="space-y-3.5 text-sm pt-2">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">
                                <?= $skemaPph25 === 'oppt' ? 'Omzet Masa Pajak' : 'PKP Dasar Angsuran' ?>
                            </span>
                            <span class="font-bold text-slate-900">Rp <?= number_format($tampilPkp, 0, ',', '.') ?></span>
                        </div>
                        <?php if ($skemaPph25 !== 'oppt'): ?>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-500 font-medium">PPh Terutang Dasar</span>
                                <span class="font-bold text-slate-900">Rp <?= number_format($tampilPphTerutang, 0, ',', '.') ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-500 font-medium">Total Kredit Pajak</span>
                                <span class="font-semibold text-emerald-700">&minus;Rp <?= number_format($tampilKredit, 0, ',', '.') ?></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-500 font-medium">Dasar Penghitungan PPh 25</span>
                                <span class="font-bold text-slate-900">Rp <?= number_format($tampilDasarSetahun, 0, ',', '.') ?></span>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Garis Sobekan Struk (Ticket Divider) -->
                    <div class="relative my-6 flex items-center">
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-r border-stone-200 -ml-9 sm:-ml-11"></div>
                        <div class="flex-1 border-t-2 border-dashed border-stone-300 mx-2"></div>
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-l border-stone-200 -mr-9 sm:-mr-11"></div>
                    </div>

                    <!-- Total Angsuran Bulanan -->
                    <div class="pt-1">
                        <span class="block text-[11px] font-extrabold uppercase tracking-wider text-emerald-800 mb-1">
                            Angsuran PPh Pasal 25 per Bulan
                        </span>
                        <div class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                            Rp <?= number_format($tampilAngsuran, 0, ',', '.') ?>
                        </div>
                        <p class="text-[11px] text-slate-500 mt-1.5">
                            Batas penyetoran paling lambat tanggal <strong>15 bulan berikutnya</strong>.
                        </p>
                    </div>

                    <!-- Detail Langkah Hitung & Dasar Hukum -->
                    <?php if ($angsuranBulanan !== null): ?>
                        <div class="mt-6 pt-4 border-t border-stone-200/80 space-y-2">
                            <div class="text-[11px] text-slate-600 font-mono bg-white/80 p-3 rounded-xl border border-stone-200/80 leading-relaxed">
                                <?= $langkahHitung ?>
                            </div>
                            <p class="text-[11px] italic text-slate-400 pt-1">
                                *Dasar Hukum: <?= e($dasarHukum) ?>
                            </p>
                            <?= formUnduhExcel('pph25', $_POST) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-[11px] italic text-slate-400 mt-6">
                            *Angsuran bulanan PPh Pasal 25 menjadi kredit pajak pada akhir tahun pajak.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function updateSkemaPph25() {
        const skema = document.getElementById('skema_pph25').value;
        const wrapOppt = document.getElementById('wrap_oppt');
        const wrapUmum = document.getElementById('wrap_skema_umum');
        const wrapPtkp = document.getElementById('wrap_ptkp_op25');

        if (skema === 'oppt') {
            wrapOppt.classList.remove('hidden');
            wrapUmum.classList.add('hidden');
        } else {
            wrapOppt.classList.add('hidden');
            wrapUmum.classList.remove('hidden');
            wrapPtkp.classList.toggle('hidden', skema !== 'umum_op');
        }
    }

    document.querySelectorAll('.input-rupiah').forEach(input => {
        input.addEventListener('input', function () {
            const raw = this.value.replace(/[^0-9]/g, '');
            this.value = raw !== '' ? new Intl.NumberFormat('id-ID').format(raw) : '';
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        updateSkemaPph25();
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>