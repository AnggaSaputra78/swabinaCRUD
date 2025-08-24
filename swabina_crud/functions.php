<?php
// functions.php - Kumpulan fungsi utilitas
// -----------------------------------------
function sanitize($str) {
    return htmlspecialchars(trim($str), ENT_QUOTES, 'UTF-8');
}

function is_valid_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function is_valid_phone($phone) {
    // Mengizinkan +, spasi, tanda hubung, dan angka, panjang 8-20
    return preg_match('/^[0-9+\-\s]{8,20}$/', $phone);
}

function flash_redirect($type, $msg, $to = 'index.php') {
    // Redirect dengan query string notifikasi
    $msg = urlencode($msg);
    header("Location: {$to}?type={$type}&msg={$msg}");
    exit;
}
?>
