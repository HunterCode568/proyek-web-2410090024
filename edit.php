<?php
include "koneksi.php";

$nim = $_GET['nim'];

$data = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT * FROM mahasiswa WHERE nim='$nim'
"));
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
</head>
<body>

<h2>Edit Mahasiswa</h2>

<form action="update.php" method="POST">

<input type="hidden" name="nim" value="<?= $data['nim']; ?>">

Nama<br>
<input type="text" name="nama" value="<?= $data['nama']; ?>"><br><br>

Tempat Lahir<br>
<input type="text" name="tempat_lahir" value="<?= $data['tempat_lahir']; ?>"><br><br>

Tanggal Lahir<br>
<input type="date" name="tanggal_lahir" value="<?= $data['tanggal_lahir']; ?>"><br><br>

IPK<br>
<input type="number" step="0.01" name="ipk" value="<?= $data['ipk']; ?>"><br><br>

<button type="submit">Update</button>

</form>

</body>
</html>