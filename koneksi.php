<?php
$koneksi = mysqli_connect("localhost", "root", "", "bukutamu");
if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>