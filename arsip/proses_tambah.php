<?php

include "../koneksi.php";

$judul = $_POST['judul'];
$tanggal = $_POST['tanggal'];

$namaFile = $_FILES['file']['name'];
$tmpFile = $_FILES['file']['tmp_name'];

move_uploaded_file($tmpFile, "../upload/" . $namaFile);

mysqli_query($conn,"INSERT INTO arsip (judul,tanggal,file)
VALUES ('$judul','$tanggal','$namaFile')");

header("Location: daftar.php");

?>
