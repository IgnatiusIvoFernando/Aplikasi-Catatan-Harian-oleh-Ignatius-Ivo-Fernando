<?php
require_once __DIR__ . '/../../konektor.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    <title>TAMBAH KATEGORI</title>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center font-weight-bold">TAMBAH KATEGORI</div>
                <div class="card-body">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="post" action="/apk_ctt_harian/app/controllers/script_tambah_kategori.php">
                        <div class="form-group">
                            <label for="kategori">NAMA KATEGORI</label>
                            <input type="text" name="kategori" id="kategori" class="form-control" required>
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
