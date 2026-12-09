<?php
$user = "localhost";
$username = "root";
$password = "";
$database = "temuan_barang";

// Membuat koneksi ke MySQL
$conn = mysqli_connect(
    $user,
    $username,
    $password,
    $database
);

// Memeriksa koneksi
if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
