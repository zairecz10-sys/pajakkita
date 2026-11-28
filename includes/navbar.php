<div x-data="{ open: false, authModal: false, authTab: 'login', scrolled: false }"
     x-init="scrolled = window.scrollY > 25; window.addEventListener('scroll', () => { scrolled = window.scrollY > 25 }, { passive: true })">

    <style>
        html, body {
            max-width: 100%;
            overflow-x: clip;
        }

        .tm-nav-outer {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 40;
            width: 100%;
            box-sizing: border-box;
            padding: 14px 16px 0;
            transition: padding 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .tm-nav-outer.is-scrolled {
            padding: 0;
        }

        .tm-nav-spacer {
            height: 90px;
            width: 100%;
            background: transparent;
        }

        .tm-nav-box {
            max-width: 1260px;
            width: 100%;
            box-sizing: border-box;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #DDD5C7;
            border-radius: 16px;
            box-shadow: 0 10px 30px -8px rgba(27, 42, 74, 0.08), 0 2px 6px -1px rgba(27, 42, 74, 0.04);
            transition:
                max-width 0.38s cubic-bezier(0.16, 1, 0.3, 1),
                border-radius 0.35s cubic-bezier(0.16, 1, 0.3, 1),
                box-shadow 0.35s ease,
                border-color 0.35s ease,
                background-color 0.35s ease;
        }

        .tm-nav-outer.is-scrolled .tm-nav-box {
            max-width: 100%;
            background: rgba(255, 255, 255, 0.97);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-color: transparent;
            border-bottom-color: #DDD5C7;
            border-radius: 0px;
            box-shadow: 0 4px 20px -4px rgba(27, 42, 74, 0.08);
        }

        .tm-nav-inner {
            height: 76px;
            transition: height 0.35s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .tm-nav-outer.is-scrolled .tm-nav-inner {
            height: 68px;
        }
    </style>

    <div class="tm-nav-spacer"></div>

    <header class="tm-nav-outer" :class="{ 'is-scrolled': scrolled }">
        <nav class="tm-nav-box">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="tm-nav-inner flex justify-between items-center">

                    <!-- Brand Logo -->
                    <div class="shrink-0 flex items-center">
                        <a href="<?= $baseUrl ?>/index.php" class="flex items-center gap-2.5 group">
                            <div class="w-9 h-9 rounded-xl bg-[#1B2A4A] border border-[#B88B4A] flex items-center justify-center text-white font-black text-lg shadow-sm group-hover:bg-[#111C33] transition-colors duration-300">
                                P
                            </div>
                            <span class="text-2xl font-extrabold tracking-tight text-black">
                                PajakKita<span class="inline-block w-1.5 h-1.5 rounded-full bg-[#B88B4A] ml-0.5 align-baseline"></span>
                            </span>
                        </a>
                    </div>

                    <!-- Desktop Links & Auth -->
                    <div class="hidden md:flex items-center space-x-8">
                        <div class="flex items-center space-x-7">
                            <a href="<?= $baseUrl ?>/index.php" class="text-sm <?= $activePage === 'beranda' ? 'font-extrabold text-black underline decoration-2 decoration-[#B88B4A] underline-offset-8' : 'font-semibold text-black/65 hover:text-black' ?> transition-colors">
                                Beranda
                            </a>
                            <a href="<?= $baseUrl ?>/kalkulator/index.php" class="text-sm <?= $activePage === 'kalkulator' ? 'font-extrabold text-black underline decoration-2 decoration-[#B88B4A] underline-offset-8' : 'font-semibold text-black/65 hover:text-black' ?> transition-colors">
                                Kalkulator Pajak
                            </a>
                            <a href="<?= $baseUrl ?>/edukasi.php" class="text-sm <?= $activePage === 'edukasi' ? 'font-extrabold text-black underline decoration-2 decoration-[#B88B4A] underline-offset-8' : 'font-semibold text-black/65 hover:text-black' ?> transition-colors">
                                Edukasi
                            </a>
                            <a href="<?= $baseUrl ?>/tentang.php" class="text-sm <?= $activePage === 'tentang' ? 'font-extrabold text-black underline decoration-2 decoration-[#B88B4A] underline-offset-8' : 'font-semibold text-black/65 hover:text-black' ?> transition-colors">
                                Tentang Kami
                            </a>
                            <a href="<?= $baseUrl ?>/faq.php" class="text-sm <?= $activePage === 'faq' ? 'font-extrabold text-black underline decoration-2 decoration-[#B88B4A] underline-offset-8' : 'font-semibold text-black/65 hover:text-black' ?> transition-colors">
                                FAQ
                            </a>
                        </div>

                        <div class="h-5 w-px bg-[#DDD5C7]"></div>

                        <button @click="authModal = true; authTab = 'login'" type="button" class="px-5 py-2.5 bg-[#1B2A4A] text-white text-sm font-bold rounded-lg hover:bg-[#111C33] shadow-sm hover:shadow transition-all duration-300 cursor-pointer">
                            Login
                        </button>
                    </div>

                    <!-- Mobile Menu Toggle -->
                    <div class="flex items-center md:hidden">
                        <button @click="open = ! open" class="p-2 rounded-lg text-black hover:bg-[#EFEAE0] focus:outline-none">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Dropdown Menu -->
            <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden bg-white border-t border-[#DDD5C7] px-4 pt-3 pb-5 space-y-2 rounded-b-2xl">
                <a href="<?= $baseUrl ?>/index.php" class="block py-2 text-base <?= $activePage === 'beranda' ? 'font-extrabold text-black' : 'font-medium text-black/70 hover:text-black' ?>">Beranda</a>
                <a href="<?= $baseUrl ?>/kalkulator/index.php" class="block py-2 text-base <?= $activePage === 'kalkulator' ? 'font-extrabold text-black' : 'font-medium text-black/70 hover:text-black' ?>">Kalkulator Pajak</a>
                <a href="<?= $baseUrl ?>/edukasi.php" class="block py-2 text-base <?= $activePage === 'edukasi' ? 'font-extrabold text-black' : 'font-medium text-black/70 hover:text-black' ?>">Edukasi</a>
                <a href="<?= $baseUrl ?>/tentang.php" class="block py-2 text-base <?= $activePage === 'tentang' ? 'font-extrabold text-black' : 'font-medium text-black/70 hover:text-black' ?>">Tentang Kami</a>
                <a href="<?= $baseUrl ?>/faq.php" class="block py-2 text-base <?= $activePage === 'faq' ? 'font-extrabold text-black' : 'font-medium text-black/70 hover:text-black' ?>">FAQ</a>

                <div class="pt-3 border-t border-[#DDD5C7]">
                    <button @click="authModal = true; authTab = 'login'; open = false" class="w-full py-2.5 bg-[#1B2A4A] text-white text-sm font-bold rounded-lg">
                        Login
                    </button>
                </div>
            </div>
        </nav>
    </header>

    <!-- Auth Modal -->
    <div x-show="authModal"
         style="display: none;"
         class="fixed inset-0 z-50 overflow-y-auto"
         aria-labelledby="modal-title" role="dialog" aria-modal="true">

        <div x-show="authModal"
             x-transition.opacity
             @click="authModal = false"
             class="fixed inset-0 bg-[#111C33]/65 backdrop-blur-xs transition-opacity"></div>

        <div class="flex min-h-full items-center justify-center p-4">
            <div x-show="authModal"
                 x-transition
                 class="relative w-full max-w-md rounded-2xl bg-white p-7 shadow-2xl border border-[#DDD5C7] border-aksen-emas">

                <button @click="authModal = false" class="absolute top-5 right-5 text-black/50 hover:text-black cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>

                <div class="mb-6">
                    <h3 class="font-nusantara text-xl font-bold text-black" x-text="authTab === 'login' ? 'Selamat Datang Kembali' : 'Buat Akun PajakKita'"></h3>
                    <p class="text-sm text-black/65 mt-1" x-text="authTab === 'login' ? 'Masuk untuk menyimpan riwayat perhitungan pajak Anda.' : 'Daftar gratis untuk mengelola simulasi pajak lebih rapi.'"></p>
                </div>

                <div class="grid grid-cols-2 gap-1 p-1 bg-[#EFEAE0] rounded-xl mb-6">
                    <button type="button"
                            @click="authTab = 'login'"
                            :class="authTab === 'login' ? 'bg-[#1B2A4A] text-white shadow-xs' : 'text-black/70 hover:text-black'"
                            class="py-2 text-sm font-bold rounded-lg transition-all cursor-pointer">
                        Masuk
                    </button>
                    <button type="button"
                            @click="authTab = 'register'"
                            :class="authTab === 'register' ? 'bg-[#1B2A4A] text-white shadow-xs' : 'text-black/70 hover:text-black'"
                            class="py-2 text-sm font-bold rounded-lg transition-all cursor-pointer">
                        Daftar Akun
                    </button>
                </div>

                <form x-show="authTab === 'login'" @submit.prevent="authModal = false" class="space-y-4">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-black mb-1">Email</label>
                        <input type="email" required class="w-full rounded-lg border border-[#DDD5C7] px-3.5 py-2.5 text-sm text-black focus:border-[#B88B4A] focus:ring-[#B88B4A]" placeholder="nama@email.com">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-black mb-1">Password</label>
                        <input type="password" required class="w-full rounded-lg border border-[#DDD5C7] px-3.5 py-2.5 text-sm text-black focus:border-[#B88B4A] focus:ring-[#B88B4A]" placeholder="••••••••">
                    </div>
                    <div class="flex items-center justify-between text-xs">
                        <label class="inline-flex items-center text-black/75">
                            <input type="checkbox" class="rounded border-[#DDD5C7] text-[#1B2A4A] focus:ring-[#B88B4A]">
                            <span class="ms-2">Ingat saya</span>
                        </label>
                        <a href="#" @click.prevent="authModal = false" class="font-bold text-black hover:underline">Lupa password?</a>
                    </div>
                    <button type="submit" class="w-full py-3 bg-[#1B2A4A] hover:bg-[#111C33] text-white font-bold text-sm rounded-lg transition-colors cursor-pointer">
                        Masuk ke Akun
                    </button>
                </form>

                <form x-show="authTab === 'register'" style="display: none;" @submit.prevent="authModal = false" class="space-y-4">
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-black mb-1">Nama Lengkap</label>
                        <input type="text" required class="w-full rounded-lg border border-[#DDD5C7] px-3.5 py-2.5 text-sm text-black focus:border-[#B88B4A] focus:ring-[#B88B4A]" placeholder="Budi Santoso">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-black mb-1">Email</label>
                        <input type="email" required class="w-full rounded-lg border border-[#DDD5C7] px-3.5 py-2.5 text-sm text-black focus:border-[#B88B4A] focus:ring-[#B88B4A]" placeholder="nama@email.com">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-black mb-1">Password</label>
                        <input type="password" required class="w-full rounded-lg border border-[#DDD5C7] px-3.5 py-2.5 text-sm text-black focus:border-[#B88B4A] focus:ring-[#B88B4A]" placeholder="Minimal 8 karakter">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold uppercase tracking-wider text-black mb-1">Konfirmasi Password</label>
                        <input type="password" required class="w-full rounded-lg border border-[#DDD5C7] px-3.5 py-2.5 text-sm text-black focus:border-[#B88B4A] focus:ring-[#B88B4A]" placeholder="Ulangi password">
                    </div>
                    <button type="submit" class="w-full py-3 bg-[#1B2A4A] hover:bg-[#111C33] text-white font-bold text-sm rounded-lg transition-colors cursor-pointer">
                        Daftar Sekarang
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>
<main class="flex-grow">