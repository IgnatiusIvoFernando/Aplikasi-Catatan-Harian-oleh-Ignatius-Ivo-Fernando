<?php
session_start();

// Jika sudah login, arahkan ke dashboard
if(isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>APLIKASI CATATAN HARIAN</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    </head>
    <body class="bg-light">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header text-center font-weight-bold bg-primary text-white">
                            <h2>SELAMAT DATANG</h2>
                            <p class="mb-0">Aplikasi Catatan Harian Mahasiswa</p>
                        </div>
                        <div class="card-body text-center">
                            <p class="lead mb-4">Kelola catatan harian Anda dengan mudah dan aman.</p>
                            <div class="row">
                                <div class="col-md-6">
                                    <a href="/apk_ctt_harian/app/views/login.php" class="btn btn-primary btn-lg btn-block mb-3">MASUK</a>
                                    <p class="text-muted">Sudah punya akun? Masuk di sini.</p>
                                </div>
                                <div class="col-md-6">
                                    <a href="/apk_ctt_harian/app/views/register.php" class="btn btn-success btn-lg btn-block mb-3">BUAT AKUN</a>
                                    <p class="text-muted">Belum punya akun? Daftar di sini.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="/apk_ctt_harian/vendor/twbs/bootstrap/dist/js/bootstrap.min.js"></script>
    </body>
</html>
