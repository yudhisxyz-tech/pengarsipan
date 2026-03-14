<?php
include "../koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM arsip WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Arsip</title>
</head>

<body>

<h2>Edit Arsip</h2>

<form action="proses_edit.php" method="POST" onsubmit="return validasiForm()">

<input type="hidden" name="id" value="<?php echo $d['id']; ?>">

<label>Judul Arsip</label><br>
<input type="text" name="judul" value="<?php echo $d['judul']; ?>"><br><br>

<label>Tanggal Arsip</label><br>
<input type="date" name="tanggal" value="<?php echo $d['tanggal']; ?>"><br><br>

<button type="submit">Update Arsip</button>

</form>

<br>

<a href="daftar.php">Kembali</a>

<<script src="../javascript/script.js"></script>
</body>
</html>
