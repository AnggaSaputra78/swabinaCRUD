<?php
// db.php - Koneksi database MySQL menggunakan mysqli
// --------------------------------------------------
// Ubah kredensial sesuai lingkungan lokal Anda (Laragon/XAMPP).
// Default Laragon: host=localhost, user=root, pass='', db=swabina_crud

$host = "localhost";
$user = "root";
$pass = "";
$db   = "swabina_crud";

$mysqli = new mysqli($host, $user, $pass, $db);

if ($mysqli->connect_errno) {
    die("Koneksi database gagal: " . $mysqli->connect_error);
}

// Set charset agar mendukung UTF-8
$mysqli->set_charset("utf8mb4");
?>
