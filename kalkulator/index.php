<?php
require_once __DIR__ . '/../config/koneksi.php';
$pageTitle  = 'Kalkulator Pajak — PajakKita';
$activePage = 'kalkulator';
include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>

<div class="max-w-5xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
    <div class="mb-10 text-center">
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kalkulator Pajak</h1>
        <p class="mt-2 text-sm text-slate-500">Pilih jenis pajak yang ingin Anda hitung dari daftar di bawah ini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Card PPh 21 -->
        <a href="<?= $baseUrl ?>/kalkulator/pph21.php" class="group block p-6 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-md hover:border-blue-500 transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 flex items-center justify-center bg-blue-50 rounded-xl text-blue-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                </div>
                <span class="text-blue-600 group-hover:translate-x-1 transition-transform duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">PPh Pasal 21</h3>
            <p class="text-sm text-slate-500">Hitung pajak penghasilan pegawai tetap, tidak tetap, bukan pegawai, hingga pesangon dan TER.</p>
        </a>

        <!-- Card PPh 22 -->
        <a href="<?= $baseUrl ?>/kalkulator/pph22.php" class="group block p-6 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-md hover:border-teal-500 transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 flex items-center justify-center bg-teal-50 rounded-xl text-teal-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <span class="text-teal-600 group-hover:translate-x-1 transition-transform duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">PPh Pasal 22</h3>
            <p class="text-sm text-slate-500">Hitung pajak impor, bendahara pemerintah, industri tertentu, dan penjualan barang sangat mewah.</p>
        </a>

        <!-- Card PPh 23 -->
        <a href="<?= $baseUrl ?>/kalkulator/pph23.php" class="group block p-6 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-md hover:border-emerald-500 transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 flex items-center justify-center bg-emerald-50 rounded-xl text-emerald-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                </div>
                <span class="text-emerald-600 group-hover:translate-x-1 transition-transform duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">PPh Pasal 23</h3>
            <p class="text-sm text-slate-500">Hitung pemotongan pajak atas dividen, bunga, royalti, hadiah, sewa harta, dan imbalan jasa.</p>
        </a>

        <!-- Card PPh 24 -->
        <a href="<?= $baseUrl ?>/kalkulator/pph24.php" class="group block p-6 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-md hover:border-indigo-500 transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 flex items-center justify-center bg-indigo-50 rounded-xl text-indigo-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-indigo-600 group-hover:translate-x-1 transition-transform duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">PPh Pasal 24</h3>
            <p class="text-sm text-slate-500">Hitung batas maksimum Kredit Pajak Luar Negeri (KPLN) per negara.</p>
        </a>
        
        <!-- Card PPh 25 -->
        <a href="<?= $baseUrl ?>/kalkulator/pph25.php" class="group block p-6 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-md hover:border-amber-500 transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 flex items-center justify-center bg-amber-50 rounded-xl text-amber-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </div>
                <span class="text-amber-600 group-hover:translate-x-1 transition-transform duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">PPh Pasal 25</h3>
            <p class="text-sm text-slate-500">Hitung angsuran pajak penghasilan bulanan WP Badan, Orang Pribadi, dan OPPT 0,75%.</p>
        </a>

        <!-- Card PPh 26 -->
        <a href="<?= $baseUrl ?>/kalkulator/pph26.php" class="group block p-6 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-md hover:border-rose-500 transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 flex items-center justify-center bg-rose-50 rounded-xl text-rose-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <span class="text-rose-600 group-hover:translate-x-1 transition-transform duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">PPh Pasal 26</h3>
            <p class="text-sm text-slate-500">Hitung pemotongan pajak Wajib Pajak Luar Negeri (20%, perkiraan neto, dan tarif P3B).</p>
        </a>

        <!-- Card PPh Pasal 4 Ayat (2) -->
        <a href="<?= $baseUrl ?>/kalkulator/pph4-ayat2.php" class="group block p-6 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-md hover:border-purple-500 transition-all duration-200">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 flex items-center justify-center bg-purple-50 rounded-xl text-purple-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <span class="text-purple-600 group-hover:translate-x-1 transition-transform duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </span>
            </div>
            <h3 class="text-lg font-bold text-slate-900 mb-2">PPh Pasal 4 Ayat (2)</h3>
            <p class="text-sm text-slate-500">Hitung PPh Final UMKM 0,5% (PP 55/2022), sewa properti, jasa konstruksi, dan dividen.</p>
        </a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>