<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/data_edukasi.php';

$slug    = trim((string) ($_GET['slug'] ?? ''));
$artikel = $slug !== '' ? getArtikelBySlug($slug) : null;

if (!$artikel) {
    http_response_code(404);
    $pageTitle  = 'Materi Tidak Ditemukan — PajakKita';
    $activePage = 'edukasi';
    include __DIR__ . '/includes/header.php';
    include __DIR__ . '/includes/navbar.php';
    ?>
    <div class="bg-kawung-light min-h-screen text-black py-20">
        <div class="max-w-xl mx-auto px-4 text-center">
            <div class="bg-white rounded-3xl border border-[#DDD5C7] border-aksen-emas p-8 sm:p-10 shadow-sm space-y-4">
                <span class="inline-block px-3 py-1 rounded-full bg-[#EFEAE0] border border-[#B88B4A]/60 text-xs font-extrabold uppercase">
                    404 — Materi Tidak Ditemukan
                </span>
                <h1 class="font-nusantara text-2xl font-bold text-black">Artikel Edukasi Tidak Tersedia</h1>
                <p class="text-sm text-black/70">Materi yang Anda cari tidak ditemukan atau tautan sudah berubah.</p>
                <div class="pt-2">
                    <a href="<?= $baseUrl ?>/edukasi.php" class="inline-block px-5 py-3 rounded-xl bg-[#1B2A4A] text-white text-xs font-extrabold">
                        &larr; Kembali ke Pusat Edukasi
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$semuaArtikel   = getArtikelData();
$artikelLainnya = array_slice(
    array_values(array_filter($semuaArtikel, fn($item) => $item['slug'] !== $slug)),
    0,
    3
);

$pageTitle  = $artikel['judul'] . ' — PajakKita';
$activePage = 'edukasi';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="bg-kawung-light min-h-screen text-black py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb Navigasi -->
        <div class="flex flex-wrap items-center gap-2 text-xs font-bold text-black/65 mb-6">
            <a href="<?= $baseUrl ?>/edukasi.php" class="hover:text-black hover:underline">&larr; Kembali ke Pusat Edukasi</a>
            <span>/</span>
            <span class="text-black"><?= e($artikel['kategori']) ?></span>
        </div>

        <!-- Kontainer Utama Artikel -->
        <article class="bg-white rounded-3xl border border-[#DDD5C7] border-aksen-emas p-6 sm:p-12 shadow-sm">
            <header class="pb-6 mb-8 border-b border-[#EFEAE0]">
                <div class="flex flex-wrap items-center gap-2.5 mb-4">
                    <span class="px-3 py-1 rounded-md bg-[#EFEAE0] border border-[#B88B4A]/50 text-black text-xs font-extrabold">
                        <?= e($artikel['kategori']) ?>
                    </span>
                    <span class="px-3 py-1 rounded-md bg-[#F7F4EE] border border-[#DDD5C7] text-black text-xs font-bold">
                        <?= e($artikel['jalur']) ?>
                    </span>
                    <span class="text-xs font-semibold text-black/55">
- <?= e($artikel['waktu_baca']) ?>
                    </span>
                </div>

                <h1 class="font-nusantara text-2xl sm:text-4xl font-bold text-black leading-tight">
                    <?= e($artikel['judul']) ?>
                </h1>

                <p class="text-base text-black/70 mt-4 leading-relaxed">
                    <?= e($artikel['ringkasan']) ?>
                </p>

                <div class="mt-4 pt-4 border-t border-dashed border-[#DDD5C7] text-xs text-black/65">
                    <strong>Dasar Hukum:</strong> <?= e($artikel['dasar_hukum']) ?>
                </div>
            </header>

            <!-- Isi Materi -->
            <div class="space-y-8 text-black">
                <?php foreach ($artikel['bagian'] as $blok): ?>
                    <section class="space-y-3">
                        <h2 class="font-nusantara text-xl font-bold text-black">
                            <?= e($blok['subjudul']) ?>
                        </h2>
                        <p class="text-sm sm:text-base text-black/80 leading-relaxed">
                            <?= e($blok['paragraf']) ?>
                        </p>

                        <?php if (!empty($blok['poin'])): ?>
                            <ul class="space-y-2.5 pt-1 pl-4 border-l-2 border-[#B88B4A]">
                                <?php foreach ($blok['poin'] as $poin): ?>
                                    <li class="text-sm text-black/80 leading-relaxed">
                                        <?= e($poin) ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </section>
                <?php endforeach; ?>
            </div>

            <!-- Kotak CTA Langsung ke Kalkulator Terkait -->
            <div class="mt-10 p-6 sm:p-8 rounded-2xl bg-[#1B2A4A] bg-kawung-dark text-white border border-[#B88B4A] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-white/75">Praktik Langsung</span>
                    <h3 class="font-nusantara text-lg sm:text-xl font-bold text-white mt-0.5">
                        Ingin mencoba simulasi angkanya?
                    </h3>
                </div>
                <a href="<?= $baseUrl . e($artikel['kalkulator_url']) ?>"
                   style="color: #000000 !important;"
                   class="shrink-0 px-5 py-3 rounded-xl bg-white hover:bg-[#EFEAE0] text-xs font-extrabold transition-colors text-center">
                    <?= e($artikel['kalkulator_label']) ?> &rarr;
                </a>
            </div>
        </article>

        <!-- Rekomendasi Materi Lainnya -->
        <div class="mt-14">
            <h3 class="font-nusantara text-xl font-bold text-black mb-5">Materi Edukasi Lainnya</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <?php foreach ($artikelLainnya as $lain): ?>
                    <a href="<?= $baseUrl ?>/edukasi-detail.php?slug=<?= urlencode($lain['slug']) ?>" class="bg-white rounded-2xl border border-[#DDD5C7] p-5 hover:shadow-md transition-all flex flex-col justify-between">
                        <div>
                            <span class="text-[11px] font-extrabold px-2 py-0.5 rounded bg-[#EFEAE0] text-black">
                                <?= e($lain['kategori']) ?>
                            </span>
                            <h4 class="font-bold text-sm text-black mt-3 leading-snug">
                                <?= e($lain['judul']) ?>
                            </h4>
                        </div>
                        <span class="mt-4 text-xs font-extrabold text-black underline">Baca Selengkapnya &rarr;</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>