<?php
session_start();

header("Content-Type: application/json");

// Memastikan data dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);

    echo json_encode([
        "status" => "error",
        "pesan" => "Metode pengiriman tidak diizinkan."
    ]);

    exit;
}

// Mengambil data JSON dari JavaScript
$data = json_decode(file_get_contents("php://input"), true);

// Memeriksa apakah data berhasil diterima
if (!$data) {
    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "pesan" => "Data laporan tidak ditemukan."
    ]);

    exit;
}

// Mengambil dan membersihkan data
$tipe = trim($data["tipe"] ?? "");
$namaBarang = trim($data["namaBarang"] ?? "");
$kategori = trim($data["kategori"] ?? "");
$tanggal = trim($data["tanggal"] ?? "");
$lokasi = trim($data["lokasi"] ?? "");
$ciriBarang = trim($data["ciriBarang"] ?? "");
$namaPelapor = trim($data["namaPelapor"] ?? "");
$nim = trim($data["nim"] ?? "");
$kontak = trim($data["kontak"] ?? "");

// Memeriksa data wajib
if (
    $tipe === "" ||
    $namaBarang === "" ||
    $kategori === "" ||
    $tanggal === "" ||
    $lokasi === "" ||
    $ciriBarang === "" ||
    $namaPelapor === "" ||
    $nim === "" ||
    $kontak === ""
) {
    http_response_code(400);

    echo json_encode([
        "status" => "error",
        "pesan" => "Semua data laporan wajib diisi."
    ]);

    exit;
}

// Membuat data laporan
$laporanBaru = [
    "id" => uniqid(),
    "tipe" => $tipe,
    "namaBarang" => $namaBarang,
    "kategori" => $kategori,
    "tanggal" => $tanggal,
    "lokasi" => $lokasi,
    "ciriBarang" => $ciriBarang,
    "namaPelapor" => $namaPelapor,
    "nim" => $nim,
    "kontak" => $kontak,
    "status" => "Aktif"
];

// Menyimpan sementara di session PHP
if (!isset($_SESSION["daftarLaporan"])) {
    $_SESSION["daftarLaporan"] = [];
}

$_SESSION["daftarLaporan"][] = $laporanBaru;

// Mengirim respons ke JavaScript
echo json_encode([
    "status" => "success",
    "pesan" => "Laporan berhasil diterima!",
    "data" => $laporanBaru
]);
