<?php
session_start();

// Mencegah halaman tampil dari cache setelah logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once "../koneksi.php";

// Memeriksa hak akses admin
if (!isset($_SESSION["id_user"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Menghitung jumlah mahasiswa/pelapor
$queryTotal = mysqli_query($conn, "
    SELECT COUNT(*) AS total FROM pelapor
");
$totalPelapor = (int) mysqli_fetch_assoc($queryTotal)["total"];

// Menghitung jumlah admin
$queryAdmin = mysqli_query($conn, "
    SELECT COUNT(*) AS total
    FROM users
    WHERE role = 'admin'
");
$totalAdmin = (int) mysqli_fetch_assoc($queryAdmin)["total"];

// Menghitung seluruh pengguna
$totalPengguna = $totalPelapor + $totalAdmin;

// Mengambil data pelapor
$data = mysqli_query($conn, "
    SELECT id_pelapor, nama, nim, kontak
    FROM pelapor
    ORDER BY id_pelapor DESC
");

// Menghitung persentase pengguna
$persenPelapor = $totalPengguna > 0
    ? round(($totalPelapor / $totalPengguna) * 100)
    : 0;

$persenAdmin = $totalPengguna > 0
    ? round(($totalAdmin / $totalPengguna) * 100)
    : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Data Pengguna</title>

    <!-- CSS GLOBAL TIDAK DIUBAH -->
    <link rel="stylesheet" href="../css/pages.css">
    <link rel="stylesheet" href="../css/data-pengguna.css">
    <link rel="stylesheet" href="../css/theme-global.css">

    <!-- Font Awesome -->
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

            <a href="laporan_statistik.php">
                <i class="fa-solid fa-chart-simple"></i>
                <span>Laporan Statistik</span>
            </a>

            <a class="aktif" href="data_pengguna.php">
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
    <main class="konten">

        <!-- HEADER HALAMAN -->
        <header class="navbar header-data-pengguna">

            <div class="judul-halaman-info">
                <h1>Data Pengguna</h1>
                <p>
                    Daftar mahasiswa dan admin yang menggunakan aplikasi.
                </p>
            </div>

            <div class="header-kanan">

                <button type="button"
                        class="tombol-notifikasi"
                        title="Notifikasi">
                    <i class="fa-regular fa-bell"></i>
                </button>

                <div class="akun-admin">
                    <i class="fa-solid fa-circle-user"></i>
                    <strong>Admin</strong>
                    <span>⌄</span>
                </div>

            </div>

        </header>

        <!-- RINGKASAN PENGGUNA -->
        <section class="ringkasan">

            <article class="kartu total">
                <div class="ikon-kartu">
                    <i class="fa-solid fa-users"></i>
                </div>

                <div>
                    <strong><?= $totalPengguna ?></strong>
                    <span>Total Pengguna</span>
                    <small>Seluruh akun pengguna</small>
                </div>
            </article>

            <article class="kartu mahasiswa">
                <div class="ikon-kartu">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>

                <div>
                    <strong><?= $totalPelapor ?></strong>
                    <span>Mahasiswa/Pelapor</span>
                    <small>Pengguna yang mengirim laporan</small>
                </div>
            </article>

            <article class="kartu admin-card">
                <div class="ikon-kartu">
                    <i class="fa-solid fa-user-shield"></i>
                </div>

                <div>
                    <strong><?= $totalAdmin ?></strong>
                    <span>Admin</span>
                    <small>Pengelola aplikasi</small>
                </div>
            </article>

        </section>

        <!-- GRAFIK PENGGUNA -->
        <section class="bagian-grafik">

            <article class="panel-grafik">

                <div class="panel-judul">
                    <div>
                        <h2>Statistik Pengguna</h2>
                        <p>Perbandingan jumlah pengguna berdasarkan peran.</p>
                    </div>

                    <i class="fa-solid fa-chart-pie"></i>
                </div>

                <div class="grafik-lingkaran">
                    <canvas id="grafikPengguna"></canvas>
                </div>

                <div class="keterangan-grafik">

                    <div>
                        <span class="titik biru"></span>
                        Mahasiswa/Pelapor
                        <strong><?= $totalPelapor ?></strong>
                    </div>

                    <div>
                        <span class="titik hijau"></span>
                        Admin
                        <strong><?= $totalAdmin ?></strong>
                    </div>

                </div>

            </article>

            <article class="panel-grafik">

                <div class="panel-judul">
                    <div>
                        <h2>Persentase Pengguna</h2>
                        <p>Persentase pengguna berdasarkan peran.</p>
                    </div>

                    <i class="fa-solid fa-chart-column"></i>
                </div>

                <div class="persentase-list">

                    <div class="persentase-item">

                        <div class="persentase-info">
                            <span>Mahasiswa/Pelapor</span>
                            <strong><?= $persenPelapor ?>%</strong>
                        </div>

                        <div class="progress">
                            <div class="progress-biru"
                                 style="width: <?= $persenPelapor ?>%">
                            </div>
                        </div>

                    </div>

                    <div class="persentase-item">

                        <div class="persentase-info">
                            <span>Admin</span>
                            <strong><?= $persenAdmin ?>%</strong>
                        </div>

                        <div class="progress">
                            <div class="progress-hijau"
                                 style="width: <?= $persenAdmin ?>%">
                            </div>
                        </div>

                    </div>

                </div>

                <div class="total-grafik">
                    <span>Total seluruh pengguna</span>
                    <strong><?= $totalPengguna ?> Pengguna</strong>
                </div>

            </article>

        </section>

        <!-- TABEL PENGGUNA -->
        <section class="tabel-card">

            <div class="tabel-header">

                <div>
                    <h2>Daftar Mahasiswa/Pelapor</h2>
                    <p>
                        Informasi pengguna yang pernah mengirimkan laporan barang.
                    </p>
                </div>

                <div class="jumlah-data">
                    <i class="fa-solid fa-users"></i>
                    <?= $totalPelapor ?> Pengguna
                </div>

            </div>

            <div class="tabel-scroll">

                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>NIM/NIK</th>
                            <th>Kontak</th>
                            <th>Peran</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        $no = 1;

                        if ($data && mysqli_num_rows($data) > 0):
                            while ($u = mysqli_fetch_assoc($data)):
                        ?>

                        <tr>
                            <td><?= $no++ ?></td>

                            <td>
                                <div class="nama-pengguna">

                                    <div class="avatar">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <strong>
                                        <?= htmlspecialchars($u["nama"], ENT_QUOTES, "UTF-8") ?>
                                    </strong>

                                </div>
                            </td>

                            <td>
                                <?= htmlspecialchars($u["nim"], ENT_QUOTES, "UTF-8") ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($u["kontak"], ENT_QUOTES, "UTF-8") ?>
                            </td>

                            <td>
                                <span class="peran mahasiswa-label">
                                    <i class="fa-solid fa-user-graduate"></i>
                                    Mahasiswa
                                </span>
                            </td>
                        </tr>

                        <?php
                            endwhile;
                        else:
                        ?>

                        <tr>
                            <td colspan="5" class="kosong">
                                <i class="fa-solid fa-folder-open"></i>
                                <p>Data pengguna belum tersedia.</p>
                            </td>
                        </tr>

                        <?php endif; ?>
                    </tbody>
                </table>

            </div>

            <div class="bagian-bawah">

                <span>
                    Menampilkan <?= $totalPelapor ?> data mahasiswa/pelapor.
                </span>

                <span>
                    <i class="fa-solid fa-database"></i>
                    Data diperbarui otomatis dari database.
                </span>

            </div>

        </section>

    </main>

    <!-- JAVASCRIPT GRAFIK -->
    <script>
        const totalPelapor = <?= $totalPelapor ?>;
        const totalAdmin = <?= $totalAdmin ?>;

        const ctx = document.getElementById("grafikPengguna");

        new Chart(ctx, {
            type: "doughnut",

            data: {
                labels: ["Mahasiswa/Pelapor", "Admin"],

                datasets: [{
                    data: [totalPelapor, totalAdmin],
                    backgroundColor: ["#2875c7", "#20a477"],
                    borderWidth: 0,
                    hoverOffset: 7
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: "68%",

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        enabled: true
                    }
                }
            }
        });
    </script>

</body>
</html>
