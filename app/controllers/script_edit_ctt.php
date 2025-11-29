<?php
require_once __DIR__ . '/../../konektor.php';
session_start();

// Untuk debugging (HAPUS di production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if(!isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    header('Location: /apk_ctt_harian/app/views/dashboard.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
$judul = isset($_POST['judul']) ? trim($_POST['judul']) : '';
$isi = isset($_POST['isi']) ? trim($_POST['isi']) : '';
$kategori_id = isset($_POST['kategori']) ? (int)$_POST['kategori'] : 0;
$tanggal = isset($_POST['tanggal']) ? trim($_POST['tanggal']) : '';

if($id <= 0 || $judul === '' || $isi === '' || $kategori_id <= 0 || $tanggal === ''){
    header('Location: /apk_ctt_harian/app/views/dashboard.php?error=' . urlencode('DATA TIDAK LENGKAP'));
    exit;
}

// Verify ownership
$user_id = $_SESSION['user_id'];
$verify_stmt = mysqli_prepare($db, "SELECT USER_ID FROM info_harian WHERE ID = ? LIMIT 1");
if($verify_stmt){
    mysqli_stmt_bind_param($verify_stmt, 'i', $id);
    mysqli_stmt_execute($verify_stmt);
    mysqli_stmt_bind_result($verify_stmt, $owner_id);
    $found = mysqli_stmt_fetch($verify_stmt);
    mysqli_stmt_close($verify_stmt);
    
    if(!$found || $owner_id != $user_id){
        header('Location: /apk_ctt_harian/app/views/dashboard.php?error=' . urlencode('ANDA TIDAK DIIZINKAN MENGEDIT CATATAN INI'));
        exit;
    }
}

$stmt = mysqli_prepare($db, "UPDATE info_harian SET JUDUL = ?, ISI = ?, KATEGORI_ID = ?, TANGGAL = ? WHERE ID = ? AND USER_ID = ?");
if(!$stmt){
    error_log("Prepare failed: " . mysqli_error($db));
    die('Database error (prepare).');
}

if(!mysqli_stmt_bind_param($stmt, 'ssisii', $judul, $isi, $kategori_id, $tanggal, $id, $user_id)){
    error_log("Bind failed: " . mysqli_stmt_error($stmt));
    die('Database error (bind).');
}

$ok = mysqli_stmt_execute($stmt);
if($ok === false){
    error_log("Execute failed: " . mysqli_stmt_error($stmt));
}

mysqli_stmt_close($stmt);

if($ok){
    header('Location: /apk_ctt_harian/app/views/dashboard.php?msg=' . urlencode('CATATAN BERHASIL DIUBAH'));
    exit;
} else {
    header('Location: /apk_ctt_harian/app/views/dashboard.php?error=' . urlencode('GAGAL MENGUBAH CATATAN'));
    exit;
}
?>
