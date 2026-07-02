<?php
require_once 'config/database.php';

$name = 'Admin Super';
$email = 'superadmin@mail.com';
$password = 'admin123'; // Password polos yang kamu inginkan
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Cek apakah email sudah terdaftar
    $stmtCheck = $conn->prepare("SELECT id FROM users WHERE email = :email");
    $stmtCheck->execute(['email' => $email]);
    
    if ($stmtCheck->fetch()) {
        echo "Email admin sudah terdaftar sebelumnya!";
    } else {
        // Masukkan data dengan role 'admin'
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, 'admin')");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password' => $hashedPassword
        ]);
        echo "User Admin berhasil dibuat!<br>";
        echo "Email: $email<br>";
        echo "Password: $password";
    }
} catch (PDOException $e) {
    echo "Gagal membuat admin: " . $e->getMessage();
}