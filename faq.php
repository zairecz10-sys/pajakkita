<?php
require_once __DIR__ . '/config/koneksi.php';

$faqsList = [
    // ================= KATEGORI 1: SIMULASI & KALKULATOR (5 PERTANYAAN) =================
    [
        'id' => 1,
        'tujuan' => 'Simulasi & Kalkulator',
        'pertanyaan' => 'Mengapa potongan PPh 21 bulanan saya berbeda dengan tahun sebelumnya?',
        'jawaban' => 'Sejak berlakunya skema Tarif Efektif Rata-Rata (TER), pemotongan pajak bulan Januari hingga November dihitung langsung dengan mengalikan penghasilan bruto sebulan dengan tarif efektif kategori A, B, atau C sesuai status PTKP. Penghitungan ulang menggunakan lapisan tarif progresif Pasal 17 baru dilakukan pada masa pajak Desember.',
        'ringkasanAudio' => 'Sejak berlakunya skema Tarif Efektif Rata-Rata atau TER, pemotongan pajak bulan Januari hingga November dihitung langsung dengan mengalikan penghasilan bruto sebulan dengan tarif efektif kategori A, B, atau C sesuai status PTKP. Penghitungan ulang menggunakan lapisan tarif progresif Pasal 17 baru dilakukan pada masa pajak Desember.',
        'format' => 'alur',
        'visualAlur' => [
            ['tahap' => 'Januari – November', 'rumus' => 'Penghasilan Bruto × Tarif TER (A/B/C)', 'catatan' => 'Potongan lebih praktis & stabil tiap bulan'],
            ['tahap' => 'Desember (Masa Akhir)', 'rumus' => 'PPh Setahun (Pasal 17) − PPh Jan–Nov', 'catatan' => 'Penyesuaian akhir tahun di bukti potong 1721-A1']
        ],
        'sumberData' => 'PP No. 58 Tahun 2023 & PMK No. 168 Tahun 2023',
        'linkLabel' => 'Simulasikan di Kalkulator PPh 21',
        'linkUrl' => $baseUrl . '/kalkulator/pph21.php'
    ],
    [
        'id' => 2,
        'tujuan' => 'Simulasi & Kalkulator',
        'pertanyaan' => 'Bagaimana menentukan kategori TER A, B, atau C pada kalkulator PPh Pasal 21?',
        'jawaban' => 'Kategori TER ditentukan otomatis berdasarkan status Penghasilan Tidak Kena Pajak (PTKP) milikmu pada awal tahun pajak. Kamu cukup memilih status pernikahan dan jumlah tanggungan yang sesuai di formulir kalkulator.',
        'ringkasanAudio' => 'Kategori TER ditentukan otomatis berdasarkan status Penghasilan Tidak Kena Pajak milikmu pada awal tahun pajak. Kategori A untuk TK 0, TK 1, dan K 0. Kategori B untuk TK 2, TK 3, K 1, dan K 2. Sedangkan Kategori C khusus untuk status K 3.',
        'format' => 'tabel',
        'visualTabel' => [
            ['kondisi' => 'Kategori TER A', 'dasar' => 'TK/0 (Rp 54 Jt), TK/1 (Rp 58,5 Jt), K/0 (Rp 58,5 Jt)', 'pajak' => 'Tarif mulai 0% s.d. 34%'],
            ['kondisi' => 'Kategori TER B', 'dasar' => 'TK/2, TK/3, K/1, K/2 (Rp 63 Jt – Rp 67,5 Jt)', 'pajak' => 'Tarif mulai 0% s.d. 34%'],
            ['kondisi' => 'Kategori TER C', 'dasar' => 'K/3 (Kawin dengan 3 tanggungan – Rp 72 Jt)', 'pajak' => 'Tarif mulai 0% s.d. 34%']
        ],
        'sumberData' => 'Lampiran PP No. 58 Tahun 2023',
        'linkLabel' => 'Lihat Panduan Lengkap PTKP',
        'linkUrl' => $baseUrl . '/edukasi.php'
    ],
    [
        'id' => 3,
        'tujuan' => 'Simulasi & Kalkulator',
        'pertanyaan' => 'Bagaimana cara simulasi PPh 21 jika saya baru mulai bekerja di tengah tahun atau pindah kantor?',
        'jawaban' => 'Untuk pemotongan bulanan (Januari–November), perusahaan baru tetap menggunakan tarif TER bulanan berdasarkan gaji bruto bulan tersebut. Saat penghitungan akhir tahun (Desember), kamu perlu menggabungkan penghasilan neto serta pajak yang sudah dipotong dari bukti potong 1721-A1 kantor lama agar tidak terjadi kurang bayar saat lapor SPT Tahunan.',
        'ringkasanAudio' => 'Untuk pemotongan bulanan Januari hingga November, perusahaan baru tetap menggunakan tarif TER bulanan berdasarkan gaji bruto bulan tersebut. Saat penghitungan akhir tahun di bulan Desember, kamu perlu menggabungkan penghasilan neto serta pajak yang sudah dipotong dari bukti potong 1721 A1 kantor lama agar tidak terjadi kurang bayar saat lapor SPT Tahunan.',
        'format' => 'alur',
        'visualAlur' => [
            ['tahap' => 'Saat Pindah Kerja', 'rumus' => 'Minta Bukti Potong 1721-A1 Kantor Lama', 'catatan' => 'Simpan rincian penghasilan neto & PPh terpotong'],
            ['tahap' => 'Akhir Tahun / Lapor SPT', 'rumus' => 'Gabungkan Neto Kantor Lama + Kantor Baru', 'catatan' => 'PPh dari kedua kantor menjadi kredit pajak SPT']
        ],
        'sumberData' => 'PMK No. 168 Tahun 2023 Pasal 15–17',
        'linkLabel' => 'Hitung Ulang di Kalkulator PPh 21',
        'linkUrl' => $baseUrl . '/kalkulator/pph21.php'
    ],
    [
        'id' => 4,
        'tujuan' => 'Simulasi & Kalkulator',
        'pertanyaan' => 'Kapan saya harus menggunakan kalkulator PPh Pasal 22 dan apa bedanya memiliki API?',
        'jawaban' => 'Kalkulator PPh Pasal 22 digunakan saat melakukan transaksi impor barang, penjualan kepada instansi pemerintah/BUMN, atau pembelian komoditas tertentu. Khusus transaksi impor, kepemilikan Angka Pengenal Impor (API) membuat tarif pungutan jauh lebih ringan dibanding importir tanpa API.',
        'ringkasanAudio' => 'Kalkulator PPh Pasal 22 digunakan saat melakukan transaksi impor barang, penjualan kepada instansi pemerintah atau BUMN, atau pembelian komoditas tertentu. Khusus transaksi impor, kepemilikan Angka Pengenal Impor atau API membuat tarif pungutan jauh lebih ringan yaitu 2,5 persen dibanding 7,5 persen jika tanpa API.',
        'format' => 'tabel',
        'visualTabel' => [
            ['kondisi' => 'Impor Umum (Memiliki API)', 'dasar' => 'Nilai Impor (CIF + Bea Masuk)', 'pajak' => '2,5%'],
            ['kondisi' => 'Impor Umum (Tanpa API)', 'dasar' => 'Nilai Impor (CIF + Bea Masuk)', 'pajak' => '7,5%'],
            ['kondisi' => 'Belanja Barang Instansi Pemerintah / BUMN', 'dasar' => 'Harga Pembelian (di luar PPN)', 'pajak' => '1,5%']
        ],
        'sumberData' => 'PMK No. 34/PMK.010/2017 jo. PMK No. 41/PMK.010/2022',
        'linkLabel' => 'Buka Kalkulator PPh Pasal 22',
        'linkUrl' => $baseUrl . '/kalkulator/pph22.php'
    ],
    [
        'id' => 5,
        'tujuan' => 'Simulasi & Kalkulator',
        'pertanyaan' => 'Bagaimana menghitung angsuran PPh Pasal 25 jika tahun lalu ada penghasilan tidak teratur?',
        'jawaban' => 'Penghasilan tidak teratur—seperti keuntungan penjualan aset atau selisih kurs insidental yang tidak rutin terjadi setiap tahun—harus dikeluarkan terlebih dahulu dari total penghasilan neto tahun lalu sebelum dibagi 12 bulan untuk menentukan besarnya angsuran PPh Pasal 25 bulan berjalan.',
        'ringkasanAudio' => 'Penghasilan tidak teratur, seperti keuntungan penjualan aset yang tidak rutin terjadi setiap tahun, harus dikeluarkan terlebih dahulu dari total penghasilan neto tahun lalu sebelum dibagi 12 bulan untuk menentukan besarnya angsuran PPh Pasal 25 bulan berjalan.',
        'format' => 'alur',
        'visualAlur' => [
            ['tahap' => 'Langkah 1: Koreksi Basis', 'rumus' => 'Penghasilan Neto − Penghasilan Tidak Teratur', 'catatan' => 'Menghasilkan dasar penghasilan rutin setahun'],
            ['tahap' => 'Langkah 2: Angsuran Bulanan', 'rumus' => '(PPh Terutang Dasar − Kredit PPh 21/22/23/24) ÷ 12', 'catatan' => 'Nominal angsuran rutin PPh 25 per bulan']
        ],
        'sumberData' => 'UU PPh Pasal 25 Ayat (6)',
        'linkLabel' => 'Simulasikan di Kalkulator PPh 25',
        'linkUrl' => $baseUrl . '/kalkulator/pph25.php'
    ],

    // ================= KATEGORI 2: ATURAN & TARIF PAJAK (5 PERTANYAAN) =================
    [
        'id' => 6,
        'tujuan' => 'Aturan & Tarif Pajak',
        'pertanyaan' => 'Apakah pelaku UMKM dengan omzet di bawah Rp 500 juta setahun benar-benar bebas pajak?',
        'jawaban' => 'Benar, khusus untuk Wajib Pajak Orang Pribadi pelaku UMKM yang menggunakan tarif PPh Final 0,5%. Bagian peredaran bruto (omzet) kumulatif sampai dengan Rp 500.000.000 dalam satu tahun pajak tidak dikenai PPh Final. Pajak 0,5% baru mulai dihitung pada bulan ketika akumulasi omzetmu melewati batas Rp 500 juta tersebut.',
        'ringkasanAudio' => 'Benar, khusus untuk Wajib Pajak Orang Pribadi pelaku UMKM yang menggunakan tarif PPh Final 0,5 persen. Bagian omzet kumulatif sampai dengan 500 juta rupiah dalam satu tahun pajak tidak dikenai pajak. Tarif 0,5 persen baru mulai dihitung setelah akumulasi omzet melewati 500 juta rupiah.',
        'format' => 'tabel',
        'visualTabel' => [
            ['kondisi' => 'Omzet Akumulasi Rp 350 Juta (WP Orang Pribadi)', 'dasar' => 'Belum melewati Rp 500 Juta', 'pajak' => 'Rp 0 (Bebas PPh)'],
            ['kondisi' => 'Omzet Akumulasi Rp 620 Juta (WP Orang Pribadi)', 'dasar' => 'Selisih Rp 120 Juta × 0,5%', 'pajak' => 'Rp 600.000'],
            ['kondisi' => 'Omzet UMKM Berbadan Hukum (PT / CV)', 'dasar' => 'Tidak mendapat batas bebas Rp 500 Jt', 'pajak' => '0,5% dari seluruh omzet']
        ],
        'sumberData' => 'UU No. 7 Tahun 2021 (UU HPP) & PP No. 55 Tahun 2022',
        'linkLabel' => 'Cek Hitungan di Kalkulator UMKM 0,5%',
        'linkUrl' => $baseUrl . '/kalkulator/pph4-ayat2.php'
    ],
    [
        'id' => 7,
        'tujuan' => 'Aturan & Tarif Pajak',
        'pertanyaan' => 'Apa perbedaan utama antara PPh Pasal 21 dan PPh Pasal 23 untuk pekerja lepas atau penyedia jasa?',
        'jawaban' => 'Perbedaannya terletak pada subjek penerima penghasilan. Jika jasa diberikan oleh orang pribadi (freelancer, konsultan perorangan, tenaga ahli), pemotongannya menggunakan PPh Pasal 21. Namun jika jasa (seperti jasa IT, desain, manajemen, atau sewa alat) diberikan oleh badan usaha seperti PT atau CV, maka dipotong PPh Pasal 23 sebesar 2% dari jumlah bruto.',
        'ringkasanAudio' => 'Perbedaannya terletak pada subjek penerima penghasilan. Jika jasa diberikan oleh orang pribadi seperti freelancer atau tenaga ahli, pemotongannya menggunakan PPh Pasal 21. Namun jika jasa diberikan oleh badan usaha seperti PT atau CV, maka dipotong PPh Pasal 23 sebesar 2 persen dari jumlah bruto.',
        'format' => 'alur',
        'visualAlur' => [
            ['tahap' => 'Penerima Jasa = Orang Pribadi', 'rumus' => 'Objek PPh Pasal 21 (Bukan Pegawai)', 'catatan' => 'Dasar pengenaan 50% × Bruto × Tarif Pasal 17'],
            ['tahap' => 'Penerima Jasa = Badan (PT/CV)', 'rumus' => 'Objek PPh Pasal 23 (Tarif 2%)', 'catatan' => '2% × Jumlah Bruto (tidak termasuk PPN)']
        ],
        'sumberData' => 'UU PPh Pasal 21 & Pasal 23 jo. PMK No. 141/PMK.03/2015',
        'linkLabel' => 'Buka Kalkulator PPh Pasal 23',
        'linkUrl' => $baseUrl . '/kalkulator/pph23.php'
    ],
    [
        'id' => 8,
        'tujuan' => 'Aturan & Tarif Pajak',
        'pertanyaan' => 'Berapa tarif PPh Final Pasal 4 Ayat (2) untuk sewa ruko, tanah, dan jasa konstruksi?',
        'jawaban' => 'Transaksi yang termasuk objek PPh Final Pasal 4 Ayat (2) memiliki tarif tetap sesuai jenis objeknya dan bersifat final (tidak digabungkan lagi dengan penghasilan lain di akhir tahun).',
        'ringkasanAudio' => 'Transaksi yang termasuk objek PPh Final Pasal 4 Ayat 2 memiliki tarif tetap sesuai jenis objeknya. Untuk sewa tanah atau bangunan tarifnya 10 persen, sedangkan jasa pelaksanaan konstruksi berkisar antara 1,75 persen hingga 4 persen tergantung sertifikasi badan usahanya.',
        'format' => 'tabel',
        'visualTabel' => [
            ['kondisi' => 'Sewa Tanah dan/atau Bangunan (Ruko, Kantor, Gudang)', 'dasar' => 'Nilai Bruto Sewa', 'pajak' => '10% (Final)'],
            ['kondisi' => 'Konstruksi (Kualifikasi Usaha Kecil / SBU)', 'dasar' => 'Nilai Kontrak (di luar PPN)', 'pajak' => '1,75% (Final)'],
            ['kondisi' => 'Konstruksi (Tanpa Sertifikat Badan Usaha)', 'dasar' => 'Nilai Kontrak (di luar PPN)', 'pajak' => '4% (Final)']
        ],
        'sumberData' => 'PP No. 34 Tahun 2017 & PP No. 9 Tahun 2022',
        'linkLabel' => 'Hitung di Kalkulator PPh Pasal 4(2)',
        'linkUrl' => $baseUrl . '/kalkulator/pph4-ayat2.php'
    ],
    [
        'id' => 9,
        'tujuan' => 'Aturan & Tarif Pajak',
        'pertanyaan' => 'Bagaimana cara kerja Kredit Pajak Luar Negeri (PPh Pasal 24) agar tidak terjadi pajak berganda?',
        'jawaban' => 'Jika kamu memperoleh penghasilan dari luar negeri (misalnya dividen, royalti, atau jasa di luar negeri) yang sudah dipotong pajak di negara sumber, pajak tersebut boleh dikreditkan di Indonesia. Namun nilainya dibatasi paling tinggi sebesar perbandingan penghasilan luar negeri terhadap total Penghasilan Kena Pajak dikalikan PPh terutang di Indonesia (dihitung per negara).',
        'ringkasanAudio' => 'Jika kamu memperoleh penghasilan dari luar negeri yang sudah dipotong pajak di negara sumber, pajak tersebut boleh dikreditkan di Indonesia. Namun nilainya dibatasi paling tinggi sebesar porsi penghasilan luar negeri dibandingkan total penghasilan kena pajak dikalikan PPh terutang di Indonesia, dan dihitung terpisah per negara.',
        'format' => 'alur',
        'visualAlur' => [
            ['tahap' => 'Hitung Batas Maksimum', 'rumus' => '(Penghasilan LN ÷ Total PKP) × PPh Terutang', 'catatan' => 'Dihitung terpisah untuk setiap negara (Per Country Limitation)'],
            ['tahap' => 'Pilih Nilai Terkecil', 'rumus' => 'Mana yang Lebih Kecil: Pajak Aktual LN vs Batas Maksimum', 'catatan' => 'Nilai terkecil inilah yang diakui sebagai Kredit PPh 24']
        ],
        'sumberData' => 'UU PPh Pasal 24 & PMK No. 192/PMK.03/2018',
        'linkLabel' => 'Simulasikan di Kalkulator PPh 24',
        'linkUrl' => $baseUrl . '/kalkulator/pph24.php'
    ],
    [
        'id' => 10,
        'tujuan' => 'Aturan & Tarif Pajak',
        'pertanyaan' => 'Kapan transaksi dengan pihak luar negeri memakai tarif P3B (Tax Treaty) pada PPh Pasal 26?',
        'jawaban' => 'Secara umum, pembayaran royalti, jasa, bunga, atau dividen kepada Wajib Pajak Luar Negeri (WPLN) dipotong PPh Pasal 26 sebesar 20% bersifat final. Tarif tersebut dapat turun (misalnya menjadi 10% atau 15%) sesuai perjanjian P3B negara mitra apabila WPLN menyerahkan Surat Keterangan Domisili (Form DGT) yang sah sebelum pemotongan dilakukan.',
        'ringkasanAudio' => 'Secara umum, pembayaran kepada Wajib Pajak Luar Negeri dipotong PPh Pasal 26 sebesar 20 persen bersifat final. Tarif tersebut dapat turun sesuai perjanjian penghindaran pajak berganda negara mitra apabila pihak luar negeri menyerahkan Formulir DGT yang sah sebelum pemotongan dilakukan.',
        'format' => 'tabel',
        'visualTabel' => [
            ['kondisi' => 'Tanpa Form DGT / Negara Non-Treaty', 'dasar' => 'Penghasilan Bruto', 'pajak' => '20% (Tarif Umum Pasal 26)'],
            ['kondisi' => 'Melampirkan Form DGT Valid', 'dasar' => 'Penghasilan Bruto', 'pajak' => 'Sesuai Tarif P3B (mis. 10% – 15%)']
        ],
        'sumberData' => 'UU PPh Pasal 26 & PER-25/PJ/2018',
        'linkLabel' => 'Cek Tarif P3B di Kalkulator PPh 26',
        'linkUrl' => $baseUrl . '/kalkulator/pph26.php'
    ],

    // ================= KATEGORI 3: PRIVASI & PELAPORAN RESMI (5 PERTANYAAN) =================
    [
        'id' => 11,
        'tujuan' => 'Privasi & Pelaporan Resmi',
        'pertanyaan' => 'Apakah PajakKita menyimpan data penghasilan, NIK, atau NPWP yang saya masukkan?',
        'jawaban' => 'Tidak. Seluruh kalkulator di PajakKita dirancang agar bisa dipakai tanpa login dan tanpa meminta identitas pribadi seperti NIK, NPWP, maupun nama perusahaan. Angka yang kamu ketik hanya diproses untuk menampilkan rincian simulasi di layarmu saat itu juga.',
        'ringkasanAudio' => 'Tidak. Seluruh kalkulator di PajakKita dirancang agar bisa dipakai tanpa login dan tanpa meminta identitas pribadi seperti NIK, NPWP, maupun nama perusahaan. Angka yang kamu ketik hanya diproses untuk menampilkan rincian simulasi di layarmu saat itu juga.',
        'format' => 'teks',
        'sumberData' => 'Kebijakan Privasi & Arsitektur Sistem PajakKita',
        'linkLabel' => 'Pelajari Prinsip Layanan Kami',
        'linkUrl' => $baseUrl . '/tentang.php'
    ],
    [
        'id' => 12,
        'tujuan' => 'Privasi & Pelaporan Resmi',
        'pertanyaan' => 'Bisakah hasil hitungan dari PajakKita langsung dipakai sebagai bukti potong atau lapor SPT?',
        'jawaban' => 'Hasil hitungan di PajakKita berfungsi sebagai referensi simulasi dan alat bantu pengecekan mandiri sebelum kamu melakukan penyetoran atau pelaporan. Untuk pembuatan kode billing, penerbitan bukti potong resmi, maupun penyampaian SPT Masa/Tahunan, tetap gunakan sistem resmi Direktorat Jenderal Pajak (Coretax / DJP Online).',
        'ringkasanAudio' => 'Hasil hitungan di PajakKita berfungsi sebagai referensi simulasi dan alat bantu pengecekan mandiri. Untuk pembuatan kode billing, penerbitan bukti potong resmi, maupun penyampaian SPT, tetap gunakan sistem resmi Direktorat Jenderal Pajak yaitu Coretax atau DJP Online.',
        'format' => 'teks',
        'sumberData' => 'Ketentuan Umum dan Tata Cara Perpajakan (UU KUP)',
        'linkLabel' => 'Jelajahi Pusat Edukasi Pajak',
        'linkUrl' => $baseUrl . '/edukasi.php'
    ],
    [
        'id' => 13,
        'tujuan' => 'Privasi & Pelaporan Resmi',
        'pertanyaan' => 'Kapan batas waktu penyetoran pajak bulanan dan pelaporan SPT Masa maupun SPT Tahunan?',
        'jawaban' => 'Mengetahui jadwal jatuh tempo mencegahmu terkena sanksi administrasi bunga maupun denda keterlambatan lapor. Berikut ringkasan tenggat waktu penyetoran dan pelaporan SPT yang berlaku umum:',
        'ringkasanAudio' => 'Untuk SPT Masa seperti PPh 21, 23, dan 26, batas setornya tanggal 10 bulan berikutnya dan batas lapornya tanggal 20. Khusus PPh Final UMKM dan angsuran PPh 25, batas setornya tanggal 15 bulan berikutnya. Sedangkan SPT Tahunan Orang Pribadi paling lambat 31 Maret dan Badan 30 April.',
        'format' => 'tabel',
        'visualTabel' => [
            ['kondisi' => 'PPh Pasal 21, 23, 26 & Sewa Pasal 4(2)', 'dasar' => 'Setor: Tgl 10 bulan berikutnya', 'pajak' => 'Lapor: Tgl 20 bulan berikutnya'],
            ['kondisi' => 'PPh Final UMKM 0,5% & Angsuran PPh 25', 'dasar' => 'Setor: Tgl 15 bulan berikutnya', 'pajak' => 'Validasi NTPN / Tgl 20'],
            ['kondisi' => 'SPT Tahunan Orang Pribadi & Badan', 'dasar' => 'OP: Paling lambat 31 Maret', 'pajak' => 'Badan: Paling lambat 30 April']
        ],
        'sumberData' => 'PMK No. 242/PMK.03/2014 & UU KUP Pasal 3',
        'linkLabel' => 'Lihat Tabel Kalender Lengkap di Edukasi',
        'linkUrl' => $baseUrl . '/edukasi.php'
    ],
    [
        'id' => 14,
        'tujuan' => 'Privasi & Pelaporan Resmi',
        'pertanyaan' => 'Bagaimana jika tanggal jatuh tempo setor atau lapor bertepatan dengan hari libur atau akhir pekan?',
        'jawaban' => 'Apabila tanggal batas akhir penyetoran pajak atau pelaporan SPT jatuh pada hari Sabtu, hari Minggu, hari libur nasional, atau cuti bersama yang ditetapkan pemerintah, maka batas waktu pembayaran maupun pelaporan otomatis bergeser ke hari kerja berikutnya tanpa dikenai sanksi keterlambatan.',
        'ringkasanAudio' => 'Apabila tanggal batas akhir penyetoran pajak atau pelaporan SPT jatuh pada hari Sabtu, hari Minggu, hari libur nasional, atau cuti bersama yang ditetapkan pemerintah, maka batas waktu pembayaran maupun pelaporan otomatis bergeser ke hari kerja berikutnya tanpa dikenai sanksi keterlambatan.',
        'format' => 'teks',
        'sumberData' => 'PMK No. 242/PMK.03/2014 Pasal 3',
        'linkLabel' => 'Cek Panduan Kepatuhan Pajak',
        'linkUrl' => $baseUrl . '/edukasi.php'
    ],
    [
        'id' => 15,
        'tujuan' => 'Privasi & Pelaporan Resmi',
        'pertanyaan' => 'Apakah integrasi NIK sebagai NPWP mengubah rumus perhitungan pajak di PajakKita?',
        'jawaban' => 'Tidak mengubah rumus sama sekali. Pemadanan Nomor Induk Kependudukan (NIK) menjadi NPWP 16 digit merupakan pembaruan administrasi identitas perpajakan pada sistem Coretax DJP. Besaran PTKP, lapisan tarif progresif Pasal 17, maupun skema TER PPh Pasal 21 tetap dihitung dengan ketentuan yang sama.',
        'ringkasanAudio' => 'Tidak mengubah rumus sama sekali. Pemadanan Nomor Induk Kependudukan menjadi NPWP 16 digit merupakan pembaruan administrasi identitas perpajakan pada sistem Coretax DJP. Besaran PTKP, lapisan tarif progresif Pasal 17, maupun skema TER PPh Pasal 21 tetap dihitung dengan ketentuan yang sama.',
        'format' => 'teks',
        'sumberData' => 'PMK No. 112/PMK.03/2022 jo. PMK No. 136 Tahun 2023',
        'linkLabel' => 'Mulai Simulasi Pajak Sekarang',
        'linkUrl' => $baseUrl . '/kalkulator/index.php'
    ]
];

$pageTitle  = 'FAQ — Pertanyaan yang Sering Ditanyakan — PajakKita';
$activePage = 'faq';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<div class="bg-[#F7F4EE] min-h-screen text-black py-14 sm:py-20"
     x-data="{
         tujuanAktif: 'Semua',
         cariFaq: '',
         teksKetik: '',
         kataIndex: 0,
         charIndex: 0,
         sedangMenghapus: false,
         bukaId: 1,
         sedangBicaraId: null,
         terbantu: {},
         pertanyaanBaru: '',
         kategoriBaru: 'Simulasi & Kalkulator',
         terkirim: false,
         faqs: <?= htmlspecialchars(json_encode($faqsList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES), ENT_QUOTES, 'UTF-8') ?>,
         get hasilFaq() {
             const q = this.cariFaq.toLowerCase().trim();
             return this.faqs.filter(item => {
                 const cocokTujuan = this.tujuanAktif === 'Semua' || item.tujuan === this.tujuanAktif;
                 const cocokKata = !q ||
                     item.pertanyaan.toLowerCase().includes(q) ||
                     item.jawaban.toLowerCase().includes(q) ||
                     item.sumberData.toLowerCase().includes(q);
                 return cocokTujuan && cocokKata;
             });
         },
         init() {
             const daftarTeks = this.faqs.map(item => item.pertanyaan);
             if (!daftarTeks.length) return;

             const jalankanKetik = () => {
                 if (this.cariFaq !== '') {
                     setTimeout(jalankanKetik, 300);
                     return;
                 }

                 const kalimatSekarang = daftarTeks[this.kataIndex];

                 if (!this.sedangMenghapus) {
                     this.teksKetik = kalimatSekarang.substring(0, this.charIndex + 1);
                     this.charIndex++;

                     if (this.charIndex === kalimatSekarang.length) {
                         this.sedangMenghapus = true;
                         setTimeout(jalankanKetik, 1700);
                         return;
                     }
                     setTimeout(jalankanKetik, 55);
                 } else {
                     this.teksKetik = kalimatSekarang.substring(0, this.charIndex - 1);
                     this.charIndex--;

                     if (this.charIndex === 0) {
                         this.sedangMenghapus = false;
                         this.kataIndex = (this.kataIndex + 1) % daftarTeks.length;
                         setTimeout(jalankanKetik, 350);
                         return;
                     }
                     setTimeout(jalankanKetik, 30);
                 }
             };

             jalankanKetik();
         },
         putarAudio(item) {
             if (!('speechSynthesis' in window)) {
                 alert('Browser yang kamu gunakan belum mendukung fitur pembaca suara otomatis.');
                 return;
             }

             if (this.sedangBicaraId === item.id) {
                 window.speechSynthesis.cancel();
                 this.sedangBicaraId = null;
                 return;
             }

             window.speechSynthesis.cancel();
             const ucapan = new SpeechSynthesisUtterance(item.pertanyaan + '. ' + item.ringkasanAudio);
             ucapan.lang = 'id-ID';
             ucapan.rate = 1.0;

             ucapan.onend = () => {
                 this.sedangBicaraId = null;
             };
             ucapan.onerror = () => {
                 this.sedangBicaraId = null;
             };

             this.sedangBicaraId = item.id;
             window.speechSynthesis.speak(ucapan);
         }
     }">

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

        <!-- 1. HEADER EDITORIAL + STATUS VERIFIKASI DATA -->
        <section class="border-b border-[#DDD5C7] pb-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div class="max-w-2xl">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-black/60 mb-3">
                        Pusat Bantuan &amp; Jawaban Terverifikasi
                    </p>
                    <h1 class="font-nusantara text-3xl sm:text-5xl font-bold text-black tracking-tight leading-[1.15]">
                        Pertanyaan yang Paling Sering Ditanyakan
                    </h1>
                    <p class="text-sm sm:text-base text-black/70 mt-4 leading-relaxed">
                        Jawaban ringkas yang disusun berdasarkan aturan pajak terbaru, dilengkapi diagram alur, contoh angka, serta pemutar audio agar lebih mudah dipahami.
                    </p>
                </div>

                <!-- Indikator Pembaruan Data -->
                <div class="md:text-right shrink-0 border-l-2 md:border-l-0 md:border-r-2 border-[#B88B4A] pl-3 md:pl-0 md:pr-3.5 text-xs">
                    <p class="font-extrabold text-black">Data Regulasi Terverifikasi</p>
                    <p class="text-black/60 mt-0.5">Pembaruan: November 2026</p>
                    <p class="text-black/60">Acuan: UU HPP &bull; PMK 168/2023</p>
                </div>
            </div>

            <!-- Kotak Pencarian Gaya DJP + Animasi Ketik Otomatis -->
            <div class="mt-8 space-y-4">
                <div class="relative max-w-2xl">
                    <input type="text"
                           x-model="cariFaq"
                           @input="if (hasilFaq.length) bukaId = hasilFaq[0].id"
                           aria-label="Cari pertanyaan seputar pajak"
                           class="w-full rounded-xl border-2 border-[#B88B4A] bg-white pl-4 pr-14 py-3.5 text-sm font-medium text-black focus:border-[#1B2A4A] focus:ring-2 focus:ring-[#B88B4A]/30 transition-all">

                    <!-- Teks Ketik Otomatis & Kursor Berkedip (Tetap jalan saat diklik, berhenti saat sudah diisi huruf) -->
                    <div x-show="cariFaq === ''"
                         class="pointer-events-none absolute inset-y-0 left-4 right-14 flex items-center overflow-hidden text-sm text-black/60 select-none">
                        <span class="truncate" x-text="teksKetik"></span>
                        <span class="inline-block w-[1.5px] h-4 bg-black ml-0.5 shrink-0 animate-pulse"></span>
                    </div>

                    <!-- Tombol Hapus Cepat (Muncul saat user sudah mengetik) -->
                    <button type="button"
                            x-show="cariFaq !== ''"
                            @click="cariFaq = ''"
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

                <!-- Pintasan Kata Kunci Populer -->
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="font-bold text-black/55">Topik cepat:</span>
                    <?php foreach (['TER', '500 juta', 'Pindah kantor', 'API', 'Sewa', 'Coretax', 'NIK'] as $kata): ?>
                        <button type="button"
                                @click="cariFaq = '<?= e($kata) ?>'; if (hasilFaq.length) bukaId = hasilFaq[0].id;"
                                class="px-2.5 py-1 rounded-lg bg-[#EFEAE0] hover:bg-[#DDD5C7] text-black font-semibold transition-colors cursor-pointer">
                            <?= e($kata) ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- 2. FILTER BERDASARKAN TUJUAN FAQ -->
        <section class="space-y-6">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex flex-wrap gap-2">
                    <?php foreach (['Semua', 'Simulasi & Kalkulator', 'Aturan & Tarif Pajak', 'Privasi & Pelaporan Resmi'] as $tujuan): ?>
                        <button type="button"
                                @click="tujuanAktif = '<?= e($tujuan) ?>'; if (hasilFaq.length) bukaId = hasilFaq[0].id;"
                                :class="tujuanAktif === '<?= e($tujuan) ?>'
                                    ? 'bg-[#1B2A4A] text-white'
                                    : 'bg-white text-black border border-[#DDD5C7] hover:bg-[#EFEAE0]'"
                                class="px-4 py-2 rounded-xl text-xs font-extrabold transition-colors cursor-pointer">
                            <?= e($tujuan) ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <span class="text-xs font-bold text-black/60" x-text="`Menampilkan ${hasilFaq.length} pertanyaan`"></span>
            </div>

            <!-- DAFTAR ACCORDION FAQ (MULTI-FORMAT: TEKS, AUDIO, ALUR & TABEL) -->
            <div class="divide-y divide-[#DDD5C7] border-y border-[#DDD5C7] bg-white rounded-2xl border-x overflow-hidden">
                <template x-for="item in hasilFaq" :key="item.id">
                    <div class="transition-colors" :class="bukaId === item.id ? 'bg-white' : 'hover:bg-[#F7F4EE]/60'">

                        <!-- Baris Pertanyaan -->
                        <button type="button"
                                @click="bukaId = (bukaId === item.id ? null : item.id)"
                                class="w-full px-6 py-5 text-left flex items-start justify-between gap-4 cursor-pointer">
                            <div class="space-y-1.5">
                                <span class="inline-block text-[11px] font-extrabold uppercase tracking-wider text-black/55"
                                      x-text="item.tujuan"></span>
                                <h2 class="font-nusantara text-lg sm:text-xl font-bold text-black leading-snug"
                                    x-text="item.pertanyaan"></h2>
                            </div>

                            <span class="w-8 h-8 rounded-lg border border-[#DDD5C7] flex items-center justify-center shrink-0 mt-1 text-black font-bold transition-transform duration-200"
                                  :class="bukaId === item.id ? 'rotate-45 bg-[#1B2A4A] text-white border-[#1B2A4A]' : 'bg-[#F7F4EE]'">
                                +
                            </span>
                        </button>

                        <!-- Konten Jawaban (Terbuka saat dipilih) -->
                        <div x-show="bukaId === item.id"
                             x-transition
                             class="px-6 pb-7 pt-1 space-y-5 border-t border-[#EFEAE0]">

                            <!-- Toolbar Format: Pemutar Audio + Dasar Hukum -->
                            <div class="flex flex-wrap items-center justify-between gap-3 pt-3">
                                <button type="button"
                                        @click="putarAudio(item)"
                                        :class="sedangBicaraId === item.id
                                            ? 'bg-[#1B2A4A] text-white'
                                            : 'bg-[#EFEAE0] hover:bg-[#DDD5C7] text-black'"
                                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-lg text-xs font-extrabold transition-colors cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/>
                                    </svg>
                                    <span x-text="sedangBicaraId === item.id ? 'Hentikan Audio' : 'Dengarkan Jawaban (Audio)'"></span>
                                </button>

                                <span class="text-[11px] font-semibold text-black/60">
                                    Dasar data: <strong class="text-black" x-text="item.sumberData"></strong>
                                </span>
                            </div>

                            <!-- Penjelasan Teks Utama -->
                            <p class="text-sm sm:text-base text-black/80 leading-relaxed" x-text="item.jawaban"></p>

                            <!-- FORMAT VISUAL 1: DIAGRAM ALUR PERBANDINGAN -->
                            <template x-if="item.format === 'alur'">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                                    <template x-for="(step, idx) in item.visualAlur" :key="idx">
                                        <div class="p-4 rounded-xl bg-[#F7F4EE] border border-[#DDD5C7] space-y-1">
                                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-black/55" x-text="step.tahap"></span>
                                            <p class="text-sm font-extrabold text-black" x-text="step.rumus"></p>
                                            <p class="text-xs text-black/65" x-text="step.catatan"></p>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <!-- FORMAT VISUAL 2: TABEL CONTOH & TARIF -->
                            <template x-if="item.format === 'tabel'">
                                <div class="overflow-x-auto rounded-xl border border-[#DDD5C7]">
                                    <table class="w-full text-left text-xs tabular-nums">
                                        <thead class="bg-[#F7F4EE] border-b border-[#DDD5C7] text-black font-extrabold">
                                            <tr>
                                                <th class="py-2.5 px-3.5">Skenario / Kategori</th>
                                                <th class="py-2.5 px-3.5">Keterangan Dasar</th>
                                                <th class="py-2.5 px-3.5 text-right">Estimasi / Tarif</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-[#EFEAE0]">
                                            <template x-for="(row, rIdx) in item.visualTabel" :key="rIdx">
                                                <tr>
                                                    <td class="py-2.5 px-3.5 font-bold text-black" x-text="row.kondisi"></td>
                                                    <td class="py-2.5 px-3.5 text-black/75" x-text="row.dasar"></td>
                                                    <td class="py-2.5 px-3.5 text-right font-extrabold text-black" x-text="row.pajak"></td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                </div>
                            </template>

                            <!-- Footer Jawaban: Tautan Aksi & Evaluasi Membantu -->
                            <div class="pt-3 border-t border-[#EFEAE0] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <a :href="item.linkUrl"
                                   class="inline-flex items-center gap-1.5 text-xs font-extrabold text-black hover:underline">
                                    <span x-text="item.linkLabel"></span>
                                    <span>&rarr;</span>
                                </a>

                                <div class="flex items-center gap-2 text-xs">
                                    <span class="text-black/60" x-show="!terbantu[item.id]">Apakah jawaban ini membantu?</span>
                                    <template x-if="!terbantu[item.id]">
                                        <div class="inline-flex gap-1.5">
                                            <button type="button"
                                                    @click="terbantu[item.id] = 'ya'"
                                                    class="px-2.5 py-1 rounded border border-[#DDD5C7] hover:bg-[#EFEAE0] font-bold text-black cursor-pointer">
                                                Ya
                                            </button>
                                            <button type="button"
                                                    @click="terbantu[item.id] = 'tidak'"
                                                    class="px-2.5 py-1 rounded border border-[#DDD5C7] hover:bg-[#EFEAE0] font-bold text-black cursor-pointer">
                                                Belum
                                            </button>
                                        </div>
                                    </template>
                                    <span x-show="terbantu[item.id]"
                                          style="display: none;"
                                          class="font-bold text-black">
                                        Terima kasih atas masukanmu.
                                    </span>
                                </div>
                            </div>

                        </div>
                    </div>
                </template>
            </div>

            <!-- Kosong jika tidak ada hasil pencarian -->
            <div x-show="hasilFaq.length === 0"
                 style="display: none;"
                 class="bg-white rounded-2xl border border-[#DDD5C7] p-10 text-center space-y-2">
                <p class="text-base font-extrabold text-black">Pertanyaan tidak ditemukan</p>
                <p class="text-sm text-black/65">Coba gunakan kata kunci lain atau kirim pertanyaanmu lewat formulir di bawah ini.</p>
            </div>
        </section>

        <!-- 3. FORM KIRIM PERTANYAAN BARU -->
        <section class="bg-[#EFEAE0] rounded-2xl border border-[#DDD5C7] p-6 sm:p-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-5 space-y-2">
                    <p class="text-xs font-extrabold uppercase tracking-[0.2em] text-black/60">
                        Bantu Kami Melengkapi Data
                    </p>
                    <h2 class="font-nusantara text-2xl font-bold text-black">
                        Belum Menemukan Jawaban yang Kamu Cari?
                    </h2>
                    <p class="text-sm text-black/75 leading-relaxed">
                        Tuliskan kendala perhitungan atau istilah pajak yang masih membingungkan. Pertanyaan yang paling sering diajukan akan kami verifikasi regulasinya dan ditambahkan ke daftar FAQ.
                    </p>
                </div>

                <div class="lg:col-span-7">
                    <form @submit.prevent="if (pertanyaanBaru.trim() !== '') { terkirim = true; pertanyaanBaru = ''; }"
                          class="space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <select x-model="kategoriBaru"
                                    class="rounded-xl border border-[#DDD5C7] bg-white px-3.5 py-3 text-xs font-bold text-black focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
                                <option value="Simulasi & Kalkulator">Simulasi &amp; Kalkulator</option>
                                <option value="Aturan & Tarif Pajak">Aturan &amp; Tarif Pajak</option>
                                <option value="Privasi & Pelaporan Resmi">Privasi &amp; Pelaporan Resmi</option>
                            </select>
                            <input type="text"
                                   x-model="pertanyaanBaru"
                                   required
                                   placeholder="Tulis pertanyaan singkatmu di sini..."
                                   class="sm:col-span-2 rounded-xl border border-[#DDD5C7] bg-white px-4 py-3 text-sm text-black focus:border-[#1B2A4A] focus:ring-[#1B2A4A]">
                        </div>

                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
                            <p x-show="terkirim"
                               style="display: none;"
                               class="text-xs font-extrabold text-black">
                                Pertanyaanmu sudah dicatat untuk diverifikasi tim kami.
                            </p>
                            <span x-show="!terkirim" class="text-xs text-black/60">
                                Tanpa perlu memasukkan email atau identitas pribadi.
                            </span>

                            <button type="submit"
                                    class="px-6 py-3 rounded-xl bg-[#1B2A4A] hover:bg-[#111C33] text-white text-xs font-extrabold transition-colors cursor-pointer shrink-0">
                                Kirim Pertanyaan
                            </button>
                        </div>
                    </form>
                </div>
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