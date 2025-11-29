<?php
session_start();

// Jika sudah login, redirect ke dashboard
if(isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/dashboard.php');
    exit;
}

$error = isset($_GET['error']) ? $_GET['error'] : '';
$msg = isset($_GET['msg']) ? $_GET['msg'] : '';
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>BUAT AKUN - APLIKASI CATATAN HARIAN</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    </head>
    <body class="bg-light">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header text-center font-weight-bold">BUAT AKUN</div>
                        <div class="card-body">
                            <?php if($error): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                            <?php endif; ?>
                            <?php if($msg): ?>
                                <div class="alert alert-success"><?php echo htmlspecialchars($msg); ?></div>
                            <?php endif; ?>
                            <form method="POST" action="../controllers/script_register.php">
                                <div class="mb-3">
                                    <label for="username" class="form-label">USERNAME</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">PASSWORD</label>
                                    <input type="password" class="form-control" id="password" name="password" required minlength="6">
                                </div>
                                <div class="mb-3">
                                    <label for="confirm" class="form-label">KONFIRMASI PASSWORD</label>
                                    <input type="password" class="form-control" id="confirm" name="confirm" required minlength="6">
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">BUAT AKUN</button>
                            </form>
                            <hr>
                            <p class="text-center">Sudah punya akun? <a href="../views/login.php">MASUK</a></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="/apk_ctt_harian/vendor/twbs/bootstrap/dist/js/bootstrap.min.js"></script>
    </body>
</html>
