  
<?php
// Memulai session untuk mengecek status login pengguna
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CleanHouse - Jasa Pembersihan Rumah</title>
    <!-- Menghubungkan ke Bootstrap 5 via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand { font-weight: bold; color: #0d6efd; }
    </style>
</head>
<body>

<!-- Navbar Utama -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand text-info" href="index.php">✨ CleanHouse</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-item nav-link" href="index.php">Layanan Jasa</a>
                </li>
                <li class="nav-item">
                    <a class="nav-item nav-link" href="tentang.php">Tentang Kami</a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Jika Sudah Login -->
                    <li class="nav-item">
                        <span class="nav-link text-light">Halo, <strong><?= htmlspecialchars($_SESSION['user_name']); ?></strong></span>
                    </li>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="btn btn-warning btn-sm my-1 me-2" href="admin/dashboard.php">Panel Admin</a></li>
                    <?php endif; ?>
                    <li class="nav-item">
                        <a class="btn btn-danger btn-sm my-1" href="auth/logout.php">Logout</a>
                    </li>
                <?php else: ?>
                    <!-- Jika Belum Login -->
                    <li class="nav-item">
                        <a class="btn btn-outline-info btn-sm my-1 me-2" href="auth/login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">