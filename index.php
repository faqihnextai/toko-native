<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'config/database.php';

try {
    // Mengambil layanan yang stok/kuota harian jasanya masih tersedia
    $stmt = $conn->query("SELECT * FROM products WHERE stock > 0 ORDER BY id DESC");
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Gagal memuat layanan: " . $e->getMessage());
}

include 'includes/header.php';
?>

<div class="row mb-5 text-center">
    <div class="col-lg-8 mx-auto">
        <h1 class="display-5 fw-bold text-info">Layanan Kebersihan Profesional</h1>
        <p class="lead text-muted">Solusi praktis untuk rumah yang bersih, sehat, dan nyaman. Pilih layanan jasa panggilan kami sesuai kebutuhan Anda.</p>
    </div>
</div>

<div class="row g-4">
    <?php if (empty($services)): ?>
        <div class="col-12 text-center py-5">
            <div class="alert alert-warning d-inline-block px-4">
                Saat ini semua kuota harian layanan jasa kami sudah penuh. Silakan cek kembali nanti.
            </div>
        </div>
    <?php else: foreach ($services as $srv): ?>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body d-flex flex-column p-4">
                    <h5 class="card-title fw-bold text-dark mb-2"><?= htmlspecialchars($srv['name']); ?></h5>
                    <p class="card-text text-muted small flex-grow-1">
                        <?= nl2br(htmlspecialchars($srv['description'] ?? '')); ?>
                    </p>
                    <div class="mt-3 pt-3 border-top">
                        <span class="d-block text-secondary small mb-1">Sisa Kuota Hari Ini: <strong><?= $srv['stock']; ?> Sesi</strong></span>
                        <h4 class="text-info fw-bold mb-0">Rp <?= number_format($srv['price'], 0, ',', '.'); ?></h4>
                    </div>
                    
                    <form action="beli.php" method="POST" class="mt-3">
                        <input type="hidden" name="product_id" value="<?= $srv['id']; ?>">
                        <div class="row g-2 align-items-center mb-3">
                            <div class="col-7">
                                <label class="small text-muted mb-1">Jumlah Sesi / Unit:</label>
                            </div>
                            <div class="col-5">
                                <input type="number" name="quantity" class="form-control form-control-sm text-center" value="1" min="1" max="<?= $srv['stock']; ?>" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-info text-white w-100 btn-sm fw-bold">Pesan Jasa Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; endif; ?>
</div>

<?php include 'includes/footer.php'; ?>