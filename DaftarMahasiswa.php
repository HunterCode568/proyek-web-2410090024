<?php
include "koneksi.php";

$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

$query = mysqli_query($conn, "
SELECT
    m.nim,
    m.nama,
    m.tempat_lahir,
    m.tanggal_lahir,
    f.nama_fakultas,
    j.nama_jurusan,
    m.ipk
FROM mahasiswa m
JOIN fakultas f ON m.id_fakultas = f.id_fakultas
JOIN jurusan j ON m.id_jurusan = j.id_jurusan
WHERE
    m.nama LIKE '%$cari%'
    OR m.nim LIKE '%$cari%'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Daftar Mahasiswa</title>
</head>
<body>

<h2>Daftar Mahasiswa</h2>
<form method="GET">

<input
type="text"
name="cari"
placeholder="Cari nama atau NIM">

<button>Cari</button>

</form>

<br>
<a href="tambah.php">
    <button>Tambah Mahasiswa</button>
</a>

<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Tempat Lahir</th>
        <th>Tanggal Lahir</th>
        <th>Fakultas</th>
        <th>Jurusan</th>
        <th>IPK</th>
        <th>Aksi</th>
    </tr>

<?php while($data = mysqli_fetch_assoc($query)){ ?>

<tr>
    <td><?= $data['nim']; ?></td>
    <td><?= $data['nama']; ?></td>
    <td><?= $data['tempat_lahir']; ?></td>
    <td><?= $data['tanggal_lahir']; ?></td>
    <td><?= $data['nama_fakultas']; ?></td>
    <td><?= $data['nama_jurusan']; ?></td>
    <td><?= $data['ipk']; ?></td>

<td>

<a href="edit.php?nim=<?= $data['nim']; ?>">
Edit
</a>

|

<a href="hapus.php?nim=<?= $data['nim']; ?>"
onclick="return confirm('Yakin ingin menghapus data ini?')">

Hapus

</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>