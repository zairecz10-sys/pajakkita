<?php
require_once __DIR__ . '/config/koneksi.php';
$pageTitle  = 'PajakKita — Hitung Pajak Lebih Akurat, Transparan, Tanpa Rumit';
$activePage = 'beranda';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';

$layananPajak = [
    [
        'kode'   => 'PPh Pasal 21',
        'judul'  => 'Pajak Penghasilan Karyawan & Pribadi',
        'desc'   => 'Hitung potongan bulanan (TER), final pesangon, bukan pegawai, hingga formulir tahunan 1721-A1/A2.',
        'status' => 'tersedia',
        'link'   => $baseUrl . '/kalkulator/pph21.php'
    ],
    [
        'kode'   => 'PPh Pasal 4 Ayat (2)',
        'judul'  => 'PPh Final (Termasuk PPh UMKM 0,5%)',
        'desc'   => 'Perhitungan pajak final atas omzet UMKM (PP 55/2022), sewa tanah/bangunan, dan jasa konstruksi.',
        'status' => 'tersedia',
        'link'   => $baseUrl . '/kalkulator/pph4-ayat2.php'
    ],
    [
        'kode'   => 'PPh Pasal 23',
        'judul'  => 'Pajak Atas Jasa, Modal & Dividen',
        'desc'   => 'Simulasi pemotongan tarif 2% untuk jasa teknik/manajemen dan 15% untuk royalti maupun hadiah.',
        'status' => 'tersedia',
        'link'   => $baseUrl . '/kalkulator/pph23.php'
    ],
    [
        'kode'   => 'PPh Pasal 22',
        'judul'  => 'Pajak Pemungutan Kegiatan Impor & BUMN',
        'desc'   => 'Kalkulasi pemungutan pajak atas transaksi barang mewah, impor, dan belanja instansi pemerintah.',
        'status' => 'tersedia',
        'link'   => $baseUrl . '/kalkulator/pph22.php'
    ],
    [
        'kode'   => 'PPh Pasal 24',
        'judul'  => 'Kredit Pajak Luar Negeri',
        'desc'   => 'Hitung batas maksimum kredit pajak yang dapat dikurangkan atas penghasilan dari luar negeri.',
        'status' => 'tersedia',
        'link'   => $baseUrl . '/kalkulator/pph24.php'
    ],
    [
        'kode'   => 'PPh Pasal 25',
        'judul'  => 'Angsuran Pajak Bulanan',
        'desc'   => 'Estimasi angsuran pajak penghasilan bulanan untuk meringankan beban pelunasan akhir tahun.',
        'status' => 'tersedia',
        'link'   => $baseUrl . '/kalkulator/pph25.php'
    ],
    [
        'kode'   => 'PPh Pasal 26',
        'judul'  => 'Pajak Wajib Pajak Luar Negeri',
        'desc'   => 'Perhitungan pemotongan tarif 20% atau tarif P3B (Tax Treaty) atas penghasilan subjek luar negeri.',
        'status' => 'tersedia',
        'link'   => $baseUrl . '/kalkulator/pph26.php'
    ],
];
?>

<div class="bg-kawung-light text-black overflow-x-hidden">

    <!-- 0. HERO SECTION -->
    <section class="relative pt-16 pb-24 lg:pt-24 lg:pb-32 border-b border-[#DDD5C7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

                <!-- Kiri: Headline & CTA -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#EFEAE0] border border-[#B88B4A]/60 text-black text-xs font-extrabold tracking-wide uppercase">
                        <span class="w-2 h-2 rounded-full bg-[#1B2A4A] animate-pulse"></span>
                        Sesuai Regulasi UU HPP &amp; Tarif TER Terbaru
                    </div>

                    <h1 class="gsap-reveal-words font-nusantara text-4xl sm:text-5xl lg:text-6xl font-bold text-black tracking-tight leading-[1.12]">
                        Hitung Pajak Lebih Akurat, Transparan, Tanpa Rumit.
                    </h1>

                    <p class="text-lg text-black/70 leading-relaxed max-w-2xl">
                        Asisten perpajakan digital untuk simulasi PPh 21 bulanan, tahunan (1721-A1/A2), hingga panduan regulasi DJP yang mudah dipahami siapa saja.
                    </p>

                    <div class="pt-2 flex flex-wrap items-center gap-4">
                        <a href="<?= $baseUrl ?>/kalkulator/pph21.php" class="px-7 py-4 bg-[#1B2A4A] hover:bg-[#111C33] text-white font-bold text-sm rounded-xl shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2">
                            <span>Mulai Hitung PPh 21</span>
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <a href="#layanan-kalkulator" class="px-7 py-4 bg-white hover:bg-[#EFEAE0] text-black border border-[#DDD5C7] font-bold text-sm rounded-xl transition-all duration-300">
                            Lihat Semua Layanan
                        </a>
                    </div>
                </div>

                <!-- Kanan: Visual Pratinjau Simulasi -->
                <div class="lg:col-span-5">
                    <div class="gsap-card bg-white rounded-2xl p-6 sm:p-8 shadow-xl border border-[#DDD5C7] border-aksen-emas relative">
                        <div class="flex items-center justify-between border-b border-[#EFEAE0] pb-4 mb-5">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider text-black/55">Simulasi Cepat</span>
                                <h3 class="text-base font-extrabold text-black">Formulir 1721-A1 (Tahunan)</h3>
                            </div>
                            <span class="px-2.5 py-1 bg-[#EFEAE0] border border-[#B88B4A]/50 text-black text-xs font-extrabold rounded-md">Real-Time</span>
                        </div>

                        <div class="space-y-3 text-sm tabular-nums">
                            <div class="flex justify-between py-2 border-b border-dashed border-[#DDD5C7]">
                                <span class="text-black/65">Penghasilan Bruto Setahun</span>
                                <span class="font-bold text-black">Rp 120.000.000</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-dashed border-[#DDD5C7]">
                                <span class="text-black/65">Status PTKP (TK/0)</span>
                                <span class="font-semibold text-black">Rp 54.000.000</span>
                            </div>
                            <div class="flex justify-between py-2 border-b border-dashed border-[#DDD5C7]">
                                <span class="text-black/65">Penghasilan Kena Pajak</span>
                                <span class="font-semibold text-black">Rp 60.000.000</span>
                            </div>
                            <div class="mt-4 p-4 rounded-xl bg-[#1B2A4A] bg-kawung-dark text-white flex justify-between items-center">
                                <span class="text-xs uppercase tracking-wider text-white/80 font-semibold">Estimasi PPh Terutang</span>
                                <span class="text-xl font-extrabold text-white">Rp 3.000.000</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 1. LAYANAN KALKULATOR PAJAK -->
    <section id="layanan-kalkulator" class="py-20 lg:py-28">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl mb-14">
                <span class="text-xs font-extrabold uppercase tracking-widest text-black/60">Layanan Perpajakan</span>
                <h2 class="gsap-reveal-words font-nusantara text-3xl sm:text-4xl font-bold text-black mt-2">
                    Pilih Jenis Kalkulator Pajak Anda
                </h2>
                <p class="text-black/65 mt-3 text-base">
                    Kami terus memperluas cakupan jenis pajak di Indonesia untuk memudahkan kepatuhan administrasi Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($layananPajak as $item): ?>
                    <?php if ($item['status'] === 'tersedia'): ?>
                        <a href="<?= $item['link'] ?>" class="gsap-card group bg-white rounded-2xl p-7 border border-[#DDD5C7] border-aksen-emas shadow-md hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span class="px-3 py-1 bg-[#1B2A4A] text-white text-xs font-bold rounded-lg">
                                        <?= e($item['kode']) ?>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-[#EFEAE0] border border-[#B88B4A]/50 text-black text-xs font-bold rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#1B2A4A]"></span>
                                        Tersedia
                                    </span>
                                </div>
                                <h3 class="text-xl font-extrabold text-black transition-colors">
                                    <?= e($item['judul']) ?>
                                </h3>
                                <p class="text-sm text-black/65 mt-2.5 leading-relaxed">
                                    <?= e($item['desc']) ?>
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-[#EFEAE0] flex items-center text-sm font-extrabold text-black">
                                <span>Gunakan Kalkulator</span>
                                <svg class="w-4 h-4 ms-1.5 text-black group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </div>
                        </a>
                    <?php else: ?>
                        <div class="gsap-card bg-[#EFEAE0]/70 rounded-2xl p-7 border border-[#DDD5C7] flex flex-col justify-between opacity-85">
                            <div>
                                <div class="flex items-center justify-between mb-4">
                                    <span class="px-3 py-1 bg-[#EFEAE0] text-black text-xs font-bold rounded-lg">
                                        <?= e($item['kode']) ?>
                                    </span>
                                    <span class="px-2.5 py-1 bg-white text-black text-xs font-semibold rounded-full border border-[#DDD5C7]">
                                        Segera Hadir
                                    </span>
                                </div>
                                <h3 class="text-lg font-bold text-black">
                                    <?= e($item['judul']) ?>
                                </h3>
                                <p class="text-sm text-black/65 mt-2.5 leading-relaxed">
                                    <?= e($item['desc']) ?>
                                </p>
                            </div>
                            <div class="mt-6 pt-4 border-t border-[#DDD5C7] text-xs font-semibold text-black/55">
                                Dalam tahap pengembangan
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 2. MENGAPA MEMILIH PajakKita & 3. CARA MENGGUNAKAN -->
    <section class="py-20 lg:py-28 bg-[#1B2A4A] bg-kawung-dark text-white border-t-4 border-[#B88B4A]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-24">

            <!-- Bagian 2: Mengapa Memilih PajakKita -->
            <div>
                <div class="max-w-2xl mb-12">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-white/75">Keunggulan Platform</span>
                    <h2 class="gsap-reveal-words font-nusantara text-3xl sm:text-4xl font-bold text-white mt-2">
                        Mengapa Memilih PajakKita?
                    </h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="gsap-card bg-white/5 border border-white/15 p-6 rounded-2xl">
                        <div class="w-10 h-10 rounded-xl bg-white/10 border border-[#B88B4A] flex items-center justify-center text-white font-bold mb-4">01</div>
                        <h3 class="text-lg font-bold text-white mb-2">Perhitungan Lebih Praktis</h3>
                        <p class="text-sm text-white/75 leading-relaxed">Otomatisasi kolom dari bruto hingga pajak terutang tanpa perlu rumus Excel manual.</p>
                    </div>

                    <div class="gsap-card bg-white/5 border border-white/15 p-6 rounded-2xl">
                        <div class="w-10 h-10 rounded-xl bg-white/10 border border-[#B88B4A] flex items-center justify-center text-white font-bold mb-4">02</div>
                        <h3 class="text-lg font-bold text-white mb-2">Rincian Mudah Dipahami</h3>
                        <p class="text-sm text-white/75 leading-relaxed">Dilengkapi penjabaran langkah hitung lapis demi lapis sehingga Anda tahu asal-usul angkanya.</p>
                    </div>

                    <div class="gsap-card bg-white/5 border border-white/15 p-6 rounded-2xl">
                        <div class="w-10 h-10 rounded-xl bg-white/10 border border-[#B88B4A] flex items-center justify-center text-white font-bold mb-4">03</div>
                        <h3 class="text-lg font-bold text-white mb-2">Tarif &amp; Dasar Hukum</h3>
                        <p class="text-sm text-white/75 leading-relaxed">Setiap hasil simulasi menyertakan referensi pasal dan peraturan pemerintah yang berlaku.</p>
                    </div>

                    <div class="gsap-card bg-white/5 border border-white/15 p-6 rounded-2xl">
                        <div class="w-10 h-10 rounded-xl bg-white/10 border border-[#B88B4A] flex items-center justify-center text-white font-bold mb-4">04</div>
                        <h3 class="text-lg font-bold text-white mb-2">Materi Edukasi Terpadu</h3>
                        <p class="text-sm text-white/75 leading-relaxed">Belajar istilah perpajakan langsung dari kamus dan panduan ringkas di dalam satu platform.</p>
                    </div>
                </div>
            </div>

            <!-- Bagian 3: Cara Menggunakan PajakKita -->
            <div class="pt-12 border-t border-white/15">
                <div class="text-center max-w-2xl mx-auto mb-14">
                    <span class="text-xs font-extrabold uppercase tracking-widest text-white/75">Alur Penggunaan</span>
                    <h2 class="gsap-reveal-words font-nusantara text-3xl sm:text-4xl font-bold text-white mt-2">
                        Cara Menggunakan PajakKita
                    </h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative">
                    <div class="gsap-card text-center space-y-3">
                        <div class="w-12 h-12 mx-auto rounded-full bg-white border-2 border-[#B88B4A] font-extrabold flex items-center justify-center text-lg shadow-lg" style="color: #000000 !important;">1</div>
                        <h4 class="font-bold text-base text-white">Pilih Jenis Pajak</h4>
                        <p class="text-sm text-white/75">Tentukan jenis pemotongan (Bulanan, Final, Tidak Final, atau Tahunan).</p>
                    </div>

                    <div class="gsap-card text-center space-y-3">
                        <div class="w-12 h-12 mx-auto rounded-full bg-white border-2 border-[#B88B4A] font-extrabold flex items-center justify-center text-lg shadow-lg" style="color: #000000 !important;">2</div>
                        <h4 class="font-bold text-base text-white">Isi Formulir</h4>
                        <p class="text-sm text-white/75">Masukkan nominal penghasilan bruto, status PTKP, dan pengurang sesuai kondisi.</p>
                    </div>

                    <div class="gsap-card text-center space-y-3">
                        <div class="w-12 h-12 mx-auto rounded-full bg-white border-2 border-[#B88B4A] font-extrabold flex items-center justify-center text-lg shadow-lg" style="color: #000000 !important;">3</div>
                        <h4 class="font-bold text-base text-white">Tekan Tombol Hitung</h4>
                        <p class="text-sm text-white/75">Sistem akan memproses tarif progresif atau TER secara instan.</p>
                    </div>

                    <div class="gsap-card text-center space-y-3">
                        <div class="w-12 h-12 mx-auto rounded-full bg-white border-2 border-[#B88B4A] font-extrabold flex items-center justify-center text-lg shadow-lg" style="color: #000000 !important;">4</div>
                        <h4 class="font-bold text-base text-white">Lihat Rincian Hasil</h4>
                        <p class="text-sm text-white/75">Dapatkan total pajak terutang beserta rincian langkah perhitungannya.</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- 4. ARTIKEL & EDUKASI PERPAJAKAN -->
    <section class="py-20 lg:py-28 border-b border-[#DDD5C7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-extrabold uppercase tracking-widest text-black/60">Pusat Literasi</span>
                    <h2 class="gsap-reveal-words font-nusantara text-3xl sm:text-4xl font-bold text-black mt-2">
                        Artikel &amp; Edukasi Perpajakan
                    </h2>
                </div>
                <a href="<?= $baseUrl ?>/edukasi.php" class="text-sm font-extrabold text-black hover:underline inline-flex items-center gap-1 transition-colors">
                    <span>Lihat Semua Materi</span>
                    <svg class="w-4 h-4 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <article class="gsap-card bg-white rounded-2xl border border-[#DDD5C7] p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-extrabold text-black bg-[#EFEAE0] border border-[#B88B4A]/40 px-2.5 py-1 rounded-md">Dasar Pajak</span>
                        <h3 class="text-lg font-extrabold text-black mt-4 leading-snug">
                            Mengenal PPh Pasal 21 dan Siapa Saja Subjek Pajaknya
                        </h3>
                        <p class="text-sm text-black/65 mt-2.5 line-clamp-3">
                            Pahami komponen penghasilan karyawan, tunjangan, hingga hak dan kewajiban pemotongan pajak oleh pemberi kerja.
                        </p>
                    </div>
                    <a href="<?= $baseUrl ?>/edukasi-detail.php?slug=mengenal-pph-pasal-21-dan-subjek-pajaknya" class="mt-5 inline-block text-xs font-extrabold uppercase tracking-wider text-black hover:underline">Baca Selengkapnya &rarr;</a>
                </article>

                <article class="gsap-card bg-white rounded-2xl border border-[#DDD5C7] p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-extrabold text-black bg-[#EFEAE0] border border-[#B88B4A]/40 px-2.5 py-1 rounded-md">Panduan PTKP</span>
                        <h3 class="text-lg font-extrabold text-black mt-4 leading-snug">
                            Daftar Lengkap PTKP Terbaru (TK/0 hingga K/3)
                        </h3>
                        <p class="text-sm text-black/65 mt-2.5 line-clamp-3">
                            Status pernikahan dan jumlah tanggungan keluarga menentukan batas penghasilan tidak kena pajak Anda setiap tahun.
                        </p>
                    </div>
                    <a href="<?= $baseUrl ?>/edukasi-detail.php?slug=daftar-lengkap-ptkp-terbaru" class="mt-5 inline-block text-xs font-extrabold uppercase tracking-wider text-black hover:underline">Baca Selengkapnya &rarr;</a>
                </article>

                <article class="gsap-card bg-white rounded-2xl border border-[#DDD5C7] p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-extrabold text-black bg-[#EFEAE0] border border-[#B88B4A]/40 px-2.5 py-1 rounded-md">Regulasi Baru</span>
                        <h3 class="text-lg font-extrabold text-black mt-4 leading-snug">
                            Cara Kerja Tarif Efektif Rata-Rata (TER) PPh 21
                        </h3>
                        <p class="text-sm text-black/65 mt-2.5 line-clamp-3">
                            Mengapa potongan pajak bulan Januari–November berbeda dengan bulan Desember? Simak skema kategori A, B, dan C.
                        </p>
                    </div>
                    <a href="<?= $baseUrl ?>/edukasi-detail.php?slug=cara-kerja-tarif-efektif-rata-rata-ter-pph-21" class="mt-5 inline-block text-xs font-extrabold uppercase tracking-wider text-black hover:underline">Baca Selengkapnya &rarr;</a>
                </article>

                <article class="gsap-card bg-white rounded-2xl border border-[#DDD5C7] p-6 hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">
                    <div>
                        <span class="text-xs font-extrabold text-black bg-[#EFEAE0] border border-[#B88B4A]/40 px-2.5 py-1 rounded-md">PPh Pasal 4(2)</span>
                        <h3 class="text-lg font-extrabold text-black mt-4 leading-snug">
                            Aturan Pajak UMKM 0,5% dan Batas Omzet Bebas Pajak
                        </h3>
                        <p class="text-sm text-black/65 mt-2.5 line-clamp-3">
                            Pelaku UMKM orang pribadi dengan omzet hingga Rp500 juta setahun bebas PPh Final. Ketahui cara penghitungannya.
                        </p>
                    </div>
                    <a href="<?= $baseUrl ?>/edukasi-detail.php?slug=aturan-pajak-umkm-05-persen-dan-batas-omzet" class="mt-5 inline-block text-xs font-extrabold uppercase tracking-wider text-black hover:underline">Baca Selengkapnya &rarr;</a>
                </article>
            </div>
        </div>
    </section>

    <!-- 5. PERTANYAAN YANG SERING DIAJUKAN (FAQ) -->
    <section class="py-20 lg:py-28">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span class="text-xs font-extrabold uppercase tracking-widest text-black/60">Bantuan Cepat</span>
                <h2 class="gsap-reveal-words font-nusantara text-3xl sm:text-4xl font-bold text-black mt-2">
                    Pertanyaan yang Sering Diajukan
                </h2>
            </div>

            <div class="space-y-4" x-data="{ activeFaq: 1 }">
                <div class="bg-white rounded-xl border border-[#DDD5C7] overflow-hidden">
                    <button @click="activeFaq = activeFaq === 1 ? null : 1" class="w-full px-6 py-4 text-left flex justify-between items-center font-bold text-black hover:bg-[#EFEAE0]/60 transition-colors cursor-pointer">
                        <span>Apakah kalkulator pajak di PajakKita gratis?</span>
                        <span class="text-black text-xl font-extrabold" x-text="activeFaq === 1 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeFaq === 1" class="px-6 pb-5 text-sm text-black/70 leading-relaxed border-t border-[#EFEAE0] pt-3">
                        Ya, seluruh fitur kalkulator simulasi pajak dan materi edukasi di PajakKita dapat digunakan secara gratis tanpa biaya berlangganan.
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-[#DDD5C7] overflow-hidden">
                    <button @click="activeFaq = activeFaq === 2 ? null : 2" class="w-full px-6 py-4 text-left flex justify-between items-center font-bold text-black hover:bg-[#EFEAE0]/60 transition-colors cursor-pointer">
                        <span>Apakah saya harus membuat akun terlebih dahulu?</span>
                        <span class="text-black text-xl font-extrabold" x-text="activeFaq === 2 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeFaq === 2" style="display: none;" class="px-6 pb-5 text-sm text-black/70 leading-relaxed border-t border-[#EFEAE0] pt-3">
                        Tidak wajib. Anda bisa langsung menggunakan kalkulator pajak sebagai tamu tanpa login. Pembuatan akun bersifat opsional jika Anda ingin menyimpan riwayat perhitungan di kemudian hari.
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-[#DDD5C7] overflow-hidden">
                    <button @click="activeFaq = activeFaq === 3 ? null : 3" class="w-full px-6 py-4 text-left flex justify-between items-center font-bold text-black hover:bg-[#EFEAE0]/60 transition-colors cursor-pointer">
                        <span>Bagaimana cara menghitung PPh 21 di PajakKita?</span>
                        <span class="text-black text-xl font-extrabold" x-text="activeFaq === 3 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeFaq === 3" style="display: none;" class="px-6 pb-5 text-sm text-black/70 leading-relaxed border-t border-[#EFEAE0] pt-3">
                        Buka menu Kalkulator Pajak, pilih jenis pemotongan (Bulanan, Final, Tidak Final, atau Tahunan 1721-A1/A2), masukkan penghasilan bruto serta PTKP Anda, lalu klik tombol Hitung.
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-[#DDD5C7] overflow-hidden">
                    <button @click="activeFaq = activeFaq === 4 ? null : 4" class="w-full px-6 py-4 text-left flex justify-between items-center font-bold text-black hover:bg-[#EFEAE0]/60 transition-colors cursor-pointer">
                        <span>Apakah hasil perhitungan merupakan bukti pembayaran pajak resmi?</span>
                        <span class="text-black text-xl font-extrabold" x-text="activeFaq === 4 ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeFaq === 4" style="display: none;" class="px-6 pb-5 text-sm text-black/70 leading-relaxed border-t border-[#EFEAE0] pt-3">
                        Bukan. Hasil dari PajakKita merupakan alat bantu simulasi dan estimasi perhitungan. Penyetoran dan pelaporan pajak resmi tetap dilakukan melalui sistem Direktorat Jenderal Pajak (DJP Online / Coretax).
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. CALL TO ACTION (CTA) BANNER -->
    <section class="py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto bg-[#1B2A4A] bg-kawung-dark rounded-3xl p-8 sm:p-14 text-center text-white relative overflow-hidden shadow-xl border-2 border-[#B88B4A]">
            <div class="relative z-10 max-w-2xl mx-auto space-y-6">
                <h2 class="gsap-reveal-words font-nusantara text-3xl sm:text-4xl font-bold tracking-tight text-white">
                    Siap Menghitung Estimasi Pajak Anda Sekarang?
                </h2>
                <p class="text-white/80 text-base sm:text-lg">
                    Gunakan kalkulator PPh 21 secara instan tanpa perlu registrasi, atau pelajari dasar-dasar perpajakan melalui panduan kami.
                </p>
                <div class="pt-2 flex flex-wrap justify-center gap-4">
                    <a href="<?= $baseUrl ?>/kalkulator/pph21.php" class="px-7 py-4 bg-white hover:bg-[#EFEAE0] font-extrabold text-sm rounded-xl shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300 flex items-center gap-2" style="color: #000000 !important;">
                        Buka Kalkulator PPh 21
                    </a>
                    <a href="<?= $baseUrl ?>/edukasi.php" class="px-8 py-4 bg-white/10 hover:bg-white/20 text-white border border-white/30 font-bold text-sm rounded-xl transition-all duration-300">
                        Baca Panduan Pajak
                    </a>
                </div>
            </div>
        </div>
    </section>

</div>

<!-- SCRIPT GSAP + SCROLLTRIGGER -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    gsap.registerPlugin(ScrollTrigger);

    document.querySelectorAll('.gsap-reveal-words').forEach(function(heading) {
        const words = heading.innerText.trim().split(/\s+/);
        heading.innerHTML = words.map(function(word) {
            return '<span class="inline-block overflow-hidden align-bottom mr-[0.25em] pb-1">' +
                   '<span class="word-inner inline-block translate-y-full opacity-0">' + word + '</span>' +
                   '</span>';
        }).join('');

        gsap.to(heading.querySelectorAll('.word-inner'), {
            y: 0,
            opacity: 1,
            duration: 0.75,
            ease: "power3.out",
            stagger: 0.05,
            scrollTrigger: {
                trigger: heading,
                start: "top 88%",
                once: true
            }
        });
    });

    gsap.utils.toArray('.gsap-card').forEach(function(card) {
        gsap.from(card, {
            y: 28,
            opacity: 0,
            duration: 0.65,
            ease: "power2.out",
            scrollTrigger: {
                trigger: card,
                start: "top 90%",
                once: true
            }
        });
    });
});
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>