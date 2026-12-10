
<?php
require_once "../koneksi.php";

// Menghitung barang hilang
$queryHilang = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM laporan_barang
    WHERE tipe = 'Hilang'
");
$totalHilang = mysqli_fetch_assoc($queryHilang)['total'];

// Menghitung barang ditemukan
$queryDitemukan = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM laporan_barang
    WHERE tipe = 'Ditemukan'
");
$totalDitemukan = mysqli_fetch_assoc($queryDitemukan)['total'];

// Menghitung laporan dalam proses
$queryProses = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM laporan_barang
    WHERE status = 'Aktif'
");
$totalProses = mysqli_fetch_assoc($queryProses)['total'];

// Menghitung laporan selesai
$querySelesai = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM laporan_barang
    WHERE status IN (
        'Cocok/Ditemukan',
        'Dikembalikan',
        'Ditutup'
    )
");
$totalSelesai = mysqli_fetch_assoc($querySelesai)['total'];

// Mengambil 5 laporan terbaru
$queryTerbaru = mysqli_query($conn, "
    SELECT
        laporan_barang.*,
        kategori_barang.nama_kategori
    FROM laporan_barang
    INNER JOIN kategori_barang
        ON laporan_barang.id_kategori = kategori_barang.id_kategori
    ORDER BY laporan_barang.id_laporan DESC
    LIMIT 5
");
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="../css/dashboard.css">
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

        
<nav>
   <a href="dashboard.php" class="aktif">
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

    <a href="detail.php">
        <i class="fa-solid fa-clipboard-check"></i>
        <span>Detail</span>
    </a>
</nav>


    </aside>

    <!-- Konten utama -->
    <main class="konten">

        <!-- Navbar -->
        <header class="navbar">
            <div class="pencarian">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    type="search"
                    id="pencarian"
                    placeholder="Cari barang atau laporan...">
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

        <!-- Judul Dashboard -->
        <section class="judul-halaman">
            <h1>Dashboard</h1>

            <p>
                Beranda <span>&gt;</span> Dashboard
            </p>
        </section>

        <!-- Kartu ringkasan -->
        <section class="ringkasan">

            <div class="kartu">
                <i class="fa-regular fa-rectangle-list"></i>
                <h3>Barang Hilang</h3>
                <strong><?= $totalHilang ?></strong>
                <p>Laporan</p>
            </div>

            <div class="kartu">
                <i class="fa-regular fa-file-lines"></i>
                <h3>Barang Ditemukan</h3>
                <strong><?= $totalDitemukan ?></strong>
                <p>Laporan</p>
            </div>

            <div class="kartu">
                <i class="fa-solid fa-arrows-rotate"></i>
                <h3>Dalam Proses</h3>
                <strong><?= $totalProses ?></strong>
                <p>Laporan</p>
            </div>

            <div class="kartu">
                <i class="fa-regular fa-square-check"></i>
                <h3>Selesai</h3>
                <strong><?= $totalSelesai ?></strong>
                <p>Laporan</p>
            </div>

        </section>

        <!-- Laporan terbaru -->
        <section class="bagian-laporan">

            <div class="judul-laporan">
                <h2>Laporan Terbaru</h2>

                <a href="daftar-laporan.php">
                    Lihat Semua
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>

            <div class="tabel-container">

                <table>
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="daftarLaporan">

                        <?php if (mysqli_num_rows($queryTerbaru) > 0): ?>

                            <?php while ($laporan = mysqli_fetch_assoc($queryTerbaru)): ?>

                                <tr>
                                    <td>
                                        <?= date("d M Y", strtotime($laporan['tanggal'])) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($laporan['nama_barang']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($laporan['nama_kategori']) ?>
                                    </td>

                                    <td>
                                        <span class="status">
                                            <?= htmlspecialchars($laporan['status']) ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endwhile; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" style="text-align:center;">
                                    Belum ada laporan.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </section>

    </main>
  <script>
    const tombolAdmin = document.getElementById("tombolAdmin");
    const menuAdmin = document.getElementById("menuAdmin");

    tombolAdmin.addEventListener("click", function (e) {
      e.stopPropagation();
      menuAdmin.style.display =
        menuAdmin.style.display === "block" ? "none" : "block";
    });

    document.addEventListener("click", function () {
      menuAdmin.style.display = "none";
    });
  </script>

</body>
</html>
