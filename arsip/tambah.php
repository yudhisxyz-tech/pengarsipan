<!DOCTYPE html>
<html>
<head>
    <title>Tambah Arsip</title>
    <link rel="stylesheets" href="../css/styles.css">
</head>

<body>

<h2>Tambah Arsip</h2>

<form action="proses_tambah.php" method="POST" enctype="multipart/form-data" onsubmit="return validasiForm()">


<label>Judul Arsip</label><br>
<input type="text" name="judul" id="judul" required><br><br>

<label>Tanggal Arsip</label><br>
<input type="date" name="tanggal" id="judul" required><br><br>

<label>Upload File</label><br>
<input type="file" name="file" id="judul"required><br><br>

<button type="submit">Simpan Arsip</button>

</form>

<br>

<a href="../dashboard.php">Kembali ke Dashboard</a>

<script src="../javascript/script.js"></script>
</body>
</html>
