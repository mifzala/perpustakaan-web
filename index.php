<?php
require_once 'config/koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Perpustakaan Sederhana</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <h1>Perpustakaan Sederhana</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="auth/login.php">Login</a>
            <a href="auth/register.php">Register</a>
        </nav>
    </header>
    <main>
        <section>
            <h2>Selamat Datang di Katalog Perpustakaan</h2>
            <p>Silakan login untuk mengelola data buku, kategori, dan peminjaman.</p>
        </section>
    </main>
    <footer>
        <p>&copy; 2026 Mifzal Adzam (2511102441218) - Pemrograman Web Dasar</p>
    </footer>
</body>
</html>
