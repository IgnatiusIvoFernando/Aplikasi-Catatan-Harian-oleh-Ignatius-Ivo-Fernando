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
    <title>TAMBAH CATATAN HARIAN</title>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header text-center font-weight-bold">TAMBAH CATATAN HARIAN</div>
                <div class="card-body">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="post" action="/apk_ctt_harian/app/controllers/script_tambah_ctt.php">
                        <div class="form-group">
                            <label for="judul">JUDUL</label>
                            <input type="text" name="judul" id="judul" class="form-control" required>
                        </div>

                        <div class="form-group">
                            <label for="isi">ISI</label>
                            <textarea name="isi" id="isi" class="form-control" rows="5" required></textarea>
                        </div>

                        <div class="form-group">
                            <label for="kategori">KATEGORI</label>
                                <?php
                                // load categories
                                $kat_res = mysqli_query($db, "SELECT ID, KATEGORI FROM kategori ORDER BY KATEGORI ASC");
                                $kategori_options = $kat_res ? mysqli_fetch_all($kat_res, MYSQLI_ASSOC) : [];
                                ?>
                                <div class="input-group">
                                    <select class="form-select" id="kategori" name="kategori" required>
                                        <option value="">-- PILIH KATEGORI --</option>
                                        <?php foreach($kategori_options as $opt): ?>
                                            <option value="<?php echo htmlspecialchars($opt['ID']); ?>"><?php echo htmlspecialchars(strtoupper($opt['KATEGORI'])); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <a href="/apk_ctt_harian/app/views/manage_kategori.php" class="btn btn-outline-secondary">MANAJEMEN</a>
                                </div>
                        </div>

                        <div class="form-group">
                            <label for="tanggal">TANGGAL</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control" required>
                        </div>

                        <button class="btn btn-primary" type="submit">SIMPAN</button>
                        <a href="/apk_ctt_harian/app/views/dashboard.php" class="btn btn-secondary">BATAL</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
