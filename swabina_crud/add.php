<?php
// add.php - Proses tambah data karyawan
require_once 'db.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash_redirect('error', 'Metode tidak diizinkan.');
}

$nama    = trim($_POST['nama'] ?? '');
$jabatan = trim($_POST['jabatan'] ?? '');
$email   = trim($_POST['email'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');

// Validasi backend
$errors = [];
if ($nama === '' || strlen($nama) > 100)   $errors[] = 'Nama wajib diisi (maks 100 karakter).';
if ($jabatan === '' || strlen($jabatan) > 100) $errors[] = 'Jabatan wajib diisi (maks 100 karakter).';
if (!is_valid_email($email))               $errors[] = 'Format email tidak valid.';
if (!is_valid_phone($telepon))             $errors[] = 'Nomor telepon tidak valid.';

if ($errors) {
    flash_redirect('error', implode(' ', $errors'));
}

// Insert menggunakan prepared statement
$stmt = $mysqli->prepare("INSERT INTO karyawan (nama, jabatan, email, telepon) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    flash_redirect('error', 'Gagal menyiapkan pernyataan SQL.');
}
$stmt->bind_param('ssss', $nama, $jabatan, $email, $telepon);

if ($stmt->execute()) {
    flash_redirect('success', 'Data karyawan berhasil ditambahkan.');
} else {
    if ($mysqli->errno == 1062) {
        flash_redirect('error', 'Email sudah terdaftar, gunakan email lain.');
    } else {
        flash_redirect('error', 'Gagal menambahkan data: ' . $mysqli->error);
    }
}
?>
