<?php
// edit.php - Proses update data karyawan
require_once 'db.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash_redirect('error', 'Metode tidak diizinkan.');
}

$id      = intval($_POST['id'] ?? 0);
$nama    = trim($_POST['nama'] ?? '');
$jabatan = trim($_POST['jabatan'] ?? '');
$email   = trim($_POST['email'] ?? '');
$telepon = trim($_POST['telepon'] ?? '');

if ($id <= 0) {
    flash_redirect('error', 'ID tidak valid.');
}

// Validasi backend
$errors = [];
if ($nama === '' || strlen($nama) > 100)   $errors[] = 'Nama wajib diisi (maks 100 karakter).';
if ($jabatan === '' || strlen($jabatan) > 100) $errors[] = 'Jabatan wajib diisi (maks 100 karakter).';
if (!is_valid_email($email))               $errors[] = 'Format email tidak valid.';
if (!is_valid_phone($telepon))             $errors[] = 'Nomor telepon tidak valid.';

if ($errors) {
    flash_redirect('error', implode(' ', $errors'));
}

// Update menggunakan prepared statement
$stmt = $mysqli->prepare("UPDATE karyawan SET nama=?, jabatan=?, email=?, telepon=? WHERE id=?");
if (!$stmt) {
    flash_redirect('error', 'Gagal menyiapkan pernyataan SQL.');
}
$stmt->bind_param('ssssi', $nama, $jabatan, $email, $telepon, $id);

if ($stmt->execute()) {
    flash_redirect('success', 'Data karyawan berhasil diperbarui.');
} else {
    if ($mysqli->errno == 1062) {
        flash_redirect('error', 'Email sudah terdaftar, gunakan email lain.');
    } else {
        flash_redirect('error', 'Gagal memperbarui data: ' . $mysqli->error);
    }
}
?>
