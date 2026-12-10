
<?php
session_start();

// Mencegah halaman tampil dari cache setelah logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

// Koneksi database
require_once "../koneksi.php";

// Memeriksa hak akses admin
if (!isset($_SESSION["id_user"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Fungsi untuk menghitung jumlah data
function totalData($conn, $sql) {
    $hasil = mysqli_query($conn, $sql);

    if (!$hasil) {
        die("Query gagal: " . mysqli_error($conn));
    }

    $data = mysqli_fetch_assoc($hasil);

    return (int) $data["total"];
}

// Menghitung ringkasan laporan
$totalLaporan = totalData($conn, "SELECT COUNT(*) AS total FROM laporan_barang");

$totalHilang = totalData($conn, "
    SELECT COUNT(*) AS total
    FROM laporan_barang
    WHERE tipe = 'Hilang'
");

$totalDitemukan = totalData($conn, "
    SELECT COUNT(*) AS total
    FROM laporan_barang
    WHERE tipe = 'Ditemukan'
");

$totalDikembalikan = totalData($conn, "
    SELECT COUNT(*) AS total
    FROM laporan_barang
    WHERE status = 'Dikembalikan'
");

// Statistik berdasarkan kategori
$kategori = mysqli_query($conn, "
    SELECT k.nama_kategori, COUNT(l.id_laporan) AS jumlah
    FROM kategori_barang k
    LEFT JOIN laporan_barang l
        ON k.id_kategori = l.id_kategori
    GROUP BY k.id_kategori, k.nama_kategori
    ORDER BY jumlah DESC
");

// Statistik berdasarkan status
$status = mysqli_query($conn, "
    SELECT status, COUNT(*) AS jumlah
    FROM laporan_barang
    GROUP BY status
    ORDER BY jumlah DESC
");

// Statistik laporan bulanan
$bulanan = mysqli_query($conn, "
    SELECT DATE_FORMAT(tanggal, '%Y-%m') AS bulan, COUNT(*) AS jumlah
    FROM laporan_barang
    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
    GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
    ORDER BY bulan
");

// Lima barang yang paling sering dilaporkan
$teratas = mysqli_query($conn, "
    SELECT nama_barang, COUNT(*) AS jumlah
    FROM laporan_barang
    GROUP BY nama_barang
    ORDER BY jumlah DESC
    LIMIT 5
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Statistik</title>
    <link rel="stylesheet" href="../css/pages.css">
    <link rel="stylesheet" href="../css/laporan-statistik.css">
    <link rel="stylesheet" href="../css/theme-global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>
<body>

    <aside class="sidebar">
        <div class="logo">
            <img src="../img/logo.png" alt="Logo aplikasi">
            <p><strong>APLIKASI TEMUAN BARANG<br>HILANG DI LINGKUNGAN<br>KAMPUS</strong></p>
        </div>
        <nav>
            <a href="dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
            <a href="daftar-laporan.php"><i class="fa-solid fa-clipboard-list"></i><span>Daftar Laporan</span></a>
            <a href="kelola-laporan.php"><i class="fa-solid fa-file-pen"></i><span>Kelola Laporan</span></a>
            <a href="kategori-barang.php"><i class="fa-solid fa-tags"></i><span>Kategori Barang</span></a>
            <a class="aktif" href="laporan_statistik.php"><i class="fa-solid fa-chart-simple"></i><span>Laporan Statistik</span></a>
            <a href="data_pengguna.php"><i class="fa-solid fa-users"></i><span>Data Pengguna</span></a>
            <a href="kelola_barang.php"><i class="fa-solid fa-cube"></i><span>Kelola Barang</span></a>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
        </nav>
    </aside>

    <main class="konten">
        <header class="navbar">
            <div class="pencarian">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input id="cariStatistik" type="search" placeholder="Cari laporan...">
            </div>
            <div class="navbar-kanan">
                <strong>Admin</strong>
            </div>
        </header>

        <section class="judul-statistik">
            <div>
                <h1>Laporan Statistik</h1>
                <p>Ringkasan dan analisis data laporan barang di kampus.</p>
            </div>
        </section>

        <section class="kartu-statistik">
            <article class="stat-card biru">
                <div>
                    <strong><?= $totalLaporan ?></strong>
                    <span>Total Laporan</span>
                </div>
            </article>
            <article class="stat-card hijau">
                <div>
                    <strong><?= $totalHilang ?></strong>
                    <span>Barang Hilang</span>
                </div>
            </article>
            <article class="stat-card jingga">
                <div>
                    <strong><?= $totalDitemukan ?></strong>
                    <span>Barang Ditemukan</span>
                </div>
            </article>
            <article class="stat-card ungu">
                <div>
                    <strong><?= $totalDikembalikan ?></strong>
                    <span>Barang Dikembalikan</span>
                </div>
            </article>
        </section>

        <section class="stat-grid">
            <article class="panel-stat">
                <h2>Grafik Laporan Bulanan</h2>
                <table>
                    <tr>
                        <th>Bulan</th>
                        <th>Jumlah</th>
                    </tr>
                    <?php while ($b = mysqli_fetch_assoc($bulanan)): ?>
                        <tr>
                            <td><?= htmlspecialchars($b["bulan"]) ?></td>
                            <td><?= (int)$b["jumlah"] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </article>

            <article class="panel-stat">
                <h2>Statistik Kategori Barang</h2>
                <table>
                    <tr>
                        <th>Kategori</th>
                        <th>Jumlah</th>
                    </tr>
                    <?php while ($k = mysqli_fetch_assoc($kategori)): ?>
                        <tr>
                            <td><?= htmlspecialchars($k["nama_kategori"]) ?></td>
                            <td><?= (int)$k["jumlah"] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </article>

            <article class="panel-stat">
                <h2>Status Laporan</h2>
                <table>
                    <tr>
                        <th>Status</th>
                        <th>Jumlah</th>
                    </tr>
                    <?php while ($s = mysqli_fetch_assoc($status)): ?>
                        <tr>
                            <td><?= htmlspecialchars($s["status"]) ?></td>
                            <td><?= (int)$s["jumlah"] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </article>

            <article class="panel-stat">
                <h2>Barang Paling Sering Dilaporkan</h2>
                <table>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Jumlah</th>
                    </tr>
                    <?php while ($t = mysqli_fetch_assoc($teratas)): ?>
                        <tr>
                            <td><?= htmlspecialchars($t["nama_barang"]) ?></td>
                            <td><?= (int)$t["jumlah"] ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </article>
        </section>
    </main>

</body>
</html>
