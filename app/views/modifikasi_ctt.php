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
$user_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($db, "SELECT JUDUL, ISI, KATEGORI_ID, TANGGAL, USER_ID FROM info_harian WHERE ID = ? LIMIT 1");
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

// Verify ownership
if($row['USER_ID'] != $user_id){
    header('Location: /apk_ctt_harian/app/views/dashboard.php?error=' . urlencode('ANDA TIDAK DIIZINKAN MENGEDIT CATATAN INI'));
    exit;
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    <title>MODIFIKASI CATATAN HARIAN</title>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header text-center font-weight-bold">MODIFIKASI CATATAN HARIAN</div>
                <div class="card-body">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                    <?php endif; ?>
                    <form method="post" action="/apk_ctt_harian/app/controllers/script_edit_ctt.php">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">

                        <div class="form-group">
                            <label for="judul">JUDUL</label>
                            <input type="text" name="judul" id="judul" class="form-control" value="<?php echo htmlspecialchars($row['JUDUL']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="isi">ISI</label>
                            <textarea name="isi" id="isi" class="form-control" rows="5" required><?php echo htmlspecialchars($row['ISI']); ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="kategori"></label>
                                <div class="mb-3">
                                    <label for="kategori" class="form-label">KATEGORI</label>
                                    <?php
                                    // load categories
                                    $kat_res = mysqli_query($db, "SELECT ID, KATEGORI FROM kategori ORDER BY KATEGORI ASC");
                                    $kategori_options = $kat_res ? mysqli_fetch_all($kat_res, MYSQLI_ASSOC) : [];
                                    $current_kategori_id = isset($row['KATEGORI_ID']) ? (int)$row['KATEGORI_ID'] : 0;
                                    ?>
                                    <div class="input-group">
                                        <select class="form-select" id="kategori" name="kategori" required>
                                            <option value="">-- PILIH KATEGORI --</option>
                                            <?php foreach($kategori_options as $opt): ?>
                                                <option value="<?php echo htmlspecialchars($opt['ID']); ?>" <?php echo ($current_kategori_id===(int)$opt['ID'])? 'selected' : ''; ?>><?php echo htmlspecialchars(strtoupper($opt['KATEGORI'])); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                        </div>

                        <div class="form-group">
                            <label for="tanggal">TANGGAL</label>
                            <input type="date" name="tanggal" id="tanggal" class="form-control" value="<?php echo htmlspecialchars($row['TANGGAL']); ?>" required>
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
