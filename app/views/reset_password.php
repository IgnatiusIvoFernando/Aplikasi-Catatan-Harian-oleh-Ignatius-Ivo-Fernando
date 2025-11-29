<?php
// View: reset password (expects ?token=...)
$token = isset($_GET['token']) ? $_GET['token'] : '';
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>RESET PASSWORD</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    </head>
    <body class="bg-light">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-3">RESET PASSWORD</h4>
                            <?php if(!$token): ?>
                                <div class="alert alert-danger">TOKEN TIDAK VALID ATAU KADALUARSA.</div>
                            <?php else: ?>
                                <form method="POST" action="/apk_ctt_harian/app/controllers/script_reset_password.php">
                                    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">PASSWORD BARU</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="confirm" class="form-label">KONFIRMASI PASSWORD</label>
                                        <input type="password" class="form-control" id="confirm" name="confirm" required>
                                    </div>
                                    <div class="d-flex justify-content-between">
                                        <a href="/apk_ctt_harian/app/views/login.php" class="btn btn-secondary">KEMBALI</a>
                                        <button type="submit" class="btn btn-primary">GANTI PASSWORD</button>
                                    </div>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="/apk_ctt_harian/vendor/twbs/bootstrap/dist/js/bootstrap.min.js"></script>
    </body>
</html>
