<?php

function getArtikelData(): array
{
    return [
        [
            'slug' => 'mengenal-pph-pasal-21-dan-subjek-pajaknya',
            'kategori' => 'Dasar Pajak',
            'jalur' => 'Karyawan & Freelancer',
            'waktu_baca' => '4 Menit Baca',
            'judul' => 'Mengenal PPh Pasal 21 dan Siapa Saja Subjek Pajaknya',
            'ringkasan' => 'Pahami komponen penghasilan karyawan, tunjangan, hingga hak dan kewajiban pemotongan pajak oleh pemberi kerja.',
            'dasar_hukum' => 'UU No. 7 Tahun 2021 (UU HPP) & PMK No. 168 Tahun 2023',
            'kalkulator_label' => 'Simulasi di Kalkulator PPh 21',
            'kalkulator_url' => '/kalkulator/pph21.php',
            'bagian' => [
                [
                    'subjudul' => 'Apa Itu PPh Pasal 21?',
                    'paragraf' => 'PPh Pasal 21 adalah pajak atas penghasilan berupa gaji, upah, honorarium, tunjangan, dan pembayaran lain dengan nama dan dalam bentuk apa pun sehubungan dengan pekerjaan atau jabatan, jasa, dan kegiatan yang dilakukan oleh Wajib Pajak Orang Pribadi dalam negeri.',
                    'poin' => []
                ],
                [
                    'subjudul' => 'Siapa Saja Penerima Penghasilan yang Dipotong?',
                    'paragraf' => 'Berdasarkan PMK 168/2023, subjek yang dipotong PPh Pasal 21 mencakup beberapa kelompok utama:',
                    'poin' => [
                        'Pegawai Tetap: Karyawan yang menerima atau memperoleh penghasilan dalam jumlah tertentu secara teratur.',
                        'Pegawai Tidak Tetap / Tenaga Kerja Lepas: Pekerja yang hanya menerima penghasilan apabila bekerja, berdasarkan jumlah hari bekerja atau unit pekerjaan.',
                        'Bukan Pegawai: Tenaga ahli (dokter, pengacara, akuntan, konsultan), pekerja seni, narasumber, hingga agen pemasaran.',
                        'Peserta Kegiatan & Mantan Pegawai: Penerima hadiah perlombaan, peserta rapat/seminar, atau penerima jasa produksi/bonus setelah berhenti bekerja.'
                    ]
                ],
                [
                    'subjudul' => 'Perbedaan Skema Gross dan Gross Up',
                    'paragraf' => 'Dalam praktik penggajian perusahaan, terdapat dua metode utama pemotongan PPh 21:',
                    'poin' => [
                        'Skema Gross: PPh 21 ditanggung langsung oleh karyawan sehingga mengurangi gaji bersih (take home pay) yang diterima setiap bulan.',
                        'Skema Gross Up: Perusahaan memberikan tunjangan pajak yang besarnya sama persis dengan PPh 21 terutang, sehingga gaji bersih karyawan diterima utuh.'
                    ]
                ]
            ]
        ],
        [
            'slug' => 'daftar-lengkap-ptkp-terbaru',
            'kategori' => 'Panduan PTKP',
            'jalur' => 'Karyawan & Freelancer',
            'waktu_baca' => '3 Menit Baca',
            'judul' => 'Daftar Lengkap PTKP Terbaru (TK/0 hingga K/3)',
            'ringkasan' => 'Status pernikahan dan jumlah tanggungan keluarga menentukan batas penghasilan tidak kena pajak Anda setiap tahun.',
            'dasar_hukum' => 'Pasal 7 UU PPh jo. PMK No. 101/PMK.010/2016',
            'kalkulator_label' => 'Cek Hitungan PTKP di PPh 21',
            'kalkulator_url' => '/kalkulator/pph21.php',
            'bagian' => [
                [
                    'subjudul' => 'Fungsi Penghasilan Tidak Kena Pajak (PTKP)',
                    'paragraf' => 'PTKP adalah batasan penghasilan neto setahun yang dibebaskan dari pengenaan Pajak Penghasilan bagi Wajib Pajak Orang Pribadi. Jika penghasilan neto setahun berada di bawah nilai PTKP, maka PPh terutang Anda adalah Rp 0.',
                    'poin' => []
                ],
                [
                    'subjudul' => 'Rincian Tarif PTKP Setahun',
                    'paragraf' => 'Status PTKP ditentukan berdasarkan keadaan pada awal tahun pajak (tanggal 1 Januari):',
                    'poin' => [
                        'TK/0 (Tidak Kawin, 0 Tanggungan): Rp 54.000.000',
                        'TK/1 (Tidak Kawin, 1 Tanggungan): Rp 58.500.000',
                        'TK/2 (Tidak Kawin, 2 Tanggungan): Rp 63.000.000',
                        'TK/3 (Tidak Kawin, 3 Tanggungan): Rp 67.500.000',
                        'K/0 (Kawin, 0 Tanggungan): Rp 58.500.000',
                        'K/1 (Kawin, 1 Tanggungan): Rp 63.000.000',
                        'K/2 (Kawin, 2 Tanggungan): Rp 67.500.000',
                        'K/3 (Kawin, 3 Tanggungan): Rp 72.000.000'
                    ]
                ],
                [
                    'subjudul' => 'Siapa yang Boleh Masuk Sebagai Tanggungan?',
                    'paragraf' => 'Tanggungan maksimal berjumlah 3 orang, meliputi anggota keluarga sedarah dan keluarga semenda dalam garis keturunan lurus (orang tua, mertua, anak kandung, atau anak angkat) yang menjadi tanggungan sepenuhnya dan tidak berpenghasilan sendiri.',
                    'poin' => []
                ]
            ]
        ],
        [
            'slug' => 'cara-kerja-tarif-efektif-rata-rata-ter-pph-21',
            'kategori' => 'Regulasi Baru',
            'jalur' => 'Karyawan & Freelancer',
            'waktu_baca' => '5 Menit Baca',
            'judul' => 'Cara Kerja Tarif Efektif Rata-Rata (TER) PPh 21',
            'ringkasan' => 'Mengapa potongan pajak bulan Januari–November berbeda dengan bulan Desember? Simak skema kategori A, B, dan C.',
            'dasar_hukum' => 'PP No. 58 Tahun 2023 & PMK No. 168 Tahun 2023',
            'kalkulator_label' => 'Hitung TER Bulanan Sekarang',
            'kalkulator_url' => '/kalkulator/pph21.php',
            'bagian' => [
                [
                    'subjudul' => 'Mengapa DJP Menerapkan Skema TER?',
                    'paragraf' => 'Sebelumnya, penghitungan PPh 21 bulanan memerlukan simulasi penyetahunan, pengurangan biaya jabatan, iuran pensiun, dan lapisan tarif progresif setiap bulan. Dengan TER, potongan Januari hingga November cukup dihitung dari Penghasilan Bruto Bulanan dikalikan persentase tabel TER.',
                    'poin' => []
                ],
                [
                    'subjudul' => 'Pembagian Tiga Kategori TER',
                    'paragraf' => 'Kategori TER dikelompokkan berdasarkan status PTKP pegawai pada awal tahun:',
                    'poin' => [
                        'Kategori TER A: Berlaku untuk status TK/0 (Rp 54 Jt), TK/1 (Rp 58,5 Jt), dan K/0 (Rp 58,5 Jt). Penghasilan bruto s.d. Rp 5.400.000/bulan bertarif 0%.',
                        'Kategori TER B: Berlaku untuk status TK/2 (Rp 63 Jt), TK/3 (Rp 67,5 Jt), K/1 (Rp 63 Jt), dan K/2 (Rp 67,5 Jt). Penghasilan bruto s.d. Rp 6.200.000/bulan bertarif 0%.',
                        'Kategori TER C: Berlaku khusus untuk status K/3 (Rp 72 Jt). Penghasilan bruto s.d. Rp 6.600.000/bulan bertarif 0%.'
                    ]
                ],
                [
                    'subjudul' => 'Penghitungan Ulang di Masa Pajak Terakhir (Desember)',
                    'paragraf' => 'Skema TER bukan pajak baru yang menambah beban tahunan. Pada bulan Desember (atau saat karyawan berhenti bekerja), pemberi kerja tetap menghitung total PPh 21 setahun menggunakan tarif progresif Pasal 17 (Formulir 1721-A1), lalu menguranginya dengan total pajak yang sudah dipotong selama Januari–November.',
                    'poin' => []
                ]
            ]
        ],
        [
            'slug' => 'aturan-pajak-umkm-05-persen-dan-batas-omzet',
            'kategori' => 'PPh Pasal 4(2)',
            'jalur' => 'UMKM & Usaha',
            'waktu_baca' => '4 Menit Baca',
            'judul' => 'Aturan Pajak UMKM 0,5% dan Batas Omzet Bebas Pajak',
            'ringkasan' => 'Pelaku UMKM orang pribadi dengan omzet hingga Rp500 juta setahun bebas PPh Final. Ketahui cara penghitungannya.',
            'dasar_hukum' => 'PP No. 55 Tahun 2022 jo. UU No. 7 Tahun 2021',
            'kalkulator_label' => 'Simulasi PPh UMKM 0,5%',
            'kalkulator_url' => '/kalkulator/pph4-ayat2.php',
            'bagian' => [
                [
                    'subjudul' => 'Fasilitas Omzet Bebas Pajak Rp 500 Juta',
                    'paragraf' => 'Wajib Pajak Orang Pribadi yang menjalankan usaha atau pekerjaan bebas dengan peredaran bruto (omzet) tidak melebihi Rp 4,8 miliar dalam satu tahun pajak berhak menggunakan tarif PPh Final 0,5%. Khusus Wajib Pajak Orang Pribadi, bagian omzet kumulatif sampai dengan Rp 500.000.000 pertama dalam setahun tidak dikenai pajak (0%).',
                    'poin' => []
                ],
                [
                    'subjudul' => 'Perbedaan Perlakuan WP Orang Pribadi vs WP Badan',
                    'paragraf' => 'Aturan batas bebas pajak Rp 500 juta tidak berlaku seragam untuk semua bentuk usaha:',
                    'poin' => [
                        'WP Orang Pribadi UMKM: Hanya membayar 0,5% atas selisih omzet bulanan setelah akumulasi omzet tahun berjalan menembus Rp 500.000.000.',
                        'WP Badan UMKM (CV, Firma, Koperasi, PT): Tidak mendapatkan fasilitas bebas pajak Rp 500 juta, sehingga tarif 0,5% langsung dihitung dari seluruh omzet bulanan sejak bulan pertama.'
                    ]
                ],
                [
                    'subjudul' => 'Jangka Waktu Penggunaan Tarif Final 0,5%',
                    'paragraf' => 'PPh Final 0,5% memiliki batas waktu pemanfaatan sejak tahun pajak terdaftar: paling lama 7 tahun untuk WP Orang Pribadi, 4 tahun untuk Koperasi/CV/Firma, dan 3 tahun untuk Perseroan Terbatas (PT).',
                    'poin' => []
                ]
            ]
        ],
        [
            'slug' => 'panduan-pemotongan-pph-23-jasa-sewa-royalti',
            'kategori' => 'PPh Pasal 23',
            'jalur' => 'UMKM & Usaha',
            'waktu_baca' => '4 Menit Baca',
            'judul' => 'Kapan Perusahaan Wajib Memotong PPh Pasal 23 Vendor?',
            'ringkasan' => 'Pahami perbedaan objek tarif 15% (dividen, royalti, hadiah) dan tarif 2% (sewa harta serta puluhan jenis jasa).',
            'dasar_hukum' => 'Pasal 23 UU PPh & PMK No. 141/PMK.03/2015',
            'kalkulator_label' => 'Hitung Potongan PPh 23',
            'kalkulator_url' => '/kalkulator/pph23.php',
            'bagian' => [
                [
                    'subjudul' => 'Prinsip Pemotongan oleh Pihak Pembayar',
                    'paragraf' => 'PPh Pasal 23 adalah pajak yang dipotong oleh pihak pemberi penghasilan (badan pemerintah, subjek pajak badan dalam negeri, penyelenggara kegiatan, atau BUT) saat membayarkan imbalan tertentu kepada Wajib Pajak dalam negeri.',
                    'poin' => []
                ],
                [
                    'subjudul' => 'Dua Kelompok Tarif Utama PPh 23',
                    'paragraf' => 'Pemotongan dilakukan dari jumlah bruto (tidak termasuk PPN):',
                    'poin' => [
                        'Tarif 15%: Dikenakan atas dividen (yang tidak dikecualikan), bunga, royalti, serta hadiah dan penghargaan selain yang telah dipotong PPh 21.',
                        'Tarif 2%: Dikenakan atas sewa dan penghasilan lain sehubungan penggunaan harta (selain sewa tanah/bangunan) serta imbalan jasa teknik, jasa manajemen, jasa konsultan, dan 62 jenis jasa lain dalam PMK 141/2015.'
                    ]
                ]
            ]
        ],
        [
            'slug' => 'memahami-pph-26-dan-manfaat-tax-treaty-p3b',
            'kategori' => 'Pajak Internasional',
            'jalur' => 'Investasi & Lintas Negara',
            'waktu_baca' => '5 Menit Baca',
            'judul' => 'Transaksi dengan Vendor Luar Negeri: Tarif 20% PPh 26 vs P3B',
            'ringkasan' => 'Cara menggunakan Surat Keterangan Domisili (Form DGT) agar transaksi jasa, royalti, atau dividen lintas negara tidak terkena tarif penuh 20%.',
            'dasar_hukum' => 'Pasal 26 UU PPh & PER-25/PJ/2018',
            'kalkulator_label' => 'Simulasi PPh 26 & P3B',
            'kalkulator_url' => '/kalkulator/pph26.php',
            'bagian' => [
                [
                    'subjudul' => 'Tarif Umum PPh Pasal 26 (20% Final)',
                    'paragraf' => 'Setiap pembayaran dividen, bunga, royalti, sewa, maupun imbalan jasa kepada Wajib Pajak Luar Negeri (selain Bentuk Usaha Tetap di Indonesia) pada dasarnya wajib dipotong PPh Pasal 26 sebesar 20% dari jumlah bruto dan bersifat final.',
                    'poin' => []
                ],
                [
                    'subjudul' => 'Keringanan Tarif Melalui P3B (Tax Treaty)',
                    'paragraf' => 'Jika penerima penghasilan berdomisili di negara mitra yang memiliki Perjanjian Penghindaran Pajak Berganda (P3B) dengan Indonesia—seperti Singapura, Jepang, Amerika Serikat, atau Belanda—tarif pemotongan dapat turun menjadi 0%, 5%, 10%, atau 15% dengan syarat:',
                    'poin' => [
                        'WPLN menyerahkan Surat Keterangan Domisili (Form DGT) yang telah disahkan oleh otoritas pajak negara mitra.',
                        'WPLN merupakan pemilik manfaat sebenarnya (beneficial owner) atas penghasilan tersebut dan tidak terjadi penyalahgunaan P3B.'
                    ]
                ]
            ]
        ],
    ];
}

function getArtikelBySlug(string $slug): ?array
{
    foreach (getArtikelData() as $artikel) {
        if ($artikel['slug'] === $slug) {
            return $artikel;
        }
    }
    return null;
}

function getKamusData(): array
{
    return [
        [
            'istilah' => 'Penghasilan Bruto',
            'kategori' => 'Umum',
            'arti' => 'Seluruh penghasilan kotor yang diterima sebelum dikurangi biaya jabatan, iuran pensiun, PTKP, atau pengurang fiskal lainnya.'
        ],
        [
            'istilah' => 'Penghasilan Neto',
            'kategori' => 'Umum',
            'arti' => 'Penghasilan bersih setelah penghasilan bruto dikurangi dengan biaya-biaya yang diperkenankan secara fiskal (seperti biaya jabatan dan iuran JHT/pensiun).'
        ],
        [
            'istilah' => 'PTKP (Penghasilan Tidak Kena Pajak)',
            'kategori' => 'PPh 21 & OP',
            'arti' => 'Batas penghasilan neto setahun Wajib Pajak Orang Pribadi yang tidak dikenai pajak, mulai dari Rp 54.000.000 (TK/0) hingga Rp 72.000.000 (K/3).'
        ],
        [
            'istilah' => 'PKP (Penghasilan Kena Pajak)',
            'kategori' => 'Umum',
            'arti' => 'Dasar penghitungan untuk menentukan besarnya pajak terutang setelah penghasilan neto dikurangi PTKP (dibulatkan ke bawah dalam ribuan rupiah penuh).'
        ],
        [
            'istilah' => 'TER (Tarif Efektif Rata-Rata)',
            'kategori' => 'PPh 21',
            'arti' => 'Persentase tarif bulanan berdasarkan PP 58/2023 yang dikalikan langsung dengan penghasilan bruto bulanan pegawai tetap untuk masa pajak Januari–November.'
        ],
        [
            'istilah' => 'DPP (Dasar Pengenaan Pajak)',
            'kategori' => 'Umum',
            'arti' => 'Nilai uang yang menjadi dasar untuk menghitung pajak terutang (bisa berupa jumlah bruto, nilai impor, atau perkiraan penghasilan neto).'
        ],
        [
            'istilah' => 'PPh Final',
            'kategori' => 'PPh 4(2) & 26',
            'arti' => 'Pajak penghasilan yang pengenaannya bersifat rampung/selesai saat dipotong atau disetor, sehingga tidak digabungkan lagi dengan penghasilan lain di SPT Tahunan.'
        ],
        [
            'istilah' => 'KPLN (Kredit Pajak Luar Negeri)',
            'kategori' => 'PPh 24',
            'arti' => 'Pajak yang dibayar atau terutang di luar negeri atas penghasilan yang diterima dari luar negeri yang boleh dikreditkan untuk mengurangi PPh terutang di Indonesia.'
        ],
        [
            'istilah' => 'OPPT (Orang Pribadi Pengusaha Tertentu)',
            'kategori' => 'PPh 25',
            'arti' => 'Wajib Pajak Orang Pribadi yang melakukan kegiatan usaha perdagangan atau jasa melalui gerai/outlet, yang membayar angsuran PPh 25 sebesar 0,75% dari omzet bulanan.'
        ],
        [
            'istilah' => 'P3B (Tax Treaty)',
            'kategori' => 'PPh 26',
            'arti' => 'Perjanjian internasional antara Indonesia dan negara mitra untuk mencegah pemajakan berganda serta mengatur pembagian hak pemajakan lintas negara.'
        ],
        [
            'istilah' => 'Form DGT (SKD WPLN)',
            'kategori' => 'PPh 26',
            'arti' => 'Surat Keterangan Domisili Wajib Pajak Luar Negeri sebagai syarat administratif agar pemotong di Indonesia dapat menerapkan tarif khusus P3B.'
        ],
        [
            'istilah' => 'e-Bupot Unifikasi',
            'kategori' => 'Administrasi DJP',
            'arti' => 'Aplikasi resmi DJP untuk membuat bukti pemotongan/pemungutan dan melaporkan SPT Masa PPh Pasal 4(2), 15, 22, 23, dan 26 dalam satu dokumen.'
        ],
    ];
}

function getTarifPasal17Data(): array
{
    return [
        ['lapisan' => 'Lapisan I', 'rentang' => 'Sampai dengan Rp 60.000.000', 'tarif' => '5%'],
        ['lapisan' => 'Lapisan II', 'rentang' => 'Di atas Rp 60.000.000 s.d. Rp 250.000.000', 'tarif' => '15%'],
        ['lapisan' => 'Lapisan III', 'rentang' => 'Di atas Rp 250.000.000 s.d. Rp 500.000.000', 'tarif' => '25%'],
        ['lapisan' => 'Lapisan IV', 'rentang' => 'Di atas Rp 500.000.000 s.d. Rp 5.000.000.000', 'tarif' => '30%'],
        ['lapisan' => 'Lapisan V', 'rentang' => 'Di atas Rp 5.000.000.000', 'tarif' => '35%'],
    ];
}

function getJatuhTempoData(): array
{
    return [
        ['jenis' => 'PPh Pasal 21 & 26 (Masa)', 'batas_setor' => 'Tanggal 10 bulan berikutnya', 'batas_lapor' => 'Tanggal 20 bulan berikutnya'],
        ['jenis' => 'PPh Pasal 22 & 23 (Masa)', 'batas_setor' => 'Tanggal 10 bulan berikutnya', 'batas_lapor' => 'Tanggal 20 bulan berikutnya'],
        ['jenis' => 'PPh Pasal 4 Ayat (2) — Pemotongan', 'batas_setor' => 'Tanggal 10 bulan berikutnya', 'batas_lapor' => 'Tanggal 20 bulan berikutnya'],
        ['jenis' => 'PPh Pasal 4 Ayat (2) — Setor Sendiri / UMKM', 'batas_setor' => 'Tanggal 15 bulan berikutnya', 'batas_lapor' => 'Tanggal 20 bulan berikutnya'],
        ['jenis' => 'PPh Pasal 25 (Angsuran Bulanan)', 'batas_setor' => 'Tanggal 15 bulan berikutnya', 'batas_lapor' => 'Tanggal 20 bulan berikutnya'],
        ['jenis' => 'SPT Tahunan WP Orang Pribadi', 'batas_setor' => 'Sebelum SPT dilaporkan', 'batas_lapor' => '31 Maret tahun berikutnya'],
        ['jenis' => 'SPT Tahunan WP Badan', 'batas_setor' => 'Sebelum SPT dilaporkan', 'batas_lapor' => '30 April tahun berikutnya'],
    ];
}