<?php
require_once __DIR__ . '/../../konektor.php';
require_once __DIR__ . '/../models/User.php';

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

$token = isset($_POST['token']) ? $_POST['token'] : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$confirm = isset($_POST['confirm']) ? $_POST['confirm'] : '';

if(!$token || !$password || !$confirm){
    header('Location: /apk_ctt_harian/app/views/reset_password.php?token=' . urlencode($token));
    exit;
}
if($password !== $confirm){
    header('Location: /apk_ctt_harian/app/views/reset_password.php?token=' . urlencode($token));
    exit;
}
if(strlen($password) < 6){
    header('Location: /apk_ctt_harian/app/views/reset_password.php?token=' . urlencode($token));
    exit;
}

// Find token using User model
$user_data = user_find_by_reset_token($token);

if(!$user_data){
    header('Location: /apk_ctt_harian/app/views/login.php?error=' . urlencode('TOKEN TIDAK VALID'));
    exit;
}

if($user_data['RESET_EXPIRES'] < time()){
    header('Location: /apk_ctt_harian/app/views/login.php?error=' . urlencode('TOKEN KADALUARSA'));
    exit;
}

// Update password using User model
if(user_update_password($user_data['ID'], $password)){
    header('Location: /apk_ctt_harian/app/views/login.php?msg=' . urlencode('PASSWORD BERHASIL DIRESET, SILAKAN LOGIN'));
    exit;
} else {
    header('Location: /apk_ctt_harian/app/views/reset_password.php?token=' . urlencode($token));
    exit;
}

?>