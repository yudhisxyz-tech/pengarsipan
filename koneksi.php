<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "perngarsipan";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("koneksi ke database gagal : " . mysqli_conect_error());
}

?>