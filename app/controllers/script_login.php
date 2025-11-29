<?php
require_once __DIR__ . '/../../konektor.php';
require_once __DIR__ . '/../models/User.php';
session_start();

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

$user = isset($_POST['user']) ? trim($_POST['user']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';

if($user === '' || $password === ''){
    header('Location: /apk_ctt_harian/app/views/login.php?error=' . urlencode('USERNAME DAN PASSWORD HARUS DIISI'));
    exit;
}

// Use User model
$user_data = user_find_by_username($user);

if(!$user_data || !password_verify($password, $user_data['PASSWORD'])){
    header('Location: /apk_ctt_harian/app/views/login.php?error=' . urlencode('USERNAME ATAU PASSWORD SALAH'));
    exit;
}

// Login success
session_regenerate_id(true);
$_SESSION['user_id'] = $user_data['ID'];
$_SESSION['username'] = $user_data['USER'];

header('Location: /apk_ctt_harian/app/views/dashboard.php');
exit;
?>