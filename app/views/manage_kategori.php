<?php
require_once __DIR__ . '/../../konektor.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

// Fetch categories
$res = mysqli_query($db, "SELECT ID, KATEGORI FROM kategori ORDER BY KATEGORI ASC");
$kats = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    <title>MANAJEMEN KATEGORI</title>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="font-weight-bold">MANAJEMEN KATEGORI</span>
                    <div>
                        <a href="/apk_ctt_harian/app/views/tambah_kategori.php" class="btn btn-success btn-sm">TAMBAH KATEGORI</a>
                        <a href="/apk_ctt_harian/app/views/dashboard.php" class="btn btn-secondary btn-sm">KEMBALI</a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if(empty($kats)): ?>
                        <div class="alert alert-info">Belum ada kategori.</div>
                    <?php else: ?>
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>KATEGORI</th>
                                    <th></th>
                                </tr>
                                 <th class="d-none">#</th>
                            <tbody>
                                <?php foreach($kats as $k): ?>
                                        <tr data-id="<?php echo htmlspecialchars($k['ID']); ?>">
                                            <td class="d-none"><?php echo htmlspecialchars($k['ID']); ?></td>
                                            <td><?php echo htmlspecialchars($k['KATEGORI']); ?></td>
                                            <td>
                                                <a href="/apk_ctt_harian/app/views/modifikasi_kategori.php?id=<?php echo urlencode($k['ID']); ?>" class="btn btn-info btn-sm">EDIT</a>
                                                <a href="/apk_ctt_harian/app/controllers/script_hapus_kategori.php?id=<?php echo urlencode($k['ID']); ?>" class="btn btn-danger btn-sm">HAPUS</a>
                                            </td>
                                        </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>