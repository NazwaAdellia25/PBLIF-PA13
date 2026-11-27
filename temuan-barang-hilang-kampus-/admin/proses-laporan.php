
<?php
session_start();
require_once "../config/koneksi.php";

// Memastikan pengguna sudah login sebagai admin
if (
    !isset($_SESSION["id_user"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: ../auth/login.php");
    exit;
}

// Hanya menerima permintaan POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: kelola-laporan.php");
    exit;
}

$aksi = $_POST["aksi"] ?? "";

// Proses tambah dan edit laporan
if ($aksi === "tambah" || $aksi === "edit") {

    $idLaporan = $_POST["id_laporan"] ?? "";
    $namaBarang = trim($_POST["nama_barang"] ?? "");
    $tipe = $_POST["tipe"] ?? "";
    $idKategori = $_POST["id_kategori"] ?? "";
    $lokasi = trim($_POST["lokasi"] ?? "");
    $namaPelapor = trim($_POST["nama_pelapor"] ?? "");
    $nim = trim($_POST["nim"] ?? "");
    $kontak = trim($_POST["kontak"] ?? "");
    $tanggal = $_POST["tanggal"] ?? "";
    $ciri = trim($_POST["ciri"] ?? "");
    $status = $_POST["status"] ?? "Aktif";

    $statusValid = [
        "Aktif",
        "Cocok/Ditemukan",
        "Dikembalikan",
        "Ditutup"
    ];

    if (
        $namaBarang === "" ||
        !in_array($tipe, ["Hilang", "Ditemukan"], true) ||
        !ctype_digit((string)$idKategori) ||
        $lokasi === "" ||
        $namaPelapor === "" ||
        $nim === "" ||
        $kontak === "" ||
        $tanggal === "" ||
        $ciri === "" ||
        !in_array($status, $statusValid, true)
    ) {
        die("Data belum lengkap atau tidak valid.");
    }

    // Memulai transaksi database
    mysqli_begin_transaction($conn);

    try {

        // Mencari pelapor berdasarkan NIM
        $stmtPelapor = mysqli_prepare(
            $conn,
            "SELECT id_pelapor FROM pelapor WHERE nim = ?"
        );

        mysqli_stmt_bind_param($stmtPelapor, "s", $nim);
        mysqli_stmt_execute($stmtPelapor);

        $hasilPelapor = mysqli_stmt_get_result($stmtPelapor);
        $dataPelapor = mysqli_fetch_assoc($hasilPelapor);

        if ($dataPelapor) {

            $idPelapor = $dataPelapor["id_pelapor"];

            // Memperbarui data pelapor
            $updatePelapor = mysqli_prepare(
                $conn,
                "UPDATE pelapor SET nama = ?, kontak = ?
                 WHERE id_pelapor = ?"
            );

            mysqli_stmt_bind_param(
                $updatePelapor,
                "ssi",
                $namaPelapor,
                $kontak,
                $idPelapor
            );

            mysqli_stmt_execute($updatePelapor);

        } else {

            // Menambahkan pelapor baru
            $insertPelapor = mysqli_prepare(
                $conn,
                "INSERT INTO pelapor (nama, nim, kontak)
                 VALUES (?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $insertPelapor,
                "sss",
                $namaPelapor,
                $nim,
                $kontak
            );

            mysqli_stmt_execute($insertPelapor);
            $idPelapor = mysqli_insert_id($conn);
        }

        if ($aksi === "tambah") {

            $query = mysqli_prepare(
                $conn,
                "INSERT INTO laporan_barang
                (id_kategori, id_pelapor, tipe, nama_barang,
                 tanggal, lokasi, ciri, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $query,
                "iissssss",
                $idKategori,
                $idPelapor,
                $tipe,
                $namaBarang,
                $tanggal,
                $lokasi,
                $ciri,
                $status
            );

        } else {

            if (!ctype_digit((string)$idLaporan)) {
                throw new Exception("ID laporan tidak valid.");
            }

            $query = mysqli_prepare(
                $conn,
                "UPDATE laporan_barang SET
                    id_kategori = ?,
                    id_pelapor = ?,
                    tipe = ?,
                    nama_barang = ?,
                    tanggal = ?,
                    lokasi = ?,
                    ciri = ?,
                    status = ?
                 WHERE id_laporan = ?"
            );

            mysqli_stmt_bind_param(
                $query,
                "iissssssi",
                $idKategori,
                $idPelapor,
                $tipe,
                $namaBarang,
                $tanggal,
                $lokasi,
                $ciri,
                $status,
                $idLaporan
            );
        }

        mysqli_stmt_execute($query);

        mysqli_commit($conn);

        header("Location: kelola-laporan.php?pesan=berhasil");
        exit;

    } catch (Throwable $e) {

        mysqli_rollback($conn);
        die("Gagal menyimpan laporan: " . $e->getMessage());
    }
}

// Proses hapus laporan
elseif ($aksi === "hapus") {

    $idLaporan = $_POST["id_laporan"] ?? "";

    if (!ctype_digit((string)$idLaporan)) {
        die("ID laporan tidak valid.");
    }

    $hapus = mysqli_prepare(
        $conn,
        "DELETE FROM laporan_barang WHERE id_laporan = ?"
    );

    mysqli_stmt_bind_param($hapus, "i", $idLaporan);

    if (mysqli_stmt_execute($hapus)) {
        header("Location: kelola-laporan.php?pesan=terhapus");
        exit;
    }

    die("Gagal menghapus laporan: " . mysqli_error($conn));
}

else {
    header("Location: kelola-laporan.php");
    exit;
}
