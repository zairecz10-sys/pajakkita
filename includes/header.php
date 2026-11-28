<?php
$pageTitle  = $pageTitle ?? 'PajakKita — Simulasi & Edukasi Pajak Indonesia';
$activePage = $activePage ?? 'beranda';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>

    <!-- Favicon Logo PajakKita -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect x='2' y='2' width='60' height='60' rx='14' fill='%231B2A4A' stroke='%23B88B4A' stroke-width='4'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' fill='%23FFFFFF' font-family='sans-serif' font-weight='900' font-size='34'%3EP%3C/text%3E%3C/svg%3E">

    <!-- Fonts Indonesia (Plus Jakarta Sans & Lora) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS (+ Plugin Forms agar sama dengan Vite Breeze) & Alpine.js -->
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- CSS Lenis & Tema Nusantara Modern -->
    <style>
        html.lenis, html.lenis body {
            height: auto;
            width: 100%;
        }
        .lenis.lenis-smooth {
            scroll-behavior: auto !important;
        }
        .lenis.lenis-smooth [data-lenis-prevent] {
            overscroll-behavior: contain;
        }
        .lenis.lenis-stopped {
            overflow: hidden;
        }
        .lenis.lenis-scrolling iframe {
            pointer-events: none;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F7F4EE;
            color: #000000;
        }

        .font-nusantara,
        main h1 {
            font-family: 'Lora', serif;
        }

        input[type="text"],
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }

        /* Motif Batik Kawung Halus (Latar Terang - Krem Lontar) */
        .bg-kawung-light,
        .bg-\[\#FAF9F6\] {
            background-color: #F7F4EE !important;
            background-image: url("data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 64 64' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23B88B4A' stroke-opacity='0.11' stroke-width='1'%3E%3Ccircle cx='32' cy='0' r='32'/%3E%3Ccircle cx='32' cy='64' r='32'/%3E%3Ccircle cx='0' cy='32' r='32'/%3E%3Ccircle cx='64' cy='32' r='32'/%3E%3Ccircle cx='32' cy='32' r='2' fill='%23B88B4A' fill-opacity='0.16'/%3E%3C/g%3E%3C/svg%3E") !important;
        }

        /* Motif Batik Kawung Halus (Latar Gelap - Navy Nusantara) */
        .bg-kawung-dark {
            background-color: #1B2A4A !important;
            background-image: url("data:image/svg+xml,%3Csvg width='64' height='64' viewBox='0 0 64 64' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' stroke='%23FFFFFF' stroke-opacity='0.06' stroke-width='1'%3E%3Ccircle cx='32' cy='0' r='32'/%3E%3Ccircle cx='32' cy='64' r='32'/%3E%3Ccircle cx='0' cy='32' r='32'/%3E%3Ccircle cx='64' cy='32' r='32'/%3E%3Ccircle cx='32' cy='32' r='2' fill='%23FFFFFF' fill-opacity='0.09'/%3E%3C/g%3E%3C/svg%3E") !important;
        }

        .border-aksen-emas {
            border-top: 3px solid #B88B4A !important;
        }

        /* Penyelarasan Otomatis Seluruh Halaman Kalkulator ke Tema Nusantara */
        main .bg-slate-900 {
            background-color: #1B2A4A !important;
            color: #FFFFFF !important;
        }
        main .hover\:bg-emerald-700:hover,
        main .hover\:bg-slate-800:hover {
            background-color: #111C33 !important;
            color: #FFFFFF !important;
        }
        main .bg-emerald-50,
        main .bg-emerald-50\/60,
        main .bg-emerald-50\/80,
        main .bg-emerald-100 {
            background-color: #EFEAE0 !important;
            color: #000000 !important;
        }
        main .border-emerald-200,
        main .border-emerald-200\/80,
        main .border-emerald-300,
        main .border-emerald-600 {
            border-color: #B88B4A !important;
        }
        main .bg-stone-100\/90 {
            background-color: #EFEAE0 !important;
            border-color: #D8CFC0 !important;
            border-top: 3px solid #B88B4A !important;
        }
        main .text-slate-900,
        main .text-slate-800,
        main .text-slate-700,
        main .text-emerald-900,
        main .text-emerald-800,
        main .text-emerald-700,
        main .text-rose-600,
        main .text-amber-600,
        main .text-amber-700 {
            color: #000000 !important;
        }
        main .text-slate-600,
        main .text-slate-500,
        main .text-slate-400 {
            color: rgba(0, 0, 0, 0.65) !important;
        }
        main .bg-slate-900 *,
        main button[type="submit"] *,
        main .text-white {
            color: #FFFFFF !important;
        }
        main input:focus,
        main select:focus,
        main button:focus {
            --tw-ring-color: #B88B4A !important;
            border-color: #B88B4A !important;
        }
    </style>
</head>
<body class="antialiased text-black bg-[#F7F4EE]">
<div class="min-h-screen bg-kawung-light flex flex-col justify-between">