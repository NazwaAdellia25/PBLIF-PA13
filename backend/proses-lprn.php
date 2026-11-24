<?php
// Memeriksa apakah data dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Mengambil data laporan
    $tipe = $_POST["tipe"];
    $namaBarang = $_POST["namaBarang"];
    $kategori = $_POST["kategori"];
    $tanggal = $_POST["tanggal"];
    $lokasi = $_POST["lokasi"];
    $ciriBarang = $_POST["ciriBarang"];

    // Mengambil data pelapor
    $namaPelapor = $_POST["namaPelapor"];
    $nim = $_POST["nim"];
    $kontak = $_POST["kontak"];

    // Menampilkan hasil laporan
    echo "<h2>Laporan Berhasil Diterima!</h2>";

    echo "<h3>Data Barang</h3>";
    echo "Tipe laporan: " . htmlspecialchars($tipe) . "<br>";
    echo "Nama barang: " . htmlspecialchars($namaBarang) . "<br>";
    echo "Kategori: " . htmlspecialchars($kategori) . "<br>";
    echo "Tanggal: " . htmlspecialchars($tanggal) . "<br>";
    echo "Lokasi: " . htmlspecialchars($lokasi) . "<br>";
    echo "Ciri-ciri: " . htmlspecialchars($ciriBarang) . "<br>";

    echo "<h3>Data Pelapor</h3>";
    echo "Nama: " . htmlspecialchars($namaPelapor) . "<br>";
    echo "NIM: " . htmlspecialchars($nim) . "<br>";
    echo "Kontak: " . htmlspecialchars($kontak) . "<br>";

} else {
    echo "Akses tidak diperbolehkan.";
}

?>
