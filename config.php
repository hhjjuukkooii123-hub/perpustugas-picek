<?php
// config.php
$host = 'localhost';
$user = 'root';      // default Laragon/XAMPP
$pass = '';          // kosong
$db   = 'picek_db';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>