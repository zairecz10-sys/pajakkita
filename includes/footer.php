</main>

<!-- FOOTER -->
<footer class="bg-[#111C33] text-white pt-16 pb-10 mt-12 border-t-4 border-[#B88B4A]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10 pb-12 border-b border-white/15">
            <div class="md:col-span-5 space-y-4">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-[#1B2A4A] border border-[#B88B4A] flex items-center justify-center text-white font-black text-base">P</div>
                    <span class="text-xl font-extrabold text-white tracking-tight">PajakKita<span class="inline-block w-1.5 h-1.5 rounded-full bg-[#B88B4A] ml-0.5"></span></span>
                </div>
                <p class="text-sm text-white/75 leading-relaxed max-w-sm">
                    Platform simulasi dan edukasi perpajakan Indonesia yang dirancang untuk membantu wajib pajak memahami kewajiban perpajakan secara mandiri.
                </p>
            </div>

            <div class="md:col-span-3 space-y-3">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-white">Navigasi</h4>
                <ul class="space-y-2 text-sm text-white/80">
                    <li><a href="<?= $baseUrl ?>/index.php" class="hover:text-white hover:underline transition-colors">Beranda</a></li>
                    <li><a href="<?= $baseUrl ?>/kalkulator/index.php" class="hover:text-white hover:underline transition-colors">Kalkulator Pajak</a></li>
                    <li><a href="<?= $baseUrl ?>/edukasi.php" class="hover:text-white hover:underline transition-colors">Edukasi &amp; Kamus</a></li>
                    <li><a href="<?= $baseUrl ?>/tentang.php" class="hover:text-white hover:underline transition-colors">Tentang Kami</a></li>
                    <li><a href="<?= $baseUrl ?>/faq.php" class="hover:text-white hover:underline transition-colors">FAQ</a></li>
                </ul>
            </div>

            <div class="md:col-span-4 space-y-3">
                <h4 class="text-xs font-extrabold uppercase tracking-wider text-white">Kalkulator Pajak</h4>
                <ul class="space-y-2 text-sm text-white/85">
                    <li><a href="<?= $baseUrl ?>/kalkulator/pph21.php" class="hover:underline">PPh Pasal 21 (Tersedia)</a></li>
                    <li><a href="<?= $baseUrl ?>/kalkulator/pph22.php" class="hover:underline">PPh Pasal 22 (Tersedia)</a></li>
                    <li><a href="<?= $baseUrl ?>/kalkulator/pph23.php" class="hover:underline">PPh Pasal 23 (Tersedia)</a></li>
                    <li><a href="<?= $baseUrl ?>/kalkulator/pph24.php" class="hover:underline">PPh Pasal 24 (Tersedia)</a></li>
                    <li><a href="<?= $baseUrl ?>/kalkulator/pph25.php" class="hover:underline">PPh Pasal 25 (Tersedia)</a></li>
                    <li><a href="<?= $baseUrl ?>/kalkulator/pph26.php" class="hover:underline">PPh Pasal 26 (Tersedia)</a></li>
                    <li><a href="<?= $baseUrl ?>/kalkulator/pph4-ayat2.php" class="hover:underline">PPh Pasal 4 Ayat (2) (Tersedia)</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-8 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-white/60">
            <p>&copy; <?= date('Y') ?> PajakKita Indonesia. Seluruh hak cipta dilindungi.</p>
            <p>Disclaimer: Hasil simulasi edukatif, bukan bukti potong resmi DJP.</p>
        </div>
    </div>
</footer>

</div>

<!-- GSAP & ScrollTrigger -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js"></script>

<!-- Lenis Smooth Scroll -->
<script src="https://cdn.jsdelivr.net/gh/studio-freight/lenis@1.0.29/bundled/lenis.min.js"></script>

<script>
    const lenis = new Lenis({
        duration: 1.2,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
        direction: 'vertical',
        gestureDirection: 'vertical',
        smooth: true,
        mouseMultiplier: 1,
        smoothTouch: false,
        touchMultiplier: 2,
        infinite: false,
    });

    lenis.on('scroll', ScrollTrigger.update);

    gsap.ticker.add((time) => {
        lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);
</script>
</body>
</html>