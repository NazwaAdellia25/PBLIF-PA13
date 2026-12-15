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

// Fungsi menghitung jumlah data
function totalData($conn, $sql) {
    $hasil = mysqli_query($conn, $sql);

    if (!$hasil) {
        die("Query gagal: " . mysqli_error($conn));
    }

    $data = mysqli_fetch_assoc($hasil);
    return (int) $data["total"];
}

// Menghitung ringkasan laporan
$totalLaporan = totalData(
    $conn,
    "SELECT COUNT(*) AS total FROM laporan_barang"
);

$totalHilang = totalData(
    $conn,
    "SELECT COUNT(*) AS total FROM laporan_barang WHERE tipe = 'Hilang'"
);

$totalDitemukan = totalData(
    $conn,
    "SELECT COUNT(*) AS total FROM laporan_barang WHERE tipe = 'Ditemukan'"
);

$totalDikembalikan = totalData(
    $conn,
    "SELECT COUNT(*) AS total FROM laporan_barang WHERE status = 'Dikembalikan'"
);

// Statistik kategori barang
$kategori = mysqli_query($conn, "
    SELECT
        k.nama_kategori,
        COUNT(l.id_laporan) AS jumlah
    FROM kategori_barang k
    LEFT JOIN laporan_barang l
        ON k.id_kategori = l.id_kategori
    GROUP BY k.id_kategori, k.nama_kategori
    ORDER BY jumlah DESC
");

// Statistik berdasarkan status
$status = mysqli_query($conn, "
    SELECT
        status,
        COUNT(*) AS jumlah
    FROM laporan_barang
    GROUP BY status
    ORDER BY jumlah DESC
");

// Statistik laporan bulanan
$bulanan = mysqli_query($conn, "
    SELECT
        DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
        COUNT(*) AS jumlah
    FROM laporan_barang
    WHERE tanggal >= DATE_SUB(CURDATE(), INTERVAL 11 MONTH)
    GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
    ORDER BY bulan
");

// Lima barang paling sering dilaporkan
$teratas = mysqli_query($conn, "
    SELECT
        nama_barang,
        COUNT(*) AS jumlah
    FROM laporan_barang
    GROUP BY nama_barang
    ORDER BY jumlah DESC
    LIMIT 5
");

// Memeriksa hasil query
if (!$kategori || !$status || !$bulanan || !$teratas) {
    die("Gagal mengambil data statistik: " . mysqli_error($conn));
}

// Menyiapkan data grafik kategori
$kategoriLabels = [];
$kategoriData = [];

while ($k = mysqli_fetch_assoc($kategori)) {
    $kategoriLabels[] = $k["nama_kategori"];
    $kategoriData[] = (int) $k["jumlah"];
}

// Menyiapkan data grafik status
$statusLabels = [];
$statusData = [];

while ($s = mysqli_fetch_assoc($status)) {
    $statusLabels[] = $s["status"];
    $statusData[] = (int) $s["jumlah"];
}

// Menyiapkan data grafik bulanan
$bulanLabels = [];
$bulanData = [];

while ($b = mysqli_fetch_assoc($bulanan)) {
    $bulanLabels[] = $b["bulan"];
    $bulanData[] = (int) $b["jumlah"];
}

// Menyiapkan data barang teratas
$barangTeratas = [];

while ($t = mysqli_fetch_assoc($teratas)) {
    $barangTeratas[] = $t;
}

// Fungsi keamanan output
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Statistik - Admin</title>

    <link rel="stylesheet" href="../css/pages.css">
    <link rel="stylesheet" href="../css/laporan-statistik.css">
    <link rel="stylesheet" href="../css/theme-global.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">

            <img src="../img/logo.png" alt="Logo aplikasi">

            <p>
                <strong>
                    APLIKASI TEMUAN BARANG<br>
                    HILANG DI LINGKUNGAN<br>
                    KAMPUS
                </strong>
            </p>

        </div>

        <nav>

            <a href="dashboard.php">
                <i class="fa-solid fa-house"></i>
                <span>Dashboard</span>
            </a>

            <a href="daftar-laporan.php">
                <i class="fa-solid fa-clipboard-list"></i>
                <span>Daftar Laporan</span>
            </a>

            <a href="kelola-laporan.php">
                <i class="fa-solid fa-file-pen"></i>
                <span>Kelola Laporan</span>
            </a>

            <a href="kategori-barang.php">
                <i class="fa-solid fa-tags"></i>
                <span>Kategori Barang</span>
            </a>

            <a class="aktif" href="laporan_statistik.php">
                <i class="fa-solid fa-chart-simple"></i>
                <span>Laporan Statistik</span>
            </a>

            <a href="data_pengguna.php">
                <i class="fa-solid fa-users"></i>
                <span>Data Pengguna</span>
            </a>

            <a href="../logout.php">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>Logout</span>
            </a>

        </nav>

    </aside>


    <!-- KONTEN UTAMA -->
    <main class="konten statistik-konten">


        <!-- HEADER BARU -->
        <header class="navbar statistik-navbar">

            <!-- JUDUL HALAMAN -->
            <div class="judul-halaman">

                <h1>Laporan Statistik</h1>

                <p>
                    Ringkasan dan analisis laporan barang hilang
                    dan ditemukan yang masuk ke sistem.
                </p>

            </div>


            <!-- BAGIAN KANAN -->
            <div class="navbar-kanan">

                <!-- NOTIFIKASI -->
                <button
                    type="button"
                    class="tombol-notifikasi"
                    title="Notifikasi">

                    <i class="fa-regular fa-bell"></i>

                </button>


                <!-- AKUN ADMIN -->
                <div class="akun-admin">

                    <button
                        type="button"
                        class="tombol-admin"
                        id="tombolAdmin">

                        <i class="fa-solid fa-circle-user"></i>

                        <strong>Admin</strong>

                        <span>⌄</span>

                    </button>

                    <div class="menu-admin" id="menuAdmin">

                        <a href="../logout.php">
                            Logout
                        </a>

                    </div>

                </div>

            </div>

        </header>



        <!-- KARTU STATISTIK -->
        <section class="kartu-statistik">


            <!-- TOTAL LAPORAN -->
            <a href="kelola-laporan.php"
                class="stat-card biru"
                aria-label="Lihat semua laporan">

                <div class="stat-icon">
                    <i class="fa-solid fa-clipboard-list"></i>
                </div>

                <div class="stat-info">

                    <strong><?= $totalLaporan ?></strong>

                    <span>Total Laporan</span>

                    <small>
                        Lihat semua laporan
                        <i class="fa-solid fa-arrow-right"></i>
                    </small>

                </div>

            </a>



            <!-- BARANG HILANG -->
            <a href="kelola-laporan.php?tipe=Hilang"
                class="stat-card merah"
                aria-label="Lihat laporan barang hilang">

                <div class="stat-icon">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>

                <div class="stat-info">

                    <strong><?= $totalHilang ?></strong>

                    <span>Barang Hilang</span>

                    <small>
                        Lihat laporan
                        <i class="fa-solid fa-arrow-right"></i>
                    </small>

                </div>

            </a>



            <!-- BARANG DITEMUKAN -->
            <a href="kelola-laporan.php?tipe=Ditemukan"
                class="stat-card hijau"
                aria-label="Lihat laporan barang ditemukan">

                <div class="stat-icon">
                    <i class="fa-solid fa-box-open"></i>
                </div>

                <div class="stat-info">

                    <strong><?= $totalDitemukan ?></strong>

                    <span>Barang Ditemukan</span>

                    <small>
                        Lihat laporan
                        <i class="fa-solid fa-arrow-right"></i>
                    </small>

                </div>

            </a>



            <!-- BARANG DIKEMBALIKAN -->
            <a href="kelola-laporan.php?status=Dikembalikan"
                class="stat-card ungu"
                aria-label="Lihat laporan barang dikembalikan">

                <div class="stat-icon">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div class="stat-info">

                    <strong><?= $totalDikembalikan ?></strong>

                    <span>Barang Dikembalikan</span>

                    <small>
                        Lihat laporan
                        <i class="fa-solid fa-arrow-right"></i>
                    </small>

                </div>

            </a>

        </section>




        <!-- GRAFIK STATISTIK -->
        <section class="stat-grid">


            <!-- GRAFIK BULANAN -->
            <article class="panel-stat panel-grafik-bulanan">

                <div class="panel-stat-header">

                    <div>

                        <h2>Grafik Laporan Bulanan</h2>

                        <p>Jumlah laporan berdasarkan bulan.</p>

                    </div>

                    <span class="ikon-panel biru-panel">
                        <i class="fa-solid fa-chart-line"></i>
                    </span>

                </div>

                <div class="area-grafik">

                    <canvas id="grafikBulanan"></canvas>

                </div>

            </article>



            <!-- GRAFIK KATEGORI -->
            <article class="panel-stat">

                <div class="panel-stat-header">

                    <div>

                        <h2>Statistik Kategori Barang</h2>

                        <p>Perbandingan kategori barang.</p>

                    </div>

                    <span class="ikon-panel hijau-panel">
                        <i class="fa-solid fa-chart-pie"></i>
                    </span>

                </div>

                <div class="area-grafik area-donat">

                    <canvas id="grafikKategori"></canvas>

                </div>

            </article>



            <!-- GRAFIK STATUS -->
            <article class="panel-stat">

                <div class="panel-stat-header">

                    <div>

                        <h2>Status Laporan</h2>

                        <p>Ringkasan status setiap laporan.</p>

                    </div>

                    <span class="ikon-panel ungu-panel">
                        <i class="fa-solid fa-chart-column"></i>
                    </span>

                </div>

                <div class="area-grafik">

                    <canvas id="grafikStatus"></canvas>

                </div>

            </article>



            <!-- BARANG TERATAS -->
            <article class="panel-stat">

                <div class="panel-stat-header">

                    <div>

                        <h2>Barang Paling Sering Dilaporkan</h2>

                        <p>Lima barang dengan jumlah laporan terbanyak.</p>

                    </div>

                    <span class="ikon-panel jingga-panel">
                        <i class="fa-solid fa-ranking-star"></i>
                    </span>

                </div>


                <div class="tabel-statistik-wrap">

                    <table class="tabel-statistik">

                        <thead>

                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                            </tr>

                        </thead>


                        <tbody>

                            <?php if (count($barangTeratas) > 0): ?>

                                <?php $no = 1; ?>

                                <?php foreach ($barangTeratas as $t): ?>

                                    <tr>

                                        <td><?= $no++ ?></td>

                                        <td>
                                            <?= e($t["nama_barang"]) ?>
                                        </td>

                                        <td>

                                            <span class="jumlah-badge">
                                                <?= (int)$t["jumlah"] ?>
                                            </span>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <tr>

                                    <td colspan="3" class="data-kosong">
                                        Belum ada data barang.
                                    </td>

                                </tr>

                            <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </article>

        </section>




        <!-- STATISTIK PENGGUNA -->
        <section class="grafik-card">

            <div class="grafik-header">

                <h2>Statistik Pengguna</h2>

                <p>
                    Perbandingan jumlah mahasiswa/pelapor dan admin.
                </p>

            </div>

            <div class="grafik-area">

                <canvas id="grafikPengguna"></canvas>

            </div>

        </section>




        <!-- FOOTER -->
        <footer class="footer-statistik">

            <span>

                <i class="fa-solid fa-chart-simple"></i>

                Statistik diperbarui berdasarkan data laporan
                dalam database.

            </span>

        </footer>


    </main>



    <!-- DATA GRAFIK DARI PHP -->
    <script>

        const bulanLabels = <?= json_encode(
            $bulanLabels,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        ) ?>;

        const bulanData = <?= json_encode($bulanData) ?>;


        const kategoriLabels = <?= json_encode(
            $kategoriLabels,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        ) ?>;

        const kategoriData = <?= json_encode($kategoriData) ?>;


        const statusLabels = <?= json_encode(
            $statusLabels,
            JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
        ) ?>;

        const statusData = <?= json_encode($statusData) ?>;



        // GRAFIK LAPORAN BULANAN
        new Chart(document.getElementById("grafikBulanan"), {

            type: "line",

            data: {

                labels: bulanLabels,

                datasets: [{

                    label: "Jumlah Laporan",

                    data: bulanData,

                    borderColor: "#3978d5",

                    backgroundColor: "rgba(57, 120, 213, 0.12)",

                    fill: true,

                    tension: 0.4,

                    borderWidth: 3,

                    pointRadius: 4,

                    pointBackgroundColor: "#3978d5"

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    }

                },

                scales: {

                    y: {

                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        }

                    }

                }

            }

        });




        // GRAFIK KATEGORI BARANG
        new Chart(document.getElementById("grafikKategori"), {

            type: "doughnut",

            data: {

                labels: kategoriLabels,

                datasets: [{

                    data: kategoriData,

                    backgroundColor: [

                        "#3978d5",
                        "#39b98a",
                        "#f2a541",
                        "#9065d8",
                        "#e66b75",
                        "#55b9c9",
                        "#8295ad"

                    ],

                    borderWidth: 2,

                    borderColor: "#ffffff"

                }]

            },

            options: {

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {

                        position: "bottom",

                        labels: {

                            usePointStyle: true,

                            padding: 15

                        }

                    }

                },

                cutout: "65%"

            }

        });




        // GRAFIK STATUS LAPORAN
        new Chart(document.getElementById("grafikStatus"), {

            type: "bar",

            data: {

                labels: statusLabels,

                datasets: [{

                    label: "Jumlah Laporan",

                    data: statusData,

                    backgroundColor: [

                        "#3978d5",
                        "#39b98a",
                        "#f2a541",
                        "#9065d8"

                    ],

                    borderRadius: 7,

                    borderSkipped: false

                }]

            },

            options: {

                indexAxis: "y",

                responsive: true,

                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    }

                },

                scales: {

                    x: {

                        beginAtZero: true,

                        ticks: {
                            precision: 0
                        }

                    }

                }

            }

        });

    </script>


</body>
</html>
