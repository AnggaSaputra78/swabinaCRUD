<?php
// delete.php - Proses hapus data karyawan
require_once 'db.php';
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash_redirect('error', 'Metode tidak diizinkan.');
}

$id = intval($_POST['id'] ?? 0);
if ($id <= 0) {
    flash_redirect('error', 'ID tidak valid.');
}

$stmt = $mysqli->prepare("DELETE FROM karyawan WHERE id=?");
if (!$stmt) {
    flash_redirect('error', 'Gagal menyiapkan pernyataan SQL.');
}
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        flash_redirect('success', 'Data karyawan berhasil dihapus.');
    } else {
        flash_redirect('error', 'Data tidak ditemukan atau sudah dihapus.');
    }
} else {
    flash_redirect('error', 'Gagal menghapus data: ' . $mysqli->error);
}
?>
