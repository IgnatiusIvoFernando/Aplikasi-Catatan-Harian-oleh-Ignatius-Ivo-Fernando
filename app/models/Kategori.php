<?php
require_once __DIR__ . '/../../konektor.php';

function kategori_create($nama){
    global $db;
    $stmt = mysqli_prepare($db, "INSERT INTO kategori (KATEGORI) VALUES (?)");
    if(!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 's', $nama);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function kategori_find_by_id($id){
    global $db;
    $stmt = mysqli_prepare($db, "SELECT ID, KATEGORI FROM kategori WHERE ID = ? LIMIT 1");
    if(!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : false;
    mysqli_stmt_close($stmt);
    return $row;
}

function kategori_update($id, $nama){
    global $db;
    $stmt = mysqli_prepare($db, "UPDATE kategori SET KATEGORI = ? WHERE ID = ?");
    if(!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 'si', $nama, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function kategori_delete($id){
    global $db;
    $stmt = mysqli_prepare($db, "DELETE FROM kategori WHERE ID = ?");
    if(!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
