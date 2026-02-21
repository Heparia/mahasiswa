<?php
require_once("../config/koneksi.php");

$nim = $_GET['nim'] ?? null;

if ($nim) {

    mysqli_query($koneksi,"DELETE FROM mahasiswa WHERE nim='$nim'");

}

header("Location: ../admin.php");
exit;
?>
<!-- Kode ini digunakan untuk menghapus data mahasiswa dari database berdasarkan NIM yang dikirim melalui URL (method GET), lalu setelah itu diarahkan kembali ke halaman admin.php. -->