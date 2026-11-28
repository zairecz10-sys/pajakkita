<?php
require_once __DIR__ . '/config/koneksi.php';

$pageTitle  = 'Tentang Kami — PajakKita';
$activePage = 'tentang';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="bg-[#F7F4EE] min-h-screen text-black py-14 sm:py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20">

        <!-- 1. PEMBUKA EDITORIAL (FOKUS PADA MASALAH & MANFAAT UNTUK "KAMU") -->
        <section class="border-b border-[#DDD5C7] pb-14">
            <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-black/60 mb-4">
                Tentang PajakKita
            </p>

            <h1 class="font-nusantara text-3xl sm:text-5xl font-bold text-black tracking-tight leading-[1.15] max-w-3xl">
                Urusan pajak seharusnya tidak membuatmu menebak-nebak angka.
            </h1>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-12 gap-8 items-start">
                <div class="md:col-span-7 space-y-4 text-base sm:text-lg text-black/80 leading-relaxed">
                    <p>
                        Pernah merasa bingung melihat potongan pajak di slip gaji bulanan yang berubah sejak aturan Tarif Efektif Rata-Rata (TER) berlaku? Atau ragu apakah omzet usahamu tahun ini sudah melewati batas bebas pajak UMKM Rp 500 juta?
                    </p>
                    <p>
                        Selama ini, pilihanmu sering kali hanya dua: membuka tabel aturan puluhan halaman yang memusingkan, atau memakai kalkulator online yang memintamu mendaftar dan memasukkan data pribadi.
                    </p>
                    <p class="font-semibold text-black">
                        PajakKita dibuat untuk memotong kerumitan itu. Kamu cukup masukkan angkanya, lihat rincian perhitungannya lapis demi lapis, dan pahami dasar hukumnya dalam hitungan detik.
                    </p>
                </div>

                <!-- Ringkasan Singkat di Sisi Kanan (Tanpa Kotak Berlebihan) -->
                <div class="md:col-span-5 md:border-l md:border-[#DDD5C7] md:pl-8 space-y-5 text-sm">
                    <div>
                        <p class="font-extrabold text-black">Untuk Siapa PajakKita Dibuat?</p>
                        <p class="text-black/70 mt-1 leading-relaxed">
                            Karyawan tetap, pekerja lepas (<em>freelancer</em>), hingga pelaku UMKM yang ingin mengecek estimasi PPh secara mandiri sebelum melapor.
                        </p>
                    </div>
                    <div class="pt-4 border-t border-[#DDD5C7]">
                        <p class="font-extrabold text-black">Prinsip Privasi</p>
                        <p class="text-black/70 mt-1 leading-relaxed">
                            Kamu tidak perlu membuat akun, tidak perlu mengisi NIK atau NPWP, dan angka simulasi yang kamu masukkan tidak disimpan sebagai profil pribadi.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- 2. APA YANG KAMU DAPATKAN (FOKUS MANFAAT & NILAI, BUKAN FITUR TEKNIS) -->
        <section class="space-y-8">
            <div class="max-w-2xl">
                <h2 class="font-nusantara text-2xl sm:text-3xl font-bold text-black">
                    Cara PajakKita Membantumu Mengambil Keputusan
                </h2>
                <p class="text-sm sm:text-base text-black/65 mt-2">
                    Tiga pegangan utama yang menjaga setiap simulasi tetap relevan dengan kebutuhanmu.
                </p>
            </div>

            <div class="divide-y divide-[#DDD5C7] border-y border-[#DDD5C7]">
                <!-- Poin 01 -->
                <div class="py-7 grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-8 items-baseline">
                    <div class="md:col-span-4 flex items-baseline gap-3">
                        <span class="font-nusantara text-sm font-bold text-black/50">01</span>
                        <h3 class="text-lg font-extrabold text-black">Tahu Asal-Usul Setiap Rupiah</h3>
                    </div>
                    <p class="md:col-span-8 text-sm sm:text-base text-black/75 leading-relaxed">
                        Kamu tidak hanya diberi angka akhir pajak terutang. Setiap hasil hitung membedah penghasilan bruto, pengurang jabatan/iuran, batas PTKP, hingga tarif lapisan yang dipakai—sehingga kamu paham persis mengapa angkanya sekian.
                    </p>
                </div>

                <!-- Poin 02 -->
                <div class="py-7 grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-8 items-baseline">
                    <div class="md:col-span-4 flex items-baseline gap-3">
                        <span class="font-nusantara text-sm font-bold text-black/50">02</span>
                        <h3 class="text-lg font-extrabold text-black">Mengikuti Regulasi yang Berlaku</h3>
                    </div>
                    <p class="md:col-span-8 text-sm sm:text-base text-black/75 leading-relaxed">
                        Aturan pajak terus diperbarui. Perhitungan di sini diselaraskan dengan UU HPP, skema TER bulanan (PP 58/2023 &amp; PMK 168/2023), serta ketentuan PPh Final UMKM 0,5% (PP 55/2022) agar hasil simulasimu tidak memakai rumus lama.
                    </p>
                </div>

                <!-- Poin 03 -->
                <div class="py-7 grid grid-cols-1 md:grid-cols-12 gap-4 md:gap-8 items-baseline">
                    <div class="md:col-span-4 flex items-baseline gap-3">
                        <span class="font-nusantara text-sm font-bold text-black/50">03</span>
                        <h3 class="text-lg font-extrabold text-black">Belajar Tanpa Istilah yang Mengintimidasi</h3>
                    </div>
                    <p class="md:col-span-8 text-sm sm:text-base text-black/75 leading-relaxed">
                        Singkatan seperti PKP, PTKP, DPP, atau P3B sering membuat wajib pajak pemula mundur sebelum mencoba. Lewat pusat edukasi dan kamus istilah terpadu, kamu bisa membaca penjelasan ringkas sambil langsung mengujinya di kalkulator.
                    </p>
                </div>
            </div>
        </section>

        <!-- 3. TIM DI BALIK LAYAR & IDENTITAS AKADEMIK -->
        <section class="space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-black/60 mb-2">
                        Orang-Orang di Balik Layar
                    </p>
                    <h2 class="font-nusantara text-2xl sm:text-3xl font-bold text-black">
                        Dikembangkan oleh Mahasiswa Akuntansi Perpajakan
                    </h2>
                </div>
                <div class="text-xs sm:text-sm text-black/70 sm:text-right">
                    <p class="font-extrabold text-black">D4 Akuntansi Perpajakan</p>
                    <p>Universitas Sebelas Maret &bull; 2026</p>
                </div>
            </div>

            <!-- Foto Bersama Tim (Bersih tanpa tumpukan teks/gradien yang menutupi wajah) -->
            <figure class="space-y-3">
                <div class="rounded-2xl overflow-hidden border border-[#DDD5C7] bg-[#EFEAE0]">
                    <img src="<?= $baseUrl ?>/assets/images/cnth.jpg"
                         alt="Tim Pengembang PajakKita"
                         class="w-full h-64 sm:h-96 object-cover object-center">
                </div>
                <figcaption class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs text-black/60">
                    <span>Tim pengembang PajakKita saat menyusun model simulasi PPh dan antarmuka literasi pajak.</span>
                    <span>Surakarta, Jawa Tengah</span>
                </figcaption>
            </figure>

            <!-- Daftar Anggota (Format Editorial Bersih) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 pt-2">
                <div class="border-t-2 border-black pt-3">
                    <h3 class="text-base font-extrabold text-black">Satuan Pelayanan Pemenuhan Gizi</h3>
                    <p class="text-xs font-semibold text-black/60 mt-0.5">Perancang Logika &amp; Regulasi Pajak</p>
                    <p class="text-xs text-black/75 mt-2 leading-relaxed">
                        Menyusun skema PPh 21 TER, lapisan Pasal 17 UU HPP, dan validasi tarif antar-pasal.
                    </p>
                </div>

                <div class="border-t-2 border-black pt-3">
                    <h3 class="text-base font-extrabold text-black">Koperasi Desa</h3>
                    <p class="text-xs font-semibold text-black/60 mt-0.5">Pengembang Sistem Web</p>
                    <p class="text-xs text-black/75 mt-2 leading-relaxed">
                        Membangun mesin perhitungan Laravel dan memastikan seluruh kalkulator berjalan cepat.
                    </p>
                </div>

                <div class="border-t-2 border-black pt-3">
                    <h3 class="text-base font-extrabold text-black">Kopdes Mangkrak</h3>
                    <p class="text-xs font-semibold text-black/60 mt-0.5">Desain Antarmuka &amp; Pengalaman Pengguna</p>
                    <p class="text-xs text-black/75 mt-2 leading-relaxed">
                        Merancang tampilan yang bersih, mudah dibaca, dan nyaman dipakai di ponsel maupun laptop.
                    </p>
                </div>

                <div class="border-t-2 border-black pt-3">
                    <h3 class="text-base font-extrabold text-black">Ya gitudeh</h3>
                    <p class="text-xs font-semibold text-black/60 mt-0.5">Penyusun Materi Edukasi &amp; Pengujian</p>
                    <p class="text-xs text-black/75 mt-2 leading-relaxed">
                        Menulis panduan bahasa awam, kamus istilah, serta menguji akurasi kasus UMKM dan karyawan.
                    </p>
                </div>
            </div>
        </section>

        <!-- 4. BATASAN LAYANAN & AJAKAN MULAI -->
        <section class="bg-[#EFEAE0] rounded-2xl border border-[#DDD5C7] p-6 sm:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                <div class="lg:col-span-7 space-y-3">
                    <h2 class="font-nusantara text-xl sm:text-2xl font-bold text-black">
                        Catatan Transparansi Sebelum Kamu Mulai
                    </h2>
                    <p class="text-sm text-black/75 leading-relaxed">
                        PajakKita adalah alat bantu simulasi dan edukasi mandiri. Hasil perhitungan yang muncul bukan merupakan bukti potong resmi maupun pengganti pelaporan pajak. Untuk penerbitan bukti potong, pembuatan kode billing, dan lapor SPT, tetap gunakan layanan resmi Direktorat Jenderal Pajak (<strong>Coretax / DJP Online</strong>).
                    </p>
                </div>

                <div class="lg:col-span-5 flex flex-col sm:flex-row lg:flex-col xl:flex-row gap-3 lg:justify-end">
                    <a href="<?= $baseUrl ?>/kalkulator/index.php"
                       class="px-6 py-3.5 rounded-xl bg-[#1B2A4A] hover:bg-[#111C33] text-white text-sm font-bold text-center transition-colors">
                        Mulai Hitung Pajakmu
                    </a>
                    <a href="<?= $baseUrl ?>/edukasi.php"
                       class="px-6 py-3.5 rounded-xl bg-white hover:bg-[#F7F4EE] text-black border border-[#DDD5C7] text-sm font-bold text-center transition-colors">
                        Baca Panduan Dasar
                    </a>
                </div>
            </div>
        </section>

    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>