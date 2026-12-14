<?php

include "koneksi.php";

$nama_a = $_POST["nama"] ?? "";
$email_a = $_POST["email"] ?? "";
$pesan_a = $_POST["pesan"] ?? "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nama_b = trim($nama_a);
    $email_b = trim($email_a);
    $pesan_b = trim($pesan_a);

    $query = mysqli_prepare($koneksi,
        "INSERT INTO tamu (nama, email, pesan)
         VALUES (?, ?, ?)"
    );

    mysqli_stmt_bind_param($query, "sss",
        $nama_b, $email_b, $pesan_b
    );

    if (mysqli_stmt_execute($query)) {
        header("Location: tambah_data.php");
        exit;
    } else {
        echo "Data gagal disimpan!";
    }
}
?>