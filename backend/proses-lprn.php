<?php
// Memeriksa metode pengiriman data
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengambil data barang
    $tipe = $_POST["tipe"] ?? "";
    $namaBarang = $_POST["namaBarang"] ?? "";
    $kategori = $_POST["kategori"] ?? "";
    $tanggal = $_POST["tanggal"] ?? "";
    $lokasi = $_POST["lokasi"] ?? "";
    $ciriBarang = $_POST["ciriBarang"] ?? "";
    // Mengambil data pelapor
    $namaPelapor = $_POST["namaPelapor"] ?? "";
    $nim = $_POST["nim"] ?? "";
    $kontak = $_POST["kontak"] ?? "";
    // Menentukan status awal laporan
    $status = "Aktif";

    // Menampilkan hasil laporan
    echo "<h2>Laporan Berhasil Diterima!</h2>";
    echo "<h3>Data Barang</h3>";
    echo "Tipe: " . htmlspecialchars($tipe) . "<br>";
    echo "Nama Barang: " . htmlspecialchars($namaBarang) . "<br>";
    echo "Kategori: " . htmlspecialchars($kategori) . "<br>";
    echo "Tanggal: " . htmlspecialchars($tanggal) . "<br>";
    echo "Lokasi: " . htmlspecialchars($lokasi) . "<br>";
    echo "Ciri-ciri: " . htmlspecialchars($ciriBarang) . "<br>";
    echo "Status: " . htmlspecialchars($status) . "<br>";
    echo "<h3>Data Pelapor</h3>";
    echo "Nama: " . htmlspecialchars($namaPelapor) . "<br>";
    echo "NIM: " . htmlspecialchars($nim) . "<br>";
    echo "Kontak: " . htmlspecialchars($kontak) . "<br>";

} else {
    echo "Akses tidak diperbolehkan.";
}
?>