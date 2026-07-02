<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika pengguna sudah login, langsung arahkan ke halaman utama sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../index.php");
    }
    exit;
}

// Panggil koneksi database
require_once '../config/database.php';

$error = '';

// Proses ketika tombol login ditekan
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        try {
            // Cari user berdasarkan email
            $stmt = $conn->prepare("SELECT * FROM users WHERE email = :email");
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verifikasi password (menggunakan password_hash pencocokan aman)
            if ($user && password_verify($password, $user['password'])) {
                // Simpan data esensial ke session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                // Alihkan halaman berdasarkan hak akses (Role)
                if ($user['role'] === 'admin') {
                    header("Location: ../admin/dashboard.php");
                } else {
                    header("Location: ../index.php");
                }
                exit;
            } else {
                $error = 'Email atau password salah!';
            }
        } catch (PDOException $e) {
            $error = 'Terjadi kesalahan sistem: ' . $e->getMessage();
        }
    } else {
        $error = 'Semua kolom wajib diisi!';
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CleanHouse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="text-center mb-2 text-info">✨ CleanHouse</h3>
                    <p class="text-center text-muted small mb-4">Masuk untuk memesan jasa pembersihan</p>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger py-2 small" role="alert">
                            <?= htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <label for="email" class="form-label small">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email" required placeholder="nama@mail.com">
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label small">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
                        </div>
                        <button type="submit" class="btn btn-info text-white w-100">Masuk Sekarang</button>
                    </form>
                    
                    <div class="text-center mt-4 small">
                        <span class="text-muted">Belum punya akun?</span> 
                        <a href="register.php" class="text-decoration-none text-info fw-bold">Daftar di sini</a>
                    </div>

                    <div class="text-center mt-3">
                        <a href="../index.php" class="text-decoration-none small text-muted">← Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>