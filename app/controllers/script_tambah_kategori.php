<?php
require_once __DIR__ . '/../../konektor.php';
require_once __DIR__ . '/../models/Kategori.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: /apk_ctt_harian/app/views/tambah_kategori.php');
    exit;
}

$kategori = isset($_POST['kategori']) ? trim($_POST['kategori']) : '';
if($kategori === ''){
    header('Location: /apk_ctt_harian/app/views/tambah_kategori.php?error=' . urlencode('KATEGORI TIDAK BOLEH KOSONG'));
    exit;
}

// Use Kategori model
if(kategori_create($kategori)){
    header('Location: /apk_ctt_harian/app/views/dashboard.php?msg=' . urlencode('KATEGORI BERHASIL DITAMBAHKAN'));
    exit;
}

// On failure
header('Location: /apk_ctt_harian/app/views/tambah_kategori.php?error=' . urlencode('GAGAL MENYIMPAN KATEGORI'));
exit;
?>
