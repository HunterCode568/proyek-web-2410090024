<?php

include "koneksi.php";

mysqli_query($conn,"INSERT INTO mahasiswa VALUES(

'$_POST[nim]',
'$_POST[nama]',
'$_POST[tempat_lahir]',
'$_POST[tanggal_lahir]',
'$_POST[id_fakultas]',
'$_POST[id_jurusan]',
'$_POST[ipk]'

)");

header("Location: DaftarMahasiswa.php");

?>