<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/export_excel_form.php';

function parseRupiahPph24($val) {
    $clean = preg_replace('/[^0-9]/', '', (string) $val);
    return $clean !== '' ? (float) $clean : 0.0;
}

function oldPph24($key, $default = '') {
    return $_POST[$key] ?? $default;
}

function hitungProgresifPasal17Pph24($pkp) {
    $pkp = floor(max(0, $pkp) / 1000) * 1000;
    $pajak = 0;
    $sisa = $pkp;

    if ($sisa > 5000000000) { $pajak += ($sisa - 5000000000) * 0.35; $sisa = 5000000000; }
    if ($sisa > 500000000)  { $pajak += ($sisa - 500000000) * 0.30;  $sisa = 500000000; }
    if ($sisa > 250000000)  { $pajak += ($sisa - 250000000) * 0.25;  $sisa = 250000000; }
    if ($sisa > 60000000)   { $pajak += ($sisa - 60000000) * 0.15;   $sisa = 60000000; }
    if ($sisa > 0)          { $pajak += $sisa * 0.05; }

    return floor($pajak);
}

$pkpTotal                 = 0;
$pphTerutangTotal         = 0;
$totalPajakDibayarLn      = 0;
$totalKplnDiperbolehkan   = 0;
$pphKurangBayar           = 0;
$labelSkemaWp             = null;
$hasilPerNegara           = [];
$langkahHitung            = '';
$dasarHukum               = 'Pasal 24 UU PPh jo. PMK No. 192/PMK.03/2018';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $jenisWp       = $_POST['jenis_wp'] ?? 'badan_22';
    $ptkpOp        = (float) ($_POST['ptkp_op'] ?? 54000000);
    $statusDn      = $_POST['status_dn'] ?? 'laba';
    $nominalDn     = parseRupiahPph24($_POST['penghasilan_dn'] ?? 0);
    $penghasilanDn = ($statusDn === 'rugi') ? -$nominalDn : $nominalDn;

    $negaraNamaArr  = $_POST['negara_nama'] ?? [];
    $negaraNetoArr  = $_POST['negara_neto'] ?? [];
    $negaraPajakArr = $_POST['negara_pajak'] ?? [];

    $daftarNegaraValid = [];
    $totalNetoLn       = 0;

    foreach ($negaraNamaArr as $idx => $namaRaw) {
        $namaNegara = trim((string) $namaRaw);
        $netoLn     = max(0, parseRupiahPph24($negaraNetoArr[$idx] ?? 0));
        $pajakLn    = max(0, parseRupiahPph24($negaraPajakArr[$idx] ?? 0));

        if ($namaNegara !== '' || $netoLn > 0 || $pajakLn > 0) {
            $daftarNegaraValid[] = [
                'nama'          => $namaNegara !== '' ? $namaNegara : 'Negara #' . ($idx + 1),
                'neto'          => $netoLn,
                'pajak_dibayar' => $pajakLn,
            ];
            $totalNetoLn         += $netoLn;
            $totalPajakDibayarLn += $pajakLn;
        }
    }

    $totalNetoFiskal = max(0, $penghasilanDn + $totalNetoLn);

    if ($jenisWp === 'op') {
        $pkpTotal         = floor(max(0, $totalNetoFiskal - $ptkpOp) / 1000) * 1000;
        $pphTerutangTotal = hitungProgresifPasal17Pph24($pkpTotal);
        $labelSkemaWp     = 'WP Orang Pribadi — Tarif Progresif Pasal 17';
    } elseif ($jenisWp === 'badan_umkm_50') {
        $pkpTotal         = floor(max(0, $totalNetoFiskal) / 1000) * 1000;
        $pphTerutangTotal = floor($pkpTotal * 0.11);
        $labelSkemaWp     = 'WP Badan Fasilitas Pasal 31E — Tarif 11%';
    } else {
        $pkpTotal         = floor(max(0, $totalNetoFiskal) / 1000) * 1000;
        $pphTerutangTotal = floor($pkpTotal * 0.22);
        $labelSkemaWp     = 'WP Badan Umum — Tarif 22% (UU HPP)';
    }

    // Pembagi perbandingan KPLN sesuai PMK 192/PMK.03/2018 Pasal 6
    $pembagiKpln = ($totalNetoLn > $pkpTotal && $totalNetoLn > 0) ? $totalNetoLn : $pkpTotal;

    $rincianNegaraHtml = '';
    foreach ($daftarNegaraValid as $neg) {
        if ($pembagiKpln > 0 && $pphTerutangTotal > 0 && $neg['neto'] > 0) {
            $batasMaks = floor(($neg['neto'] / $pembagiKpln) * $pphTerutangTotal);
        } else {
            $batasMaks = 0;
        }

        $kplnDiakui = min($neg['pajak_dibayar'], $batasMaks);
        $totalKplnDiperbolehkan += $kplnDiakui;

        $hasilPerNegara[] = [
            'nama'               => $neg['nama'],
            'neto'               => $neg['neto'],
            'pajak_dibayar'      => $neg['pajak_dibayar'],
            'batas_maks'         => $batasMaks,
            'kpln_diperbolehkan' => $kplnDiakui,
        ];

        $rincianNegaraHtml .= "&bull; <strong>" . e($neg['nama']) . "</strong>: Batas Maks = (Rp "
            . number_format($neg['neto'], 0, ',', '.') . " / Rp "
            . number_format($pembagiKpln, 0, ',', '.') . ") x Rp "
            . number_format($pphTerutangTotal, 0, ',', '.') . " = Rp "
            . number_format($batasMaks, 0, ',', '.') . " | Dibayar di LN = Rp "
            . number_format($neg['pajak_dibayar'], 0, ',', '.') . " &rarr; <strong>Diakui: Rp "
            . number_format($kplnDiakui, 0, ',', '.') . "</strong><br>";
    }

    $totalKplnDiperbolehkan = min($totalKplnDiperbolehkan, $pphTerutangTotal);
    $pphKurangBayar         = max(0, $pphTerutangTotal - $totalKplnDiperbolehkan);

    $step = 1;
    $teksDn = $penghasilanDn < 0
        ? "-Rp " . number_format(abs($penghasilanDn), 0, ',', '.') . " (Rugi)"
        : "Rp " . number_format($penghasilanDn, 0, ',', '.');

    $langkahHitung  = "{$step}. Penghasilan Neto DN: {$teksDn}<br>"; $step++;
    $langkahHitung .= "{$step}. Total Penghasilan Neto LN: Rp " . number_format($totalNetoLn, 0, ',', '.') . "<br>"; $step++;
    if ($jenisWp === 'op') {
        $langkahHitung .= "{$step}. PTKP WP OP: Rp " . number_format($ptkpOp, 0, ',', '.') . "<br>"; $step++;
    }
    $langkahHitung .= "{$step}. PKP Total: <strong>Rp " . number_format($pkpTotal, 0, ',', '.') . "</strong><br>"; $step++;
    $langkahHitung .= "{$step}. Total PPh Terutang: <strong>Rp " . number_format($pphTerutangTotal, 0, ',', '.') . "</strong><br><br>";
    $langkahHitung .= "<strong>Rincian Per Negara (Ordinary Credit Method):</strong><br>";
    $langkahHitung .= $rincianNegaraHtml;
    $langkahHitung .= "<br><strong>Total KPLN Diperbolehkan: Rp " . number_format($totalKplnDiperbolehkan, 0, ',', '.') . "</strong>";
}

$pageTitle  = 'Kalkulator PPh Pasal 24 — PajakKita';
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
            <a href="<?= $baseUrl ?>/kalkulator/pph24.php" class="px-4 py-2 rounded-xl text-sm font-extrabold bg-slate-900 text-white shadow-xs">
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

            <!-- KOLOM KIRI: FORM INPUT PPH 24 -->
            <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-2xl border border-stone-200/90 shadow-sm">
                <div class="mb-6 pb-5 border-b border-stone-100">
                    <span class="inline-block px-2.5 py-1 bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-extrabold uppercase tracking-wider rounded-md mb-2">
                        PMK No. 192/PMK.03/2018 (KPLN)
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Kalkulator PPh 24</h1>
                    <p class="text-sm text-slate-500 mt-1">Hitung batas maksimum Kredit Pajak Luar Negeri (KPLN) yang dapat dikreditkan di Indonesia.</p>
                </div>

                <form action="" method="POST" id="formPPh24" class="space-y-6">

                    <!-- 1. Subjek Wajib Pajak -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="sm:col-span-2">
                            <label for="jenis_wp" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                                Jenis Wajib Pajak &amp; Tarif PPh Terutang
                            </label>
                            <select name="jenis_wp" id="jenis_wp" onchange="togglePtkpOp()"
                                    class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                <option value="badan_22" <?= oldPph24('jenis_wp', 'badan_22') == 'badan_22' ? 'selected' : '' ?>>WP Badan Umum — Tarif 22% (Pasal 17 ayat 1b UU HPP)</option>
                                <option value="badan_umkm_50" <?= oldPph24('jenis_wp') == 'badan_umkm_50' ? 'selected' : '' ?>>WP Badan Fasilitas Pasal 31E — Tarif Diskon 50% (11%)</option>
                                <option value="op" <?= oldPph24('jenis_wp') == 'op' ? 'selected' : '' ?>>WP Orang Pribadi — Tarif Progresif Pasal 17 (5% – 35%)</option>
                            </select>
                        </div>

                        <!-- PTKP Khusus WP OP -->
                        <div id="wrap_ptkp_op" class="sm:col-span-2 <?= oldPph24('jenis_wp') == 'op' ? '' : 'hidden' ?>">
                            <label for="ptkp_op" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700 mb-2">
                                Status PTKP (Wajib Pajak Orang Pribadi)
                            </label>
                            <select name="ptkp_op" id="ptkp_op"
                                    class="w-full rounded-xl border border-stone-300 bg-white p-3.5 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600">
                                <option value="54000000" <?= oldPph24('ptkp_op', '54000000') == '54000000' ? 'selected' : '' ?>>TK/0 — Rp 54.000.000</option>
                                <option value="58500000" <?= oldPph24('ptkp_op') == '58500000' ? 'selected' : '' ?>>TK/1 atau K/0 — Rp 58.500.000</option>
                                <option value="63000000" <?= oldPph24('ptkp_op') == '63000000' ? 'selected' : '' ?>>TK/2 atau K/1 — Rp 63.000.000</option>
                                <option value="67500000" <?= oldPph24('ptkp_op') == '67500000' ? 'selected' : '' ?>>TK/3 atau K/2 — Rp 67.500.000</option>
                                <option value="72000000" <?= oldPph24('ptkp_op') == '72000000' ? 'selected' : '' ?>>K/3 — Rp 72.000.000</option>
                            </select>
                        </div>
                    </div>

                    <!-- 2. Penghasilan Neto Dalam Negeri -->
                    <div class="bg-stone-50/80 p-5 rounded-xl border border-stone-200 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <label for="penghasilan_dn" class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">
                                Penghasilan Neto Dalam Negeri
                            </label>

                            <input type="hidden" name="status_dn" id="status_dn" value="<?= e(oldPph24('status_dn', 'laba')) ?>">
                            <div class="inline-flex rounded-lg bg-stone-200/80 p-0.5 border border-stone-300/70">
                                <button type="button" id="btn_status_laba" onclick="setStatusDn('laba')"
                                        class="px-2.5 py-1 rounded-md text-xs font-extrabold transition-all cursor-pointer <?= oldPph24('status_dn', 'laba') == 'laba' ? 'bg-white text-emerald-700 shadow-xs' : 'text-slate-600 hover:text-slate-900' ?>">
                                    Laba (+)
                                </button>
                                <button type="button" id="btn_status_rugi" onclick="setStatusDn('rugi')"
                                        class="px-2.5 py-1 rounded-md text-xs font-extrabold transition-all cursor-pointer <?= oldPph24('status_dn') == 'rugi' ? 'bg-white text-rose-600 shadow-xs' : 'text-slate-600 hover:text-slate-900' ?>">
                                    Rugi (&minus;)
                                </button>
                            </div>
                        </div>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm">Rp</span>
                            <input type="text" name="penghasilan_dn" id="penghasilan_dn" required value="<?= e(oldPph24('penghasilan_dn')) ?>"
                                   class="w-full rounded-xl border border-stone-300 bg-white py-3 pl-12 pr-4 text-base font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600 input-rupiah" placeholder="0">
                        </div>
                        <p class="text-[11px] text-slate-500">
                            Pilih <strong>Rugi (&minus;)</strong> jika usaha di dalam negeri mengalami kerugian fiskal pada tahun pajak bersangkutan.
                        </p>
                    </div>

                    <!-- 3. Penghasilan & Pajak Dibayar di Luar Negeri (Per Negara) -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-700">
                                Penghasilan Neto &amp; Pajak Luar Negeri (Per Negara)
                            </label>
                            <button type="button" onclick="tambahNegara()"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-xs font-bold transition-colors cursor-pointer">
                                <span>+ Tambah Negara</span>
                            </button>
                        </div>

                        <?php
                            $oldNama  = oldPph24('negara_nama', ['']);
                            $oldNeto  = oldPph24('negara_neto', ['']);
                            $oldPajak = oldPph24('negara_pajak', ['']);
                        ?>

                        <div id="daftar_negara_container" class="space-y-3.5">
                            <?php foreach ($oldNama as $i => $namaVal): ?>
                            <div class="negara-item bg-stone-50/70 p-4 rounded-xl border border-stone-200 space-y-3 relative">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-800 label-negara">
                                        Negara Sumber Penghasilan #<?= $i + 1 ?>
                                    </span>
                                    <button type="button" onclick="hapusNegara(this)" class="btn-hapus-negara <?= count($oldNama) <= 1 ? 'hidden' : '' ?> text-xs font-bold text-rose-600 hover:underline cursor-pointer">
                                        Hapus
                                    </button>
                                </div>

                                <div>
                                    <input type="text" name="negara_nama[]" value="<?= e($namaVal) ?>" required
                                           class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600"
                                           placeholder="Nama Negara (misal: Singapura, Jepang, Amerika Serikat)">
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Penghasilan Neto di Negara Ini</label>
                                        <div class="relative">
                                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                            <input type="text" name="negara_neto[]" value="<?= e($oldNeto[$i] ?? '') ?>" required
                                                   class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                                        </div>
                                    </div>
                                    <div>
                                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Pajak Dibayar / Dipotong di LN</label>
                                        <div class="relative">
                                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                                            <input type="text" name="negara_pajak[]" value="<?= e($oldPajak[$i] ?? '') ?>" required
                                                   class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <p class="text-[11px] text-slate-500">
                            *Catatan: Kerugian usaha yang diderita di luar negeri tidak boleh digabungkan ke dalam perhitungan penghasilan kena pajak (PMK 192/PMK.03/2018).
                        </p>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="pt-3 flex flex-col sm:flex-row gap-3">
                        <button type="submit" class="flex-1 bg-slate-900 hover:bg-emerald-700 text-white font-bold py-3.5 px-6 rounded-xl shadow-sm hover:shadow transition-all duration-200 flex justify-center items-center gap-2 text-sm cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span>Hitung PPh 24</span>
                        </button>
                        <a href="<?= $baseUrl ?>/kalkulator/pph24.php" class="px-5 py-3.5 bg-stone-100 hover:bg-stone-200/80 text-slate-700 font-bold text-sm rounded-xl text-center transition-colors">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- KOLOM KANAN: RINCIAN HASIL ALA STRUK MODERN (5 Kolom) -->
            <div class="lg:col-span-5 lg:sticky lg:top-24">
                <?php
                    $tampilPkp         = $pkpTotal ?? 0;
                    $tampilPphTotal    = $pphTerutangTotal ?? 0;
                    $tampilDibayarLn   = $totalPajakDibayarLn ?? 0;
                    $tampilKpln        = $totalKplnDiperbolehkan ?? 0;
                    $tampilKurangBayar = $pphKurangBayar ?? 0;
                ?>

                <div id="hasilPerhitungan" class="bg-stone-100/90 border border-stone-200/90 rounded-2xl p-6 sm:p-8 relative shadow-xs">
                    <div class="text-center pb-5">
                        <h2 class="text-lg font-extrabold text-slate-900 underline decoration-2 decoration-slate-900 underline-offset-4">
                            Rincian Hasil KPLN
                        </h2>
                        <?php if ($labelSkemaWp !== null): ?>
                            <p class="text-xs font-semibold text-emerald-700 mt-2"><?= e($labelSkemaWp) ?></p>
                        <?php else: ?>
                            <p class="text-xs text-slate-400 mt-2">Masukkan data DN &amp; LN untuk menghitung kredit pajak</p>
                        <?php endif; ?>
                    </div>

                    <!-- Rincian Angka -->
                    <div class="space-y-3.5 text-sm pt-2">
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">PKP Total (DN + LN)</span>
                            <span class="font-bold text-slate-900">Rp <?= number_format($tampilPkp, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Total PPh Terutang</span>
                            <span class="font-bold text-slate-900">Rp <?= number_format($tampilPphTotal, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">Pajak Dibayar di LN</span>
                            <span class="font-semibold text-slate-700">Rp <?= number_format($tampilDibayarLn, 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-slate-500 font-medium">PPh Masih Harus Dibayar (PPh 29)</span>
                            <span class="font-bold text-amber-700">Rp <?= number_format($tampilKurangBayar, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <!-- Garis Sobekan Struk (Ticket Divider) -->
                    <div class="relative my-6 flex items-center">
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-r border-stone-200 -ml-9 sm:-ml-11"></div>
                        <div class="flex-1 border-t-2 border-dashed border-stone-300 mx-2"></div>
                        <div class="w-5 h-5 rounded-full bg-[#FAF9F6] border-l border-stone-200 -mr-9 sm:-mr-11"></div>
                    </div>

                    <!-- Total Kredit Pajak Luar Negeri yang Diperbolehkan -->
                    <div class="pt-1">
                        <span class="block text-[11px] font-extrabold uppercase tracking-wider text-emerald-800 mb-1">
                            Kredit Pajak Luar Negeri Diperbolehkan
                        </span>
                        <div class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                            Rp <?= number_format($tampilKpln, 0, ',', '.') ?>
                        </div>
                    </div>

                    <!-- Rincian Per Negara & Dasar Hukum -->
                    <?php if (count($hasilPerNegara) > 0): ?>
                        <div class="mt-6 pt-4 border-t border-stone-200/80 space-y-3">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-slate-700">Perbandingan Per Negara:</p>
                            <div class="space-y-2">
                                <?php foreach ($hasilPerNegara as $neg): ?>
                                    <div class="bg-white/90 p-3 rounded-xl border border-stone-200/80 text-xs space-y-1">
                                        <div class="flex justify-between font-extrabold text-slate-900">
                                            <span><?= e($neg['nama']) ?></span>
                                            <span class="text-emerald-700">Diakui: Rp <?= number_format($neg['kpln_diperbolehkan'], 0, ',', '.') ?></span>
                                        </div>
                                        <div class="flex justify-between text-[11px] text-slate-500">
                                            <span>Batas Maks: Rp <?= number_format($neg['batas_maks'], 0, ',', '.') ?></span>
                                            <span>Dibayar LN: Rp <?= number_format($neg['pajak_dibayar'], 0, ',', '.') ?></span>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="text-[11px] text-slate-600 font-mono bg-white/80 p-3 rounded-xl border border-stone-200/80 leading-relaxed">
                                <?= $langkahHitung ?>
                            </div>
                            <p class="text-[11px] italic text-slate-400 pt-1">
                                *Dasar Hukum: <?= e($dasarHukum) ?>
                            </p>
                            <?= formUnduhExcel('pph24', $_POST) ?>
                        </div>
                    <?php else: ?>
                        <p class="text-[11px] italic text-slate-400 mt-6">
                            *Batas maksimum KPLN dihitung per negara berdasarkan perbandingan penghasilan neto luar negeri terhadap PKP total.
                        </p>
                        <?php if ($labelSkemaWp !== null): ?>
                            <?= formUnduhExcel('pph24', $_POST) ?>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    function togglePtkpOp() {
        const jenis = document.getElementById('jenis_wp').value;
        const wrapPtkp = document.getElementById('wrap_ptkp_op');
        if (jenis === 'op') {
            wrapPtkp.classList.remove('hidden');
        } else {
            wrapPtkp.classList.add('hidden');
        }
    }

    function bindRupiahInputs(scope = document) {
        scope.querySelectorAll('.input-rupiah').forEach(input => {
            if (input.dataset.bound === '1') return;
            input.dataset.bound = '1';
            input.addEventListener('input', function () {
                const raw = this.value.replace(/[^0-9]/g, '');
                this.value = raw !== '' ? new Intl.NumberFormat('id-ID').format(raw) : '';
            });
        });
    }

    function updateNomorNegara() {
        const items = document.querySelectorAll('#daftar_negara_container .negara-item');
        items.forEach((item, idx) => {
            const label = item.querySelector('.label-negara');
            const btnHapus = item.querySelector('.btn-hapus-negara');
            if (label) label.textContent = `Negara Sumber Penghasilan #${idx + 1}`;
            if (btnHapus) btnHapus.classList.toggle('hidden', items.length <= 1);
        });
    }

    function tambahNegara() {
        const container = document.getElementById('daftar_negara_container');
        const indexBaru = container.querySelectorAll('.negara-item').length + 1;
        const div = document.createElement('div');
        div.className = 'negara-item bg-stone-50/70 p-4 rounded-xl border border-stone-200 space-y-3 relative';
        div.innerHTML = `
            <div class="flex items-center justify-between gap-2">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-emerald-800 label-negara">
                    Negara Sumber Penghasilan #${indexBaru}
                </span>
                <button type="button" onclick="hapusNegara(this)" class="btn-hapus-negara text-xs font-bold text-rose-600 hover:underline cursor-pointer">
                    Hapus
                </button>
            </div>
            <div>
                <input type="text" name="negara_nama[]" required
                       class="w-full rounded-lg border border-stone-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-800 focus:ring-2 focus:ring-emerald-600 focus:border-emerald-600"
                       placeholder="Nama Negara (misal: Singapura, Jepang, Amerika Serikat)">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Penghasilan Neto di Negara Ini</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                        <input type="text" name="negara_neto[]" required
                               class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                    </div>
                </div>
                <div>
                    <label class="block text-[11px] font-bold text-slate-600 mb-1">Pajak Dibayar / Dipotong di LN</label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-xs">Rp</span>
                        <input type="text" name="negara_pajak[]" required
                               class="w-full rounded-lg border border-stone-300 bg-white py-2.5 pl-10 pr-3 text-sm font-extrabold text-slate-900 focus:ring-2 focus:ring-emerald-600 input-rupiah" placeholder="0">
                    </div>
                </div>
            </div>
        `;
        container.appendChild(div);
        bindRupiahInputs(div);
        updateNomorNegara();
    }

    function hapusNegara(btn) {
        const item = btn.closest('.negara-item');
        if (item) {
            item.remove();
            updateNomorNegara();
        }
    }

    function setStatusDn(status) {
        document.getElementById('status_dn').value = status;
        const btnLaba = document.getElementById('btn_status_laba');
        const btnRugi = document.getElementById('btn_status_rugi');

        if (status === 'laba') {
            btnLaba.className = 'px-2.5 py-1 rounded-md text-xs font-extrabold transition-all cursor-pointer bg-white text-emerald-700 shadow-xs';
            btnRugi.className = 'px-2.5 py-1 rounded-md text-xs font-extrabold transition-all cursor-pointer text-slate-600 hover:text-slate-900';
        } else {
            btnRugi.className = 'px-2.5 py-1 rounded-md text-xs font-extrabold transition-all cursor-pointer bg-white text-rose-600 shadow-xs';
            btnLaba.className = 'px-2.5 py-1 rounded-md text-xs font-extrabold transition-all cursor-pointer text-slate-600 hover:text-slate-900';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        bindRupiahInputs();
        updateNomorNegara();
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>