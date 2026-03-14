<?php
include "../koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM arsip");
?>

<!DOCTYPE html>
<html>
<head>
<title>Daftar Arsip</title>
</head>

<body>

<h2>Daftar Arsip</h2>

<a href="tambah.php">Tambah Arsip</a>
<br><br>

<table border="1" cellpadding="10">

<tr>
<th>No</th>
<th>Judul Arsip</th>
<th>Tanggal</th>
<th>File</th>
<th>Aksi</th>
</tr>

<?php
$no = 1;
while($d = mysqli_fetch_array($data)){
?>

<tr>
<td><?php echo $no++; ?></td>
<td><?php echo $d['judul']; ?></td>
<td><?php echo $d['tanggal']; ?></td>

<td>
<a href="../upload/<?php echo $d['file']; ?>">
Download
</a>
</td>

<td>
<a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a> |

<a href="hapus.php?id=<?php echo $d['id']; ?>" onclick="return konfirmasiHapus()">Hapus</a>

</td>

</tr>

<?php } ?>

</table>

<br>

<a href="../dashboard.php">Kembali ke Dashboard</a>

<script src="../javascript/script.js"></script>
</body>
</html>
