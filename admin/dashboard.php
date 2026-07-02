  
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi Halaman: Hanya admin yang boleh masuk
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';

// Ambil jumlah total layanan jasa dan total pesanan untuk ringkasan
$totalLayanan = $conn->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalPesanan = $conn->query("SELECT COUNT(*) FROM orders")->fetchColumn();

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm">
            <a href="dashboard.php" class="list-group-item list-group-item-action active bg-info border-info">Dashboard Admin</a>
            <a href="product-list.php" class="list-group-item list-group-item-action">Kelola Layanan Jasa</a>
            <a href="../index.php" class="list-group-item list-group-item-action">Lihat Beranda Toko</a>
        </div>
    </div>

    <div class="col-md-9">
        <h2 class="mb-4">Panel Kontrol Admin</h2>
        <p class="text-muted">Selamat datang kembali di sistem manajemen operasional CleanHouse.</p>
        
        <div class="row g-3 mt-2">
            <div class="col-6 col-md-4">
                <div class="card bg-primary text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title text-white-50">Total Jenis Jasa</h6>
                        <h2 class="display-6 fw-bold"><?= $totalLayanan; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4">
                <div class="card bg-success text-white border-0 shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title text-white-50">Total Pesanan Masuk</h6>
                        <h2 class="display-6 fw-bold"><?= $totalPesanan; ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>