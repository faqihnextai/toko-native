  <?php
$host = "localhost";
$username = "root";
$password = ""; // Kosongkan jika menggunakan XAMPP standar
$database = "toko_native";

try {
    $conn = new PDO("mysql:host=$host;dbname=$database", $username, $password);
    // Set mode error PDO ke Exception agar jika ada error langsung ketahuan
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi database gagal: " . $e->getMessage());
}
?>