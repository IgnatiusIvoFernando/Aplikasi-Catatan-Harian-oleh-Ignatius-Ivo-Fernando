<?php
require_once __DIR__ . '/../../konektor.php';

function info_harian_fetch_all(){
    global $db;
    $res = mysqli_query($db, "SELECT * FROM info_harian ORDER BY TANGGAL DESC");
    $all = [];
    if($res){
        while($r = mysqli_fetch_assoc($res)) $all[] = $r;
    }
    return $all;
}
