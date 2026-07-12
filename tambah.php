<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
</head>
<body>

<h2>Tambah Mahasiswa</h2>

<form action="simpan.php" method="POST">

    NIM <br>
    <input type="text" name="nim" required><br><br>

    Nama <br>
    <input type="text" name="nama" required><br><br>

    Tempat Lahir <br>
    <input type="text" name="tempat_lahir" required><br><br>

    Tanggal Lahir <br>
    <input type="date" name="tanggal_lahir" required><br><br>

    Fakultas <br>

    <select name="id_fakultas">

        <?php

        $fakultas = mysqli_query($conn,"SELECT * FROM fakultas");

        while($f = mysqli_fetch_assoc($fakultas)){

        ?>

        <option value="<?= $f['id_fakultas']; ?>">

            <?= $f['nama_fakultas']; ?>

        </option>

        <?php } ?>

    </select>

    <br><br>

    Jurusan <br>

    <select name="id_jurusan">

        <?php

        $jurusan = mysqli_query($conn,"SELECT * FROM jurusan");

        while($j = mysqli_fetch_assoc($jurusan)){

        ?>

        <option value="<?= $j['id_jurusan']; ?>">

            <?= $j['nama_jurusan']; ?>

        </option>

        <?php } ?>

    </select>

    <br><br>

    IPK <br>

    <input type="number" step="0.01" name="ipk" required>

    <br><br>

    <button type="submit">

        Simpan

    </button>

</form>

</body>
</html>