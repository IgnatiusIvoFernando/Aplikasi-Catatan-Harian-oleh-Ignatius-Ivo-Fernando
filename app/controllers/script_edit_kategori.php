<?php
require_once __DIR__ . '/../../konektor.php';
require_once __DIR__ . '/../models/Kategori.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: /apk_ctt_harian/app/views/dashboard.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$kategori = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';

if($id <= 0 || $kategori === ''){
    header('Location: /apk_ctt_harian/app/views/dashboard.php?error=' . urlencode('DATA TIDAK LENGKAP'));
    exit;
}

// Use Kategori model
if(kategori_update($id, $kategori)){
    header('Location: /apk_ctt_harian/app/views/dashboard.php?msg=' . urlencode('KATEGORI BERHASIL DIUBAH'));
    exit;
} else {
    header('Location: /apk_ctt_harian/app/views/dashboard.php?error=' . urlencode('GAGAL MENGUBAH KATEGORI'));
    exit;
}
?>
