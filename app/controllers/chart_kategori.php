<?php
// Returns JSON array of { kategori, cnt }
require_once __DIR__ . '/../../konektor.php';
session_start();

// Require logged in user (dashboard is protected)
if(!isset($_SESSION['user_id'])){
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

header('Content-Type: application/json; charset=utf-8');

$user_id = $_SESSION['user_id'];
$sql = "SELECT k.KATEGORI AS kategori, COUNT(i.ID) AS cnt
        FROM kategori k
        LEFT JOIN info_harian i ON i.KATEGORI_ID = k.ID AND i.USER_ID = ?
        GROUP BY k.ID, k.KATEGORI
        ORDER BY cnt DESC, k.KATEGORI ASC";
$stmt = mysqli_prepare($db, $sql);
$out = [];
if($stmt){
    mysqli_stmt_bind_param($stmt, 'i', $user_id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    while($r = mysqli_fetch_assoc($res)){
        $out[] = ['kategori' => $r['kategori'], 'cnt' => (int)$r['cnt']];
    }
    mysqli_stmt_close($stmt);
}

echo json_encode($out, JSON_UNESCAPED_UNICODE);
exit;
