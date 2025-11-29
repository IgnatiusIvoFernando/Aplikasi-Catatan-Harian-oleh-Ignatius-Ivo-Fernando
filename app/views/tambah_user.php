<?php
require_once __DIR__ . '/../models/User.php';
session_start();
if(!isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/login.php');
    exit;
}

$error = '';
if(isset($_GET['error'])) $error = $_GET['error'];
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
+        <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
+        <title>TAMBAH USER</title>
+    </head>
+    <body class="bg-light">
+        <div class="container py-5">
+            <div class="row justify-content-center">
+                <div class="col-md-6">
+                    <div class="card">
+                        <div class="card-body">
+                            <h4 class="card-title">TAMBAH USER</h4>
+                            <?php if($error): ?>
+                                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
+                            <?php endif; ?>
+                            <form method="POST" action="/apk_ctt_harian/tambah_user.php">
+                                <div class="mb-3">
+                                    <label class="form-label">USERNAME</label>
+                                    <input type="text" name="username" class="form-control" required>
+                                </div>
+                                <div class="mb-3">
+                                    <label class="form-label">PASSWORD</label>
+                                    <input type="password" name="password" class="form-control" required>
+                                </div>
+                                <div class="mb-3">
+                                    <label class="form-label">KONFIRMASI PASSWORD</label>
+                                    <input type="password" name="confirm" class="form-control" required>
+                                </div>
+                                <div class="d-flex justify-content-between">
+                                    <a href="/apk_ctt_harian/dashboard.php" class="btn btn-secondary">KEMBALI</a>
+                                    <button type="submit" class="btn btn-primary">Buat User</button>
+                                </div>
+                            </form>
+                        </div>
+                    </div>
+                </div>
+            </div>
+        </div>
+    </body>
+</html>
