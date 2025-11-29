<?php
// Minimal User model helpers
require_once __DIR__ . '/../../konektor.php';

function user_find_by_username($username){
    global $db;
    $stmt = mysqli_prepare($db, "SELECT ID, USER, PASSWORD FROM user WHERE USER = ? LIMIT 1");
    if(!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 's', $username);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : false;
    mysqli_stmt_close($stmt);
    return $row;
}

function user_create($username, $password){
    global $db;
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($db, "INSERT INTO user (USER, PASSWORD) VALUES (?, ?)");
    if(!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 'ss', $username, $password_hash);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function user_find_by_id($id){
    global $db;
    $stmt = mysqli_prepare($db, "SELECT ID, USER FROM user WHERE ID = ? LIMIT 1");
    if(!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : false;
    mysqli_stmt_close($stmt);
    return $row;
}

function user_set_reset_token($user_id, $token, $expires){
    global $db;
    $stmt = mysqli_prepare($db, "UPDATE user SET RESET_TOKEN = ?, RESET_EXPIRES = ? WHERE ID = ?");
    if(!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 'sii', $token, $expires, $user_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}

function user_find_by_reset_token($token){
    global $db;
    $stmt = mysqli_prepare($db, "SELECT ID, RESET_EXPIRES FROM user WHERE RESET_TOKEN = ? LIMIT 1");
    if(!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 's', $token);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $row = $res ? mysqli_fetch_assoc($res) : false;
    mysqli_stmt_close($stmt);
    return $row;
}

function user_update_password($user_id, $password){
    global $db;
    $password_hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($db, "UPDATE user SET PASSWORD = ?, RESET_TOKEN = NULL, RESET_EXPIRES = NULL WHERE ID = ?");
    if(!$stmt) return false;
    mysqli_stmt_bind_param($stmt, 'si', $password_hash, $user_id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
