<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Jika sudah login, langsung alihkan sesuai role
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: ../admin/dashboard.php");
    } else {
        header("Location: ../index.php");
    }
    exit;
}

require_once '../config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($name) && !empty($email) && !empty($password)) {
        try {
            // 1. Cek apakah email sudah terdaftar sebelumnya
            $stmtCheck = $conn->prepare("SELECT id FROM users WHERE email = :email");
            $stmtCheck->execute(['email' => $email]);
            
            if ($stmtCheck->fetch()) {
                $error = 'Email ini sudah terdaftar! Silakan gunakan email lain.';
            } else {
                // 2. Hash password sebelum disimpan ke database agar aman
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                // 3. Masukkan data ke database (Role otomatis diset sebagai 'customer')
                $stmtInsert = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, 'customer')");
                $stmtInsert->execute([
                    'name' => $name,
                    'email' => $email,
                    'password' => $hashedPassword
                ]);

                $success = 'Registrasi berhasil! Silakan masuk menggunakan akun Anda.';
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
    <title>Daftar Akun - CleanHouse</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container">
    <div class="row justify-content-center align-items-center vh-100">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="text-center mb-2 text-info">✨ CleanHouse</h3>
                    <p class="text-center text-muted small mb-4">Daftar akun baru untuk memesan jasa</p>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger py-2 small" role="alert">
                            <?= htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($success)): ?>
                        <div class="alert alert-success py-2 small" role="alert">
                            <?= htmlspecialchars($success); ?>
                        </div>
                    <?php endif; ?>

                    <form action="register.php" method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label small">Nama Lengkap</label>
                            <input type="text" class="form-control" id="name" name="name" required placeholder="Nama Anda">
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label small">Alamat Email</label>
                            <input type="email" class="form-control" id="email" name="email" required placeholder="nama@mail.com">
                        </div>
                        <div class="mb-4">
                            <label for="password" class="form-label small">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="••••••••">
                        </div>
                        <button type="submit" class="btn btn-info text-white w-100">Daftar Sekarang</button>
                    </form>
                    
                    <div class="text-center mt-4 small">
                        <span class="text-muted">Sudah punya akun?</span> 
                        <a href="login.php" class="text-decoration-none text-info fw-bold">Masuk di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>