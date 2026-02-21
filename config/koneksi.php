<?php
$host = "localhost";
$username = "root";
$password = "";
$db = "mahasiswa";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$koneksi = new mysqli($host, $username, $password, $db);

if(!$koneksi) {
    die("Koneksi Gagal: ".mysqli_connect_error());
}
?>