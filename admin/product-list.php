<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require_once '../config/database.php';

// Logika Proses Hapus Data (Delete)
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $idHapus = (int)$_GET['id'];
    $stmtHapus = $conn->prepare("DELETE FROM products WHERE id = :id");
    $stmtHapus->execute(['id' => $idHapus]);
    
    header("Location: product-list.php?msg=success_delete");
    exit;
}

// Ambil semua data layanan jasa dari database (Read)
$stmt = $conn->query("SELECT * FROM products ORDER BY id DESC");
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);

include '../includes/header.php';
?>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="list-group shadow-sm">
            <a href="dashboard.php" class="list-group-item list-group-item-action">Dashboard Admin</a>
            <a href="product-list.php" class="list-group-item list-group-item-action active bg-info border-info">Kelola Layanan Jasa</a>
        </div>
    </div>

    <div class="col-md-9">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Daftar Jasa Pembersihan</h2>
            <a href="product-add.php" class="btn btn-info text-white btn-sm">+ Tambah Jasa Baru</a>
        </div>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'success_delete'): ?>
            <div class="alert alert-success py-2 small">Data layanan berhasil dihapus!</div>
        <?php endif; ?>

        <div class="table-responsive bg-white p-3 rounded shadow-sm">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Layanan</th>
                        <th>Harga</th>
                        <th>Kapasitas/Stok Harian</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($services)): ?>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Belum ada layanan jasa yang didaftarkan.</td>
                        </tr>
                    <?php else: $no = 1; foreach ($services as $srv): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <strong><?= htmlspecialchars($srv['name']); ?></strong>
                                <small class="d-block text-muted text-truncate" style="max-width: 300px;"><?= htmlspecialchars($srv['description']); ?></small>
                            </td>
                            <td>Rp <?= number_format($srv['price'], 0, ',', '.'); ?></td>
                            <td><?= $srv['stock']; ?> Sesi</td>
                            <td class="text-center">
                                <a href="product-edit.php?id=<?= $srv['id']; ?>" class="btn btn-warning btn-sm me-1">Edit</a>
                                <a href="product-list.php?action=delete&id=<?= $srv['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus layanan ini?')">Hapus</a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>