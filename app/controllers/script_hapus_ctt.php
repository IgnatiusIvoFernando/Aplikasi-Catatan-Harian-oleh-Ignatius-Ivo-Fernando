<?php
require_once __DIR__ . '/../../konektor.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

// If request is POST, perform deletion
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $confirm = isset($_POST['confirm']) ? $_POST['confirm'] : '';
    if($id <= 0 || $confirm !== 'YES'){
        header('Location: /apk_ctt_harian/app/views/dashboard.php');
        exit;
    }

    // Verify ownership before delete
    $verify_stmt = mysqli_prepare($db, "SELECT USER_ID FROM info_harian WHERE ID = ? LIMIT 1");
    if(!$verify_stmt){
        die('Database error');
    }
    mysqli_stmt_bind_param($verify_stmt, 'i', $id);
    mysqli_stmt_execute($verify_stmt);
    mysqli_stmt_bind_result($verify_stmt, $owner_id);
    $found = mysqli_stmt_fetch($verify_stmt);
    mysqli_stmt_close($verify_stmt);

    if(!$found || $owner_id != $_SESSION['user_id']){
        header('Location: /apk_ctt_harian/app/views/dashboard.php?error=' . urlencode('ANDA TIDAK DIIZINKAN MENGHAPUS CATATAN INI'));
        exit;
    }

    $stmt = mysqli_prepare($db, "DELETE FROM info_harian WHERE ID = ? AND USER_ID = ?");
    if(!$stmt){
        die('Database error');
    }
    $user_id = $_SESSION['user_id'];
    mysqli_stmt_bind_param($stmt, 'ii', $id, $user_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if($ok){
        header('Location: /apk_ctt_harian/app/views/dashboard.php?msg=' . urlencode('CATATAN BERHASIL DIHAPUS'));
        exit;
    } else {
        die('GAGAL MENGHAPUS CATATAN.');
    }
}

// Otherwise show confirmation form (GET)
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header('Location: /apk_ctt_harian/app/views/dashboard.php');
    exit;
}

$id = (int) $_GET['id'];
$stmt = mysqli_prepare($db, "SELECT JUDUL, USER_ID FROM info_harian WHERE ID = ? LIMIT 1");
if(!$stmt){
    die('Database error');
}
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if(mysqli_stmt_num_rows($stmt) < 1){
    mysqli_stmt_close($stmt);
    header('Location: /apk_ctt_harian/app/views/dashboard.php');
    exit;
}
mysqli_stmt_bind_result($stmt, $judul_val, $owner_id);
mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

// Verify ownership
if($owner_id != $_SESSION['user_id']){
    header('Location: /apk_ctt_harian/app/views/dashboard.php?error=' . urlencode('ANDA TIDAK DIIZINKAN MENGHAPUS CATATAN INI'));
    exit;
}

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    <title>HAPUS CATATAN</title>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center font-weight-bold bg-danger text-white">HAPUS CATATAN</div>
                <div class="card-body">
                    <p class="alert alert-warning">APAKAH ANDA YAKIN INGIN MENGHAPUS CATATAN INI?</p>
                    <p><strong><?php echo htmlspecialchars($judul_val); ?></strong></p>
                    <form method="post" action="/apk_ctt_harian/app/controllers/script_hapus_ctt.php">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <button type="submit" name="confirm" value="YES" class="btn btn-danger">YA, HAPUS</button>
                        <a href="/apk_ctt_harian/app/views/dashboard.php" class="btn btn-secondary">BATAL</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
