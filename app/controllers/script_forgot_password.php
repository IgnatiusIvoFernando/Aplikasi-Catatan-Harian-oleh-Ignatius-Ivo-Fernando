<?php
require_once __DIR__ . '/../../konektor.php';
require_once __DIR__ . '/../models/User.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: /apk_ctt_harian/app/views/forgot_password.php');
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
if($username === ''){
    header('Location: /apk_ctt_harian/app/views/forgot_password.php?msg=' . urlencode('USERNAME HARUS DIISI'));
    exit;
}

// Use User model
$user_data = user_find_by_username($username);

if(!$user_data){
    header('Location: /apk_ctt_harian/app/views/forgot_password.php?msg=' . urlencode('USERNAME TIDAK DITEMUKAN'));
    exit;
}

// Generate token dan expiry
$token = bin2hex(random_bytes(16));
$expires = time() + 3600; // 1 jam

// Use User model to set reset token
user_set_reset_token($user_data['ID'], $token, $expires);

// Buat link reset
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$reset_link = sprintf("%s://%s/apk_ctt_harian/app/views/reset_password.php?token=%s", $scheme, $host, urlencode($token));

// Tampilkan link reset (karena tidak ada email, link ditampilkan di sini)
// Langsung arahkan pengguna ke halaman reset (tidak menampilkan link di halaman lupa)
header('Location: ' . $reset_link);
exit;
?>