<?php
require_once __DIR__ . '/../../konektor.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: /apk_ctt_harian/app/views/tambah_ctt.php');
    exit;
}

$judul = isset($_POST['judul']) ? trim($_POST['judul']) : '';
$isi = isset($_POST['isi']) ? trim($_POST['isi']) : '';
$kategori_id = isset($_POST['kategori']) ? (int)$_POST['kategori'] : 0;
$tanggal = isset($_POST['tanggal']) ? trim($_POST['tanggal']) : '';

if($judul === '' || $isi === '' || $kategori_id <= 0 || $tanggal === ''){
    header('Location: /apk_ctt_harian/app/views/tambah_ctt.php?error=' . urlencode('SEMUA FIELD HARUS DIISI'));
    exit;
}

// Prepared statement to avoid SQL injection
$stmt = mysqli_prepare($db, "INSERT INTO info_harian (USER_ID, KATEGORI_ID, JUDUL, ISI, TANGGAL) VALUES (?, ?, ?, ?, ?)");
if($stmt){
    $user_id = $_SESSION['user_id'];
    mysqli_stmt_bind_param($stmt, 'iisss', $user_id, $kategori_id, $judul, $isi, $tanggal);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    if($ok){
        header('Location: /apk_ctt_harian/app/views/dashboard.php?msg=' . urlencode('CATATAN BERHASIL DITAMBAHKAN'));
        exit;
    }
}

// On failure
header('Location: /apk_ctt_harian/app/views/tambah_ctt.php?error=' . urlencode('GAGAL MENYIMPAN CATATAN'));
exit;
?>
