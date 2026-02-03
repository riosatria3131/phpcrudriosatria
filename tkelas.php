<?php
include 'koneksi.php';

$id_kelas   = $_POST['id_kelas'];
$nama_kelas = $_POST['nama_kelas'];

$query = "INSERT INTO kelas (id_kelas, nama_kelas) 
          VALUES ('$id_kelas', '$nama_kelas')";

mysqli_query($koneksi, $query);

header("Location: kelas.php");
exit;
?>
