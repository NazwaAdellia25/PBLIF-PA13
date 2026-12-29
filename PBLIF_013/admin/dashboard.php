<?php
session_start();
require_once "../koneksi.php";

$cari = trim($_GET['cari'] ?? '');

// Menghitung barang hilang
$queryHilang = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM laporan_barang
    WHERE tipe = 'Hilang'
");
$totalHilang = mysqli_fetch_assoc($queryHilang)['total'];

// Menghitung barang yang sudah ditemukan
$queryDitemukan = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM laporan_barang
    WHERE status = 'Cocok/Ditemukan'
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

// Mengambil laporan (5 terbaru jika tidak mencari; semua yang cocok jika sedang mencari)
if ($cari !== '') {
    $stmtTerbaru = mysqli_prepare($conn, "
        SELECT
            laporan_barang.*,
            kategori_barang.nama_kategori
        FROM laporan_barang
        LEFT JOIN kategori_barang
            ON laporan_barang.id_kategori = kategori_barang.id_kategori
        WHERE
            laporan_barang.nama_barang LIKE ?
            OR kategori_barang.nama_kategori LIKE ?
            OR laporan_barang.lokasi LIKE ?
            OR laporan_barang.tipe LIKE ?
            OR laporan_barang.status LIKE ?
        ORDER BY laporan_barang.id_laporan DESC
    ");
    $like = "%" . $cari . "%";
    mysqli_stmt_bind_param($stmtTerbaru, "sssss", $like, $like, $like, $like, $like);
    mysqli_stmt_execute($stmtTerbaru);
    $queryTerbaru = mysqli_stmt_get_result($stmtTerbaru);
} else {
    $queryTerbaru = mysqli_query($conn, "
        SELECT
            laporan_barang.*,
            kategori_barang.nama_kategori
        FROM laporan_barang
        LEFT JOIN kategori_barang
            ON laporan_barang.id_kategori = kategori_barang.id_kategori
        ORDER BY laporan_barang.id_laporan DESC
    ");
}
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
                <strong> APLIKASI TEMUAN BARANG<br>
                HILANG DI LINGKUNGAN<br>
                KAMPUS </strong>
            </p>
        </div>

        
 <nav>
            <a class="aktif" href="dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
            <a href="daftar-laporan.php"><i class="fa-solid fa-clipboard-list"></i><span>Daftar Laporan</span></a>
            <a href="kelola-laporan.php"><i class="fa-solid fa-file-pen"></i><span>Kelola Laporan</span></a>
            <a href="kategori-barang.php"><i class="fa-solid fa-tags"></i><span>Kategori Barang</span></a>
            <a href="laporan_statistik.php"><i class="fa-solid fa-chart-simple"></i><span>Laporan Statistik</span></a>
            <a href="data_pengguna.php"><i class="fa-solid fa-users"></i><span>Data Pengguna</span></a>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
        </nav>
    </aside>

    <!-- Konten utama -->
    <main class="konten">

        <!-- Navbar -->
        <header class="navbar">
            <form action="dashboard.php" method="GET" class="pencarian">
    <i class="fa-solid fa-magnifying-glass"></i>
    <input
        type="search"
        name="cari"
        id="pencarian"
        placeholder="Cari nama, kategori, lokasi, tipe, atau status..."
        value="<?= htmlspecialchars($cari) ?>">
</form>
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

        <!-- Laporan terbaru / hasil pencarian -->
        <section class="bagian-laporan">

            <div class="judul-laporan">
                <h2><?= $cari !== '' ? 'Hasil Pencarian: "' . htmlspecialchars($cari) . '"' : 'Laporan Terbaru' ?></h2>

                <?php if ($cari !== ''): ?>
                    <a href="dashboard.php">Reset</a>
                <?php else: ?>
                    <a href="daftar-laporan.php">
                        Lihat Semua
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                <?php endif; ?>
            </div>

            <div class="tabel-container">
                <table>
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Tipe</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody id="daftarLaporan">
                        <?php if (mysqli_num_rows($queryTerbaru) > 0): ?>
                            <?php while ($laporan = mysqli_fetch_assoc($queryTerbaru)): ?>
                                <tr>
                                    <td><?= htmlspecialchars($laporan['nama_barang']) ?></td>
                                    <td><?= htmlspecialchars($laporan['nama_kategori'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($laporan['lokasi'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($laporan['tipe'] ?? '-') ?></td>
                                    <td>
                                        <span class="status">
                                            <?= htmlspecialchars($laporan['status']) ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align:center;">
                                    <?= $cari !== '' ? 'Data tidak ditemukan.' : 'Belum ada laporan.' ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
    <script src="../js/dashboard.js"></script>
</body>
</html>
