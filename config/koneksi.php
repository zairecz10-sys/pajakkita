<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Deteksi Base URL Proyek Secara Otomatis
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$docRoot  = str_replace(DIRECTORY_SEPARATOR, '/', realpath($_SERVER['DOCUMENT_ROOT']));
$appRoot  = str_replace(DIRECTORY_SEPARATOR, '/', realpath(__DIR__ . '/..'));
$subPath  = str_replace($docRoot, '', $appRoot);
$baseUrl  = rtrim($protocol . $host . $subPath, '/');

// Koneksi database dinonaktifkan sementara selama tahap pembuatan tampilan
$conn = null;

function rupiah($angka) {
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
}

function e($string) {
    return htmlspecialchars((string) $string, ENT_QUOTES, 'UTF-8');
}