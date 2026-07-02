<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = (int)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = trim($_POST['description']);

    if (!empty($name) && $price > 0 && $stock >= 0) {
        try {
            $stmt = $conn->prepare("INSERT INTO products (name, price, stock, description) VALUES (:name, :price, :stock, :description)");
            $stmt->execute([
                'name' => $name,
                'price' => $price,
                'stock' => $stock,
                'description' => $description
            ]);
            
            header("Location: product-list.php");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal menyimpan data: " . $e->getMessage();
        }
    } else {
        $error = "Formulir tidak valid. Pastikan harga dan kuota terisi benar.";
    }
}

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="mb-4">Tambah Jasa Pembersihan Baru</h4>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= $error; ?></div>
                <?php endif; ?>

                <form action="product-add.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Layanan Jasa</label>
                        <input type="text" class="form-control" name="name" required placeholder="Contoh: Pembersihan Kasur Tungau">
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label small fw-bold">Harga (Rp)</label>
                            <input type="number" class="form-control" name="price" required placeholder="0">
                        </div>
                        <div class="col">
                            <label class="form-label small fw-bold">Kuota Harian/Stok Sesi</label>
                            <input type="number" class="form-control" name="stock" required placeholder="0">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Deskripsi Tugas & Ketentuan</label>
                        <textarea class="form-control" name="description" rows="4" placeholder="Jelaskan detail apa saja yang dibersihkan..."></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="product-list.php" class="btn btn-light text-muted btn-sm">Batal</a>
                        <button type="submit" class="btn btn-info text-white btn-sm px-4">Simpan Layanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>