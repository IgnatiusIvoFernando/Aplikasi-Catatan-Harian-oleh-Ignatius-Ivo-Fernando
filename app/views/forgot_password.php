<?php
// View: forgot password
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>LUPA PASSWORD</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    </head>
    <body class="bg-light">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title mb-3">LUPA PASSWORD</h4>
                            <?php if(isset($_GET['msg'])): ?>
                                <div class="alert alert-info"><?php echo htmlspecialchars($_GET['msg']); ?></div>
                            <?php endif; ?>
                            <form method="POST" action="../controllers/script_forgot_password.php">
                                <div class="mb-3">
                                    <label for="username" class="form-label">MASUKKAN USERNAME ANDA</label>
                                    <input type="text" class="form-control" id="username" name="username" required>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <a href="../views/login.php" class="btn btn-secondary">KEMBALI</a>
                                    <button type="submit" class="btn btn-primary">LANJUT</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <script src="/apk_ctt_harian/vendor/twbs/bootstrap/dist/js/bootstrap.min.js"></script>
    </body>
</html>
