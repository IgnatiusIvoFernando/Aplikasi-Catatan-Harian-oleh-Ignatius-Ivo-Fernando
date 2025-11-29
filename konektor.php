<?php
$server="localhost";
$user="ivo";
$password="acfk46783";
$database="catatan_harian";
$port="3306";

$db=mysqli_connect($server, $user, $password, $database, $port);

if(!$db)
    { 
        die("Gagal terhubung ke database: ".mysqli_connect_error());
    }
?>
