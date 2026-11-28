<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/includes/data_edukasi.php';

$artikelList    = getArtikelData();
$kamusList      = getKamusData();
$tarifPasal17   = getTarifPasal17Data();
$jatuhTempoList = getJatuhTempoData();

$pageTitle  = 'Edukasi & Panduan Pajak Indonesia — PajakKita';
$activePage = 'edukasi';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="bg-kawung-light min-h-screen text-black py-12"
     x-data="{
         jalurAktif: 'Semua',
         cariKamus: '',
         teksKetik: '',
         kataIndex: 0,
         charIndex: 0,
         sedangMenghapus: false,
         kamusData: <?= htmlspecialchars(json_encode($kamusList, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8') ?>,
         get hasilKamus() {
             const q = this.cariKamus.toLowerCase().trim();
             if (!q) return this.kamusData;
             return this.kamusData.filter(item =>
                 item.istilah.toLowerCase().includes(q) ||
                 item.arti.toLowerCase().includes(q) ||
                 item.kategori.toLowerCase().includes(q)
             );
         },
         init() {
             const daftarKata = this.kamusData.map(item => item.istilah);
             if (!daftarKata.length) return;

             const jalankanKetik = () => {
                 if (this.cariKamus !== '') {
                     setTimeout(jalankanKetik, 300);
                     return;
                 }

                 const kataSekarang = daftarKata[this.kataIndex];

                 if (!this.sedangMenghapus) {
                     this.teksKetik = kataSekarang.substring(0, this.charIndex + 1);
                     this.charIndex++;

                     if (this.charIndex === kataSekarang.length) {
                         this.sedangMenghapus = true;
                         setTimeout(jalankanKetik, 1600);
                         return;
                     }
                     setTimeout(jalankanKetik, 75);
                 } else {
                     this.teksKetik = kataSekarang.substring(0, this.charIndex - 1);
                     this.charIndex--;

                     if (this.charIndex === 0) {
                         this.sedangMenghapus = false;
                         this.kataIndex = (this.kataIndex + 1) % daftarKata.length;
                         setTimeout(jalankanKetik, 350);
                         return;
                     }
                     setTimeout(jalankanKetik, 40);
                 }
             };

             jalankanKetik();
         }
     }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">

        <!-- 1. HEADER & FILTER ARTIKEL -->
        <section>
            <div class="max-w-3xl mb-10">
                <span class="inline-block px-3 py-1 rounded-full bg-[#EFEAE0] border border-[#B88B4A]/60 text-black text-xs font-extrabold uppercase tracking-wider mb-3">
                    Pusat Literasi Perpajakan
                </span>
                <h1 class="font-nusantara text-3xl sm:text-5xl font-bold text-black tracking-tight leading-tight">
                    Edukasi &amp; Panduan Pajak Indonesia
                </h1>
                <p class="text-base text-black/70 mt-3 leading-relaxed">
                    Pelajari aturan dasar perpajakan, panduan PTKP, skema TER PPh 21, hingga fasilitas UMKM 0,5% dengan bahasa ringkas yang langsung terhubung ke kalkulator simulasi.
                </p>
            </div>

            <!-- Filter Jalur Profil Wajib Pajak -->
            <div class="flex flex-wrap items-center gap-2 mb-8 pb-4 border-b border-[#DDD5C7]">
                <?php foreach (['Semua', 'Karyawan & Freelancer', 'UMKM & Usaha', 'Investasi & Lintas Negara'] as $jalur): ?>
                    <button type="button"
                            @click="jalurAktif = '<?= e($jalur) ?>'"
                            :class="jalurAktif === '<?= e($jalur) ?>'
                                ? 'bg-[#1B2A4A] text-white shadow-xs'
                                : 'bg-white text-black border border-[#DDD5C7] hover:bg-[#EFEAE0]'"
                            class="px-4 py-2 rounded-xl text-xs font-extrabold transition-all cursor-pointer">
                        <?= e($jalur) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <!-- Grid Kartu Artikel -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($artikelList as $item): ?>
                    <article x-show="jalurAktif === 'Semua' || jalurAktif === '<?= e($item['jalur']) ?>'"
                             x-transition
                             class="bg-white rounded-2xl border border-[#DDD5C7] border-aksen-emas p-6 sm:p-7 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between gap-2 mb-4">
                                <span class="px-2.5 py-1 rounded-md bg-[#EFEAE0] border border-[#B88B4A]/50 text-black text-[11px] font-extrabold">
                                    <?= e($item['kategori']) ?>
                                </span>
                                <span class="text-[11px] font-semibold text-black/55">
                                    <?= e($item['waktu_baca']) ?>
                                </span>
                            </div>

                            <h2 class="font-nusantara text-xl font-bold text-black leading-snug">
                                <a href="<?= $baseUrl ?>/edukasi-detail.php?slug=<?= urlencode($item['slug']) ?>" class="hover:underline">
                                    <?= e($item['judul']) ?>
                                </a>
                            </h2>

                            <p class="text-sm text-black/65 mt-2.5 leading-relaxed">
                                <?= e($item['ringkasan']) ?>
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-[#EFEAE0] flex items-center justify-between gap-3">
                            <a href="<?= $baseUrl ?>/edukasi-detail.php?slug=<?= urlencode($item['slug']) ?>" class="text-xs font-extrabold uppercase tracking-wider text-black hover:underline">
                                Baca Materi &rarr;
                            </a>
                            <a href="<?= $baseUrl . e($item['kalkulator_url']) ?>" class="px-3 py-1.5 rounded-lg bg-[#1B2A4A] hover:bg-[#111C33] text-white text-[11px] font-bold transition-colors">
                                Coba Kalkulator
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- 2. KAMUS ISTILAH PAJAK (PENCARIAN INSTAN + ANIMASI KETIK) -->
        <section id="kamus-pajak" class="bg-white rounded-3xl border border-[#DDD5C7] border-aksen-emas p-6 sm:p-10 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pb-6 border-b border-[#EFEAE0]">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-black/60">Glosarium</span>
                    <h2 class="font-nusantara text-2xl sm:text-3xl font-bold text-black mt-1">
                        Kamus Istilah Perpajakan
                    </h2>
                    <p class="text-sm text-black/65 mt-1">
                        Cari arti singkatan dan istilah yang sering muncul saat mengisi formulir pajak.
                    </p>
                </div>

                <!-- Kotak Pencarian Kamus (Gaya DJP + Animasi Ketik) -->
                <div class="w-full md:w-96 relative">
                    <input type="text"
                           x-model="cariKamus"
                           aria-label="Cari istilah perpajakan"
                           class="w-full rounded-xl border-2 border-[#B88B4A] bg-[#F7F4EE] pl-4 pr-14 py-3 text-sm font-medium text-black focus:bg-white focus:border-[#1B2A4A] focus:ring-2 focus:ring-[#B88B4A]/30 transition-all">

                    <!-- Teks Ketik Otomatis & Kursor Berkedip (Tetap jalan saat diklik, hilang saat sudah diisi huruf) -->
                    <div x-show="cariKamus === ''"
                         class="pointer-events-none absolute inset-y-0 left-4 right-14 flex items-center overflow-hidden text-sm text-black/60 select-none">
                        <span class="truncate" x-text="teksKetik"></span>
                        <span class="inline-block w-[1.5px] h-4 bg-black ml-0.5 shrink-0 animate-pulse"></span>
                    </div>

                    <!-- Tombol Hapus Cepat (Muncul saat user sudah mengetik) -->
                    <button type="button"
                            x-show="cariKamus !== ''"
                            @click="cariKamus = ''"
                            style="display: none;"
                            title="Hapus pencarian"
                            class="absolute inset-y-0 right-12 px-2 flex items-center text-black/50 hover:text-black cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>

                    <!-- Kotak Ikon Kaca Pembesar di Kanan -->
                    <div class="pointer-events-none absolute inset-y-1.5 right-1.5 w-10 rounded-lg bg-[#B88B4A] flex items-center justify-center text-black">
                        <svg class="w-4 h-4 stroke-[2.5]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mt-6">
                <template x-for="item in hasilKamus" :key="item.istilah">
                    <div class="p-4 rounded-xl bg-[#F7F4EE] border border-[#DDD5C7] space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-extrabold text-black" x-text="item.istilah"></h3>
                            <span class="px-2 py-0.5 rounded bg-white border border-[#DDD5C7] text-[10px] font-bold text-black" x-text="item.kategori"></span>
                        </div>
                        <p class="text-xs text-black/70 leading-relaxed" x-text="item.arti"></p>
                    </div>
                </template>
            </div>

            <div x-show="hasilKamus.length === 0" style="display: none;" class="py-10 text-center text-sm text-black/60">
                Istilah yang Anda cari tidak ditemukan di kamus.
            </div>
        </section>

        <!-- 3. CONTEKAN CEPAT (CHEAT SHEET) TARIF & JATUH TEMPO -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            <!-- Tabel Kiri: Lapisan Tarif Progresif Pasal 17 UU HPP -->
            <div class="lg:col-span-5 bg-white rounded-2xl border border-[#DDD5C7] border-aksen-emas p-6 sm:p-7 shadow-sm">
                <span class="text-xs font-extrabold uppercase tracking-widest text-black/60">Referensi Tarif</span>
                <h2 class="font-nusantara text-xl sm:text-2xl font-bold text-black mt-1 mb-4">
                    Tarif Progresif Pasal 17 UU HPP
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs tabular-nums">
                        <thead>
                            <tr class="border-b-2 border-[#DDD5C7] text-black font-extrabold uppercase">
                                <th class="py-2.5 pr-2">Lapisan</th>
                                <th class="py-2.5 px-2">Rentang PKP Setahun</th>
                                <th class="py-2.5 pl-2 text-right">Tarif</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFEAE0]">
                            <?php foreach ($tarifPasal17 as $row): ?>
                                <tr>
                                    <td class="py-3 pr-2 font-bold text-black"><?= e($row['lapisan']) ?></td>
                                    <td class="py-3 px-2 text-black/75"><?= e($row['rentang']) ?></td>
                                    <td class="py-3 pl-2 text-right font-extrabold text-black"><?= e($row['tarif']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="text-[11px] text-black/60 mt-4">
                    *Berlaku untuk penghitungan PPh Tahunan Wajib Pajak Orang Pribadi (Formulir 1721-A1/A2 dan SPT Tahunan OP).
                </p>
            </div>

            <!-- Tabel Kanan: Kalender Batas Waktu Setor & Lapor Pajak -->
            <div class="lg:col-span-7 bg-white rounded-2xl border border-[#DDD5C7] border-aksen-emas p-6 sm:p-7 shadow-sm">
                <span class="text-xs font-extrabold uppercase tracking-widest text-black/60">Kalender Kepatuhan</span>
                <h2 class="font-nusantara text-xl sm:text-2xl font-bold text-black mt-1 mb-4">
                    Batas Waktu Penyetoran &amp; Pelaporan SPT
                </h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b-2 border-[#DDD5C7] text-black font-extrabold uppercase">
                                <th class="py-2.5 pr-2">Jenis Pajak</th>
                                <th class="py-2.5 px-2">Batas Setor</th>
                                <th class="py-2.5 pl-2">Batas Lapor SPT</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFEAE0]">
                            <?php foreach ($jatuhTempoList as $jt): ?>
                                <tr>
                                    <td class="py-3 pr-2 font-bold text-black"><?= e($jt['jenis']) ?></td>
                                    <td class="py-3 px-2 text-black/75"><?= e($jt['batas_setor']) ?></td>
                                    <td class="py-3 pl-2 font-semibold text-black"><?= e($jt['batas_lapor']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <p class="text-[11px] text-black/60 mt-4">
                    *Apabila tanggal jatuh tempo bertepatan dengan hari libur nasional atau akhir pekan, batas waktu bergeser ke hari kerja berikutnya.
                </p>
            </div>

        </section>

    </div>
</div>

<script>
if (!window.Alpine) {
    const alpineScript = document.createElement('script');
    alpineScript.defer = true;
    alpineScript.src = 'https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js';
    document.head.appendChild(alpineScript);
}
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>