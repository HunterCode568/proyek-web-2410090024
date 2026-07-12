<?php

include "koneksi.php";

mysqli_query($conn,"
UPDATE mahasiswa SET

nama='$_POST[nama]',
tempat_lahir='$_POST[tempat_lahir]',
tanggal_lahir='$_POST[tanggal_lahir]',
ipk='$_POST[ipk]'

WHERE nim='$_POST[nim]'
");

header("Location: DaftarMahasiswa.php");

?>