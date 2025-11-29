<?php
require_once __DIR__ . '/../../konektor.php';
require_once __DIR__ . '/../models/User.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: /apk_ctt_harian/app/views/register.php');
    exit;
}

$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$confirm = isset($_POST['confirm']) ? $_POST['confirm'] : '';

// Validasi
if($username === '' || $password === '' || $confirm === ''){
    header('Location: /apk_ctt_harian/app/views/register.php?error=' . urlencode('SEMUA FIELD HARUS DIISI'));
    exit;
}

if(strlen($username) < 3){
    header('Location: /apk_ctt_harian/app/views/register.php?error=' . urlencode('USERNAME MINIMAL 3 KARAKTER'));
    exit;
}

if(strlen($password) < 6){
    header('Location: /apk_ctt_harian/app/views/register.php?error=' . urlencode('PASSWORD MINIMAL 6 KARAKTER'));
    exit;
}

if($password !== $confirm){
    header('Location: /apk_ctt_harian/app/views/register.php?error=' . urlencode('PASSWORD DAN KONFIRMASI TIDAK SESUAI'));
    exit;
}

// Cek username sudah ada
$existing_user = user_find_by_username($username);
if($existing_user){
    header('Location: /apk_ctt_harian/app/views/register.php?error=' . urlencode('USERNAME SUDAH TERDAFTAR'));
    exit;
}

// Buat user baru menggunakan User model
if(user_create($username, $password)){
    header('Location: /apk_ctt_harian/app/views/login.php?msg=' . urlencode('AKUN BERHASIL DIBUAT, SILAKAN LOGIN'));
    exit;
} else {
    header('Location: /apk_ctt_harian/app/views/register.php?error=' . urlencode('GAGAL MEMBUAT AKUN'));
    exit;
}
?>
