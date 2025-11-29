<?php
require_once __DIR__ . '/../../konektor.php';
require_once __DIR__ . '/../models/Kategori.php';

session_start();

// Require login
if (!isset($_SESSION['user_id'])) {
    header('Location: /apk_ctt_harian/app/views/login.php');
    exit;
}

// Helper: redirect back to manage page with optional message
function redirect_manage($msg = '', $error = false)
{
    $loc = '/apk_ctt_harian/app/views/manage_kategori.php';
    if ($msg !== '') {
        $loc .= ($error ? '?error=' : '?msg=') . urlencode($msg);
    }
    header('Location: ' . $loc);
    exit;
}

// Determine ID from POST (preferred) or GET (confirmation page)
$id = 0;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $confirm = isset($_POST['confirm']) ? $_POST['confirm'] : '';

    if ($id <= 0 || $confirm !== 'YES') {
        redirect_manage('Permintaan invalid.', true);
    }

    // perform deletion via model
    if (function_exists('kategori_delete')) {
        $ok = kategori_delete($id);
    } else {
        // fallback: direct prepared statement
        $stmt = mysqli_prepare($db, 'DELETE FROM kategori WHERE ID = ?');
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'i', $id);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        } else {
            $ok = false;
        }
    }

    if ($ok) {
        redirect_manage('Kategori berhasil dihapus.');
    }

    redirect_manage('Gagal menghapus kategori.', true);

} else {
    // GET: show confirmation form
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        redirect_manage('ID kategori tidak valid.', true);
    }

    $id = (int)$_GET['id'];
    // obtain kategori value for display
    $kategori_data = null;
    if (function_exists('kategori_find_by_id')) {
        $kategori_data = kategori_find_by_id($id);
    } else {
        $stmt = mysqli_prepare($db, 'SELECT KATEGORI FROM kategori WHERE ID = ? LIMIT 1');
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, 'i', $id);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $kval);
            if (mysqli_stmt_fetch($stmt)) {
                $kategori_data = ['KATEGORI' => $kval];
            }
            mysqli_stmt_close($stmt);
        }
    }

    if (empty($kategori_data)) {
        redirect_manage('Kategori tidak ditemukan.', true);
    }

    $kategori_val = $kategori_data['KATEGORI'];
}
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="/apk_ctt_harian/vendor/twbs/bootstrap/dist/css/bootstrap.min.css">
    <title>HAPUS KATEGORI</title>
    <style> .card-header { font-weight:700; } </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header text-center bg-danger text-white">HAPUS KATEGORI</div>
                <div class="card-body">
                    <p class="alert alert-warning mb-3">Apakah Anda yakin ingin menghapus kategori ini?</p>
                    <p class="mb-4"><strong><?php echo htmlspecialchars($kategori_val); ?></strong></p>
                    <form method="post" action="/apk_ctt_harian/app/controllers/script_hapus_kategori.php">
                        <input type="hidden" name="id" value="<?php echo (int)$id; ?>">
                        <button type="submit" name="confirm" value="YES" class="btn btn-danger">YA, HAPUS</button>
                        <a href="/apk_ctt_harian/app/views/manage_kategori.php" class="btn btn-secondary">BATAL</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
