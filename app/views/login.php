<?php
// View: login
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>LOGIN - APLIKASI CATATAN HARIAN</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    </head>
    <body class="bg-light">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-4">MASUK</h4>
                            <?php if(isset($_GET['error'])): ?>
                                <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
                            <?php endif; ?>
                            <?php if(isset($_GET['msg'])): ?>
                                <div class="alert alert-success"><?php echo htmlspecialchars($_GET['msg']); ?></div>
                            <?php endif; ?>
                            <form method="POST" action="../controllers/script_login.php">
                                <div class="mb-3">
                                    <label for="user" class="form-label">USERNAME</label>
                                    <input type="text" class="form-control" id="user" name="user" required>
                                </div>
                                <div class="mb-3">
                                    <label for="password" class="form-label">PASSWORD</label>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <button type="submit" class="btn btn-primary">MASUK</button>
                                    <a href="../views/forgot_password.php">LUPA PASSWORD?</a>
                                </div>
                            </form>
                            <hr>
                            <p class="text-center">Belum punya akun? <a href="../views/register.php">BUAT AKUN</a></p>
                        </div>
                    </div>
                    <p class="text-muted small mt-2">Atau <a href="../views/register.php">daftar akun baru</a></p>
                </div>
            </div>
        </div>
        <script src="/apk_ctt_harian/vendor/twbs/bootstrap/dist/js/bootstrap.min.js"></script>
    </body>
</html>
