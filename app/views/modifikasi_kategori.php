<?php
require_once __DIR__ . '/../../konektor.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    header('Location: /apk_ctt_harian/app/views/dashboard.php');
    exit;
}

$id = (int) $_GET['id'];
$error = isset($_GET['error']) ? $_GET['error'] : '';

// Fetch data
$stmt = mysqli_prepare($db, "SELECT KATEGORI FROM kategori WHERE ID = ? LIMIT 1");
if(!$stmt){
    die('Database error');
}
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if(!$row){
    header('Location: /apk_ctt_harian/app/views/dashboard.php');
    exit;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    <title>MODIFIKASI KATEGORI</title>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center font-weight-bold">MODIFIKASI KATEGORI</div>
                <div class="card-body">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="post" action="/apk_ctt_harian/app/controllers/script_edit_kategori.php">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">

                        <div class="form-group">
                            <label for="kategori">NAMA KATEGORI</label>
                            <input type="text" name="kategori" id="kategori" class="form-control" value="<?php echo htmlspecialchars($row['KATEGORI']); ?>" required>
                        </div>

                        <button class="btn btn-primary btn-block" type="submit">SIMPAN</button>
                        <a href="/apk_ctt_harian/app/views/dashboard.php" class="btn btn-secondary btn-block">BATAL</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
