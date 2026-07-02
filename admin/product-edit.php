<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';

// Ambil ID data yang mau diedit dari URL
if (!isset($_GET['id'])) {
    header("Location: product-list.php");
    exit;
}

$id = (int)$_GET['id'];
$error = '';

// Ambil data lama layanan tersebut
$stmtGet = $conn->prepare("SELECT * FROM products WHERE id = :id");
$stmtGet->execute(['id' => $id]);
$product = $stmtGet->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header("Location: product-list.php");
    exit;
}

// Proses update saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $price = (int)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $description = trim($_POST['description']);

    if (!empty($name) && $price > 0 && $stock >= 0) {
        try {
            $stmtUpdate = $conn->prepare("UPDATE products SET name = :name, price = :price, stock = :stock, description = :description WHERE id = :id");
            $stmtUpdate->execute([
                'name' => $name,
                'price' => $price,
                'stock' => $stock,
                'description' => $description,
                'id' => $id
            ]);
            
            header("Location: product-list.php");
            exit;
        } catch (PDOException $e) {
            $error = "Gagal memperbarui data: " . $e->getMessage();
        }
    } else {
        $error = "Isian data tidak valid.";
    }
}

include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h4 class="mb-4">Ubah Data Layanan Jasa</h4>
                
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger py-2 small"><?= $error; ?></div>
                <?php endif; ?>

                <form action="product-edit.php?id=<?= $id; ?>" method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Layanan Jasa</label>
                        <input type="text" class="form-control" name="name" value="<?= htmlspecialchars($product['name']); ?>" required>
                    </div>
                    <div class="row mb-3">
                        <div class="col">
                            <label class="form-label small fw-bold">Harga (Rp)</label>
                            <input type="number" class="form-control" name="price" value="<?= $product['price']; ?>" required>
                        </div>
                        <div class="col">
                            <label class="form-label small fw-bold">Kuota Harian/Stok Sesi</label>
                            <input type="number" class="form-control" name="stock" value="<?= $product['stock']; ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold">Deskripsi Tugas & Ketentuan</label>
                        <textarea class="form-control" name="description" rows="4"><?= htmlspecialchars($product['description']); ?></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <a href="product-list.php" class="btn btn-light text-muted btn-sm">Batal</a>
                        <button type="submit" class="btn btn-info text-white btn-sm px-4">Perbarui Layanan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>