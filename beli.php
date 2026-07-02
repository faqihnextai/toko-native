<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Proteksi: Pengguna wajib login terlebih dahulu sebelum memproses transaksi pembelian
if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
    $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;

    if ($productId > 0 && $quantity > 0) {
        try {
            // Memulai transaksi database agar operasi berjalan secara atomik
            $conn->beginTransaction();

            // 1. Ambil harga dan kunci baris data produk untuk divalidasi stoknya
            $stmtCheck = $conn->prepare("SELECT price, stock FROM products WHERE id = :id FOR UPDATE");
            $stmtCheck->execute(['id' => $productId]);
            $product = $stmtCheck->fetch(PDO::FETCH_ASSOC);

            if (!$product) {
                throw new Exception("Layanan jasa tidak ditemukan.");
            }

            if ($product['stock'] < $quantity) {
                throw new Exception("Maaf, sisa kuota sesi untuk layanan ini tidak mencukupi.");
            }

            // Hitung kalkulasi keuangan
            $subtotal = $product['price'] * $quantity;
            $totalPrice = $subtotal;

            // 2. Insert ke tabel induk transaksi `orders` (Diset langsung 'paid'/lunas untuk penyederhanaan alur)
            $stmtOrder = $conn->prepare("INSERT INTO orders (user_id, total_price, status) VALUES (:user_id, :total_price, 'paid')");
            $stmtOrder->execute([
                'user_id' => $userId,
                'total_price' => $totalPrice
            ]);
            $orderId = $conn->lastInsertId();

            // 3. Insert rincian item ke tabel `order_details`
            $stmtDetail = $conn->prepare("INSERT INTO order_details (order_id, product_id, quantity, subtotal) VALUES (:order_id, :product_id, :quantity, :subtotal)");
            $stmtDetail->execute([
                'order_id' => $orderId,
                'product_id' => $productId,
                'quantity' => $quantity,
                'subtotal' => $subtotal
            ]);

            // 4. Pengurangan Stok Dinamis: Mengurangi kuota harian berdasarkan kuantitas transaksi yang dibeli
            $stmtReduceStock = $conn->prepare("UPDATE products SET stock = stock - :quantity WHERE id = :id");
            $stmtReduceStock->execute([
                'quantity' => $quantity,
                'id' => $productId
            ]);

            // Jika semua langkah sukses, terapkan perubahan permanen ke database
            $conn->commit();

            // Lempar pengguna langsung ke halaman struk pembayaran
            header("Location: struk.php?order_id=" . $orderId);
            exit;

        } catch (Exception $e) {
            // Batalkan semua perubahan jika di tengah jalan terjadi kegagalan data
            $conn->rollBack();
            die("Proses pemesanan gagal: " . $e->getMessage());
        }
    } else {
        header("Location: index.php");
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}