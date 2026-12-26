<?php
session_start();
// Mencegah browser menampilkan halaman dari cache setelah logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

require_once "../koneksi.php";

if (!isset($_SESSION["id_user"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

// =========================================================================
// ENDPOINT AJAX UNTUK PENCARIAN LANGSUNG (LIVE SEARCH)
// =========================================================================
if (isset($_GET['ajax_search'])) {
    $keyword = trim($_GET['ajax_search']);

    if ($keyword !== "") {
        $safeKeyword = mysqli_real_escape_string($conn, $keyword);
        $sqlSearch = "
            SELECT laporan_barang.*, kategori_barang.nama_kategori, pelapor.nama AS nama_pelapor
            FROM laporan_barang
            INNER JOIN kategori_barang ON laporan_barang.id_kategori = kategori_barang.id_kategori
            INNER JOIN pelapor ON laporan_barang.id_pelapor = pelapor.id_pelapor
            WHERE laporan_barang.nama_barang LIKE '%$safeKeyword%'
               OR kategori_barang.nama_kategori LIKE '%$safeKeyword%'
               OR laporan_barang.status LIKE '%$safeKeyword%'
               OR pelapor.nama LIKE '%$safeKeyword%'
            ORDER BY laporan_barang.id_laporan DESC
            LIMIT 20
        ";
        $result = mysqli_query($conn, $sqlSearch);
    } else {
        $result = mysqli_query($conn, "
            SELECT laporan_barang.*, kategori_barang.nama_kategori, pelapor.nama AS nama_pelapor
            FROM laporan_barang
            INNER JOIN kategori_barang ON laporan_barang.id_kategori = kategori_barang.id_kategori
            INNER JOIN pelapor ON laporan_barang.id_pelapor = pelapor.id_pelapor
            ORDER BY laporan_barang.id_laporan DESC
            LIMIT 5
        ");
    }

    if ($result && mysqli_num_rows($result) > 0) {
        while ($laporan = mysqli_fetch_assoc($result)) {
            $tanggal = date("d M Y", strtotime($laporan["tanggal"]));
            $namaBarang = htmlspecialchars($laporan["nama_barang"]);
            $namaKategori = htmlspecialchars($laporan["nama_kategori"]);
            $status = htmlspecialchars($laporan["status"]);

            echo "<tr>
                    <td>{$tanggal}</td>
                    <td>{$namaBarang}</td>
                    <td>{$namaKategori}</td>
                    <td><span class='status'>{$status}</span></td>
                  </tr>";
        }
    } else {
        echo "";
    }
    exit;
}

// =========================================================================
// QUERY DATA RINGKASAN & LAPORAN TERBARU
// =========================================================================

// Menghitung jumlah laporan barang hilang
$queryHilang = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE tipe = 'Hilang'");
$totalHilang = mysqli_fetch_assoc($queryHilang)['total'];

// Menghitung jumlah laporan barang ditemukan
$queryDitemukan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE tipe = 'Ditemukan'");
$totalDitemukan = mysqli_fetch_assoc($queryDitemukan)['total'];

// Menghitung laporan yang masih dalam proses
$queryProses = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE status IN ('Aktif', 'Cocok/Ditemukan')");
$totalProses = mysqli_fetch_assoc($queryProses)['total'];

// Menghitung laporan yang selesai
$querySelesai = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE status IN ('Dikembalikan', 'Ditutup')");
$totalSelesai = mysqli_fetch_assoc($querySelesai)['total'];

// Mengambil 5 laporan terbaru
$queryLaporan = mysqli_query($conn, "
    SELECT laporan_barang.*, kategori_barang.nama_kategori, pelapor.nama AS nama_pelapor
    FROM laporan_barang
    INNER JOIN kategori_barang ON laporan_barang.id_kategori = kategori_barang.id_kategori
    INNER JOIN pelapor ON laporan_barang.id_pelapor = pelapor.id_pelapor
    ORDER BY laporan_barang.id_laporan DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="en">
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
                <strong>APLIKASI TEMUAN BARANG<br> HILANG DI LINGKUNGAN<br> KAMPUS</strong>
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
            <div class="pencarian">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="search" id="pencarian" placeholder="Cari barang atau laporan..." autocomplete="off">
            </div>
            <div class="navbar-kanan">
                <div class="akun-admin">
                    <button type="button" class="tombol-admin" id="tombolAdmin">
                        <i class="fa-solid fa-circle-user"></i>
                        <strong>Admin</strong>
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
                <h2 id="judulTabelLaporan">Laporan Terbaru</h2>
                <a href="daftar-laporan.php">
                    Lihat Semua <i class="fa-solid fa-chevron-right"></i>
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
                        <?php if (mysqli_num_rows($queryLaporan) > 0): ?>
                            <?php while ($laporan = mysqli_fetch_assoc($queryLaporan)): ?>
                                <tr>
                                    <td><?= date("d M Y", strtotime($laporan["tanggal"])) ?></td>
                                    <td><?= htmlspecialchars($laporan["nama_barang"]) ?></td>
                                    <td><?= htmlspecialchars($laporan["nama_kategori"]) ?></td>
                                    <td>
                                        <span class="status"><?= htmlspecialchars($laporan["status"]) ?></span>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" style="text-align: center;">Belum ada laporan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                <p id="pesanKosong" style="display: none; text-align: center; padding: 15px;">
                    Laporan tidak ditemukan.
                </p>
            </div>
        </section>
    </main>

        <script>
        // 1. Dropdown Menu Admin
        const tombolAdmin = document.getElementById("tombolAdmin");
        const menuAdmin = document.getElementById("menuAdmin");

        tombolAdmin.addEventListener("click", function (e) {
            e.stopPropagation();
            menuAdmin.style.display = menuAdmin.style.display === "block" ? "none" : "block";
        });

        document.addEventListener("click", function () {
            menuAdmin.style.display = "none";
        });

        // 2. Live Search Barang / Laporan
        const inputPencarian = document.getElementById("pencarian");
        const tbodyLaporan = document.getElementById("daftarLaporan");
        const pesanKosong = document.getElementById("pesanKosong");
        const judulTabel = document.getElementById("judulTabelLaporan");
        let timerPencarian;

        if (inputPencarian) {
            inputPencarian.addEventListener("input", function () {
                clearTimeout(timerPencarian);
                const keyword = this.value.trim();

                timerPencarian = setTimeout(() => {
                    const urlTujuan = `${window.location.pathname}?ajax_search=${encodeURIComponent(keyword)}`;

                    fetch(urlTujuan)
                        .then(response => {
                            if (!response.ok) {
                                throw new Error("Gagal terhubung ke server: " + response.status);
                            }
                            return response.text();
                        })
                        .then(html => {
                            if (judulTabel) {
                                judulTabel.textContent = keyword !== "" ? "Hasil Pencarian" : "Laporan Terbaru";
                            }

                            if (html.trim() === "") {
                                tbodyLaporan.innerHTML = "";
                                if (pesanKosong) pesanKosong.style.display = "block";
                            } else {
                                if (pesanKosong) pesanKosong.style.display = "none";
                                tbodyLaporan.innerHTML = html;
                            }
                        })
                        .catch(error => console.error("Error pencarian:", error));
                }, 300);
            });
        }
    </script>
</body>
</html>

