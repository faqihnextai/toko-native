  
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kosongkan semua variabel session
$_SESSION = [];

// Hancurkan session yang tersimpan di server
session_destroy();

// Alihkan pengguna kembali ke halaman utama katalog/landing page
header("Location: ../index.php");
exit;