<?php

include "../koneksi.php";

$id = $_POST['id'];
$judul = $_POST['judul'];
$tanggal = $_POST['tanggal'];

mysqli_query($conn,"UPDATE arsip SET
judul='$judul',
tanggal='$tanggal'
WHERE id='$id'");

header("Location: daftar.php");

?>
