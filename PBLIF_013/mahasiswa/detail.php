<?php
require_once "../koneksi.php";

// Mengambil ID laporan dari URL
$idLaporan = (int) ($_GET["id"] ?? 0);

// Halaman detail harus dibuka dari salah satu laporan yang dipilih.
if ($idLaporan <= 0) {
    header("Location: daftar-laporan.php");
    exit;
}

// Mengambil detail laporan berdasarkan ID
$query = mysqli_prepare($conn, "
    SELECT
        laporan_barang.*,
        kategori_barang.nama_kategori,
        pelapor.nama AS nama_pelapor,
        pelapor.nim,
        pelapor.kontak
    FROM laporan_barang
    INNER JOIN kategori_barang
        ON laporan_barang.id_kategori = kategori_barang.id_kategori
    INNER JOIN pelapor
        ON laporan_barang.id_pelapor = pelapor.id_pelapor
    WHERE laporan_barang.id_laporan = ?
");

mysqli_stmt_bind_param($query, "i", $idLaporan);
mysqli_stmt_execute($query);

$result = mysqli_stmt_get_result($query);
$laporan = mysqli_fetch_assoc($result);

mysqli_stmt_close($query);

// Jika laporan tidak ditemukan
if (!$laporan) {
    echo "Laporan tidak ditemukan.";
    exit;
}
?>



<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Laporan</title>

    <link rel="stylesheet" href="../css/detail.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="stylesheet" href="../css/theme-global.css">
</head>

<body>

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="logo">
            <img src="../img/logo.png" alt="Logo aplikasi">

            <p>
                <strong>APLIKASI TEMUAN BARANG<br>
                HILANG DI LINGKUNGAN<br>
                KAMPUS</strong>
            </p>
        </div>

        <!-- Menu navigasi mahasiswa -->
        
<nav>
    <a href="dashboard.php">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="tambah-laporan.php">
        <i class="fa-solid fa-file-circle-plus"></i>
        <span>Tambah Laporan</span>
    </a>

    <a href="daftar-laporan.php">
        <i class="fa-solid fa-clipboard-list"></i>
        <span>Daftar Laporan</span>
    </a>

    <a href="detail.php" class="aktif">
        <i class="fa-solid fa-clipboard-check"></i>
        <span>Detail</span>
    </a>
</nav>


    </aside>

    <!-- Bagian utama -->
    <main class="konten">

        <!-- Navbar -->
        <header class="navbar">
      <div class="pencarian">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="search" id="pencarian" placeholder="Cari barang atau laporan...">
      </div>

      <div class="navbar-kanan">
      <button type="button" class="tombol-notifikasi" id="tombolNotifikasi" title="Notifikasi">
          <i class="fa-regular fa-bell"></i>
        </button>

        <div class="akun-admin">
          <button type="button" class="tombol-admin" id="tombolAdmin">
            <i class="fa-solid fa-circle-user"></i>
            <strong>Mahasiswa</strong>
            <span>⌄</span>
          </button>

          <div class="menu-admin" id="menuAdmin">
            <a href="../logout.php">Logout</a>
          </div>
        </div>
      </div>
    </header>

        <!-- Judul halaman -->
        <h1>Detail</h1>

        <p class="breadcrumb">
            Beranda &gt; Daftar laporan &gt; Detail
        </p>

        <!-- Isi detail laporan -->
        <div class="isi-detail">

            <!-- Informasi lengkap -->
            <section class="informasi">

                <div class="judul-informasi">
                    <span>Informasi Lengkap</span>

                    <span class="jenis-barang" id="tipebarang">
                        Barang <?= htmlspecialchars($laporan['tipe']) ?>
                    </span>
                </div>

                <div class="baris">
                    <span>Nama Barang</span>
                    <span id="namaBarang">
                        <?= htmlspecialchars($laporan['nama_barang']) ?>
                    </span>
                </div>

                <div class="baris">
                    <span>Kategori</span>
                    <span id="kategoriBarang">
                        <?= htmlspecialchars($laporan['nama_kategori']) ?>
                    </span>
                </div>

                <div class="baris">
                    <span>Tanggal</span>
                    <span id="tanggalBarang">
                        <?= date("d/m/Y", strtotime($laporan['tanggal'])) ?>
                    </span>
                </div>

                <div class="baris">
                    <span>Lokasi</span>
                    <span id="lokasiBarang">
                        <?= htmlspecialchars($laporan['lokasi']) ?>
                    </span>
                </div>

                <div class="baris ciri">
                    <span>Ciri-ciri barang</span>
                    <span id="ciriBarang">
                        <?= nl2br(htmlspecialchars($laporan['ciri'])) ?>
                    </span>
                </div>

                <hr>

                <!-- Data pelapor -->
                <p class="judul-pelapor">Data Pelapor</p>

                <div class="baris">
                    <span>Nama</span>
                    <span id="namaPelapor">
                        <?= htmlspecialchars($laporan['nama_pelapor']) ?>
                    </span>
                </div>

                <div class="baris">
                    <span>NIM/NIK</span>
                    <span id="nimPelapor">
                        <?= htmlspecialchars($laporan['nim']) ?>
                    </span>
                </div>

                <div class="baris">
                    <span>Kontak</span>
                    <span id="kontakPelapor">
                        <?= htmlspecialchars($laporan['kontak']) ?>
                    </span>
                </div>

                <!-- Tombol -->
                <div class="tombol-bawah">

                    <a
                        href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $laporan['kontak']) ?>"
                        id="tombolHubungi"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        Hubungi Pelapor
                    </a>

                    <a href="daftar-laporan.php" class="tombol-kembali">
                        Kembali
                    </a>

                </div>

            </section>

            <!-- Status laporan -->
            <section class="status-laporan">

                <p>Status laporan</p>

                <div class="status-sekarang">
                    <?= htmlspecialchars($laporan['status']) ?>
                </div>

            </section>

        </div>

    </main>

</body>
</html>
