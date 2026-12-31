<?php
session_start();

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

require_once "../koneksi.php";

/* =====================================
   FUNGSI BANTUAN
===================================== */

// Fungsi keamanan untuk menampilkan data
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

// Fungsi memeriksa format tanggal
function validDate($date) {
    if (!is_string($date)) {
        return false;
    }

    $d = DateTime::createFromFormat("!Y-m-d", $date);

    return $d && $d->format("Y-m-d") === $date;
}

// Fungsi mengambil satu data
function ambilSatu($conn, $sql, $mulai, $akhir) {
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ss", $mulai, $akhir);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);

    mysqli_stmt_close($stmt);

    return $data ?: [];
}

// Fungsi mengambil banyak data
function ambilBanyak($conn, $sql, $mulai, $akhir) {
    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Query gagal: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "ss", $mulai, $akhir);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    $data = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $data[] = $row;
    }

    mysqli_stmt_close($stmt);

    return $data;
}

// Menghitung persentase
function persen($angka, $total) {
    return $total > 0
        ? round(($angka / $total) * 100)
        : 0;
}

// Menentukan warna status
function statusClass($status) {
    $status = strtolower((string)$status);

    if ($status === "aktif") {
        return "aktif";
    }

    if ($status === "cocok") {
        return "cocok";
    }

    if (
        $status === "dikembalikan" ||
        $status === "ditutup" ||
        $status === "selesai"
    ) {
        return "selesai";
    }

    return "netral";
}

/* =====================================
   FILTER PERIODE TANGGAL
===================================== */

$tahunIni = date("Y");

$tanggalMulai = $_GET["mulai"] ?? ($tahunIni . "-01-01");
$tanggalAkhir = $_GET["akhir"] ?? ($tahunIni . "-12-31");

if (!validDate($tanggalMulai)) {
    $tanggalMulai = $tahunIni . "-01-01";
}

if (!validDate($tanggalAkhir)) {
    $tanggalAkhir = $tahunIni . "-12-31";
}

if ($tanggalMulai > $tanggalAkhir) {
    [$tanggalMulai, $tanggalAkhir] =
        [$tanggalAkhir, $tanggalMulai];
}

/* =====================================
   STATISTIK UTAMA
===================================== */

$ringkasan = ambilSatu($conn, "
    SELECT
        COUNT(*) AS total,
        COALESCE(SUM(tipe = 'Hilang'), 0) AS hilang,
        COALESCE(SUM(tipe = 'Ditemukan'), 0) AS ditemukan,
        COALESCE(
            SUM(status IN ('Dikembalikan', 'Ditutup', 'Selesai')), 0
        ) AS selesai
    FROM laporan_barang
    WHERE DATE(tanggal) BETWEEN ? AND ?
", $tanggalMulai, $tanggalAkhir);

$totalLaporan = (int)($ringkasan["total"] ?? 0);
$totalHilang = (int)($ringkasan["hilang"] ?? 0);
$totalDitemukan = (int)($ringkasan["ditemukan"] ?? 0);
$totalSelesai = (int)($ringkasan["selesai"] ?? 0);

/* =====================================
   STATISTIK KATEGORI BARANG
===================================== */

$kategoriData = ambilBanyak($conn, "
    SELECT
        k.nama_kategori,
        COUNT(l.id_laporan) AS jumlah
    FROM kategori_barang k
    LEFT JOIN laporan_barang l
        ON k.id_kategori = l.id_kategori
        AND DATE(l.tanggal) BETWEEN ? AND ?
    GROUP BY k.id_kategori, k.nama_kategori
    HAVING jumlah > 0
    ORDER BY jumlah DESC
", $tanggalMulai, $tanggalAkhir);

/* =====================================
   STATISTIK LAPORAN BULANAN
===================================== */

$bulananData = ambilBanyak($conn, "
    SELECT
        DATE_FORMAT(tanggal, '%Y-%m') AS bulan,
        SUM(tipe = 'Hilang') AS hilang,
        SUM(tipe = 'Ditemukan') AS ditemukan
    FROM laporan_barang
    WHERE DATE(tanggal) BETWEEN ? AND ?
    GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
    ORDER BY bulan ASC
", $tanggalMulai, $tanggalAkhir);

/* =====================================
   RINGKASAN LAPORAN TERBARU
===================================== */

$laporanTerbaru = ambilBanyak($conn, "
    SELECT
        l.id_laporan,
        l.nama_barang,
        l.tipe,
        l.lokasi,
        l.status,
        l.tanggal,
        k.nama_kategori
    FROM laporan_barang l
    LEFT JOIN kategori_barang k
        ON l.id_kategori = k.id_kategori
    WHERE DATE(l.tanggal) BETWEEN ? AND ?
    ORDER BY l.tanggal DESC, l.id_laporan DESC
    LIMIT 8
", $tanggalMulai, $tanggalAkhir);

/* =====================================
   MENYIAPKAN DATA GRAFIK BULANAN
===================================== */

$bulanLabels = [];
$hilangBulanan = [];
$ditemukanBulanan = [];

foreach ($bulananData as $row) {
    $waktu = DateTime::createFromFormat("!Y-m", $row["bulan"]);

    $bulanLabels[] = $waktu
        ? $waktu->format("M Y")
        : $row["bulan"];

    $hilangBulanan[] = (int)$row["hilang"];
    $ditemukanBulanan[] = (int)$row["ditemukan"];
}

/* =====================================
   MENYIAPKAN DATA GRAFIK KATEGORI
===================================== */

$kategoriLabels = [];
$kategoriJumlah = [];

foreach ($kategoriData as $row) {
    $kategoriLabels[] = $row["nama_kategori"];
    $kategoriJumlah[] = (int)$row["jumlah"];
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laporan Statistik - Admin</title>

    <link rel="stylesheet" href="../css/pages.css">
    <link rel="stylesheet" href="../css/theme-global.css">
    <link rel="stylesheet" href="../css/laporan-statistik.css">

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">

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

    <!-- HEADER -->
    <header class="navbar statistik-navbar">

        <div class="judul-halaman">
            <h1>Laporan Statistik</h1>

            <p>
                Ringkasan dan analisis laporan barang hilang
                dan ditemukan.
            </p>
        </div>

        <div class="navbar-kanan">

            <div class="akun-admin">

                <button type="button"
                    class="tombol-admin"
                    id="tombolAdmin">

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


    <!-- FILTER PERIODE -->
    <section class="filter-periode">

        <form method="GET"
            action="laporan_statistik.php"
            class="form-periode">

            <label for="mulai">Periode:</label>

            <div class="input-tanggal">

                <i class="fa-regular fa-calendar"></i>

                <input type="date"
                    id="mulai"
                    name="mulai"
                    value="<?= e($tanggalMulai) ?>"
                    required>

            </div>

            <span class="pemisah-tanggal">sampai</span>

            <div class="input-tanggal">

                <i class="fa-regular fa-calendar"></i>

                <input type="date"
                    id="akhir"
                    name="akhir"
                    value="<?= e($tanggalAkhir) ?>"
                    required>

            </div>

            <button type="submit" class="btn-filter">
                <i class="fa-solid fa-magnifying-glass"></i>
                Filter
            </button>

            <a href="laporan_statistik.php" class="btn-reset">
                Reset
            </a>

        </form>

        <p class="keterangan-periode">
            Menampilkan data
            <?= e(date("d/m/Y", strtotime($tanggalMulai))) ?>
            –
            <?= e(date("d/m/Y", strtotime($tanggalAkhir))) ?>
        </p>

    </section>


    <!-- KARTU STATISTIK -->
    <section class="kartu-statistik">

        <a href="kelola-laporan.php"
            class="stat-card biru">

            <div class="stat-icon">
                <i class="fa-solid fa-box"></i>
            </div>

            <div class="stat-info">
                <span>Total Laporan</span>
                <strong><?= $totalLaporan ?></strong>
                <small>Seluruh laporan pada periode</small>
            </div>

        </a>


        <a href="kelola-laporan.php?tipe=Hilang"
            class="stat-card hijau">

            <div class="stat-icon">
                <i class="fa-solid fa-magnifying-glass"></i>
            </div>

            <div class="stat-info">
                <span>Barang Hilang</span>
                <strong><?= $totalHilang ?></strong>

                <small>
                    <?= persen($totalHilang, $totalLaporan) ?>%
                    dari total laporan
                </small>
            </div>

        </a>


        <a href="kelola-laporan.php?tipe=Ditemukan"
            class="stat-card ungu">

            <div class="stat-icon">
                <i class="fa-solid fa-circle-check"></i>
            </div>

            <div class="stat-info">
                <span>Barang Ditemukan</span>
                <strong><?= $totalDitemukan ?></strong>

                <small>
                    <?= persen($totalDitemukan, $totalLaporan) ?>%
                    dari total laporan
                </small>
            </div>

        </a>


        <a href="kelola-laporan.php?status=Dikembalikan"
            class="stat-card jingga">

            <div class="stat-icon">
                <i class="fa-regular fa-circle-check"></i>
            </div>

            <div class="stat-info">
                <span>Selesai</span>
                <strong><?= $totalSelesai ?></strong>

                <small>
                    <?= persen($totalSelesai, $totalLaporan) ?>%
                    dari total laporan
                </small>
            </div>

        </a>

    </section>


    <!-- GRAFIK STATISTIK -->
    <section class="stat-grid">

        <!-- GRAFIK LAPORAN -->
        <article class="panel-stat panel-bulanan">

            <div class="panel-stat-header">

                <div>
                    <h2>
                        <i class="fa-solid fa-chart-column"></i>
                        Grafik Laporan
                    </h2>

                    <p>
                        Perbandingan laporan hilang dan ditemukan.
                    </p>
                </div>

                <div class="legenda-grafik">

                    <span>
                        <i class="dot dot-biru"></i>
                        Hilang
                    </span>

                    <span>
                        <i class="dot dot-hijau"></i>
                        Ditemukan
                    </span>

                </div>

            </div>

            <div class="area-grafik">
                <canvas id="grafikBulanan"></canvas>
            </div>

        </article>


        <!-- GRAFIK KATEGORI -->
        <article class="panel-stat panel-kategori">

            <div class="panel-stat-header">

                <div>
                    <h2>
                        <i class="fa-solid fa-chart-pie"></i>
                        Distribusi Kategori Barang
                    </h2>

                    <p>
                        Persentase laporan berdasarkan kategori.
                    </p>
                </div>

            </div>

            <div class="area-grafik area-pie">
                <canvas id="grafikKategori"></canvas>
            </div>

        </article>

    </section>


    <!-- RINGKASAN LAPORAN -->
    <section class="panel-ringkasan">

        <div class="ringkasan-header">

            <div>
                <h2>
                    <i class="fa-solid fa-list"></i>
                    Ringkasan Laporan
                </h2>

                <p>
                    Daftar laporan terbaru pada periode terpilih.
                </p>
            </div>

            <a href="daftar-laporan.php">
                Lihat Semua
                <i class="fa-solid fa-chevron-right"></i>
            </a>

        </div>


        <div class="tabel-wrap">

            <table class="tabel-ringkasan">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Tipe</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (count($laporanTerbaru) > 0): ?>

                        <?php $no = 1; ?>

                        <?php foreach ($laporanTerbaru as $laporan): ?>

                            <tr>

                                <td><?= $no++ ?></td>

                                <td class="nama-barang">
                                    <?= e($laporan["nama_barang"]) ?>
                                </td>

                                <td>
                                    <?= e($laporan["nama_kategori"] ?? "-") ?>
                                </td>

                                <td>
                                    <?= e($laporan["tipe"]) ?>
                                </td>

                                <td>
                                    <?= e($laporan["lokasi"]) ?>
                                </td>

                                <td>
                                    <span class="status-badge <?= e(statusClass($laporan["status"])) ?>">
                                        <?= e($laporan["status"]) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= e(date(
                                        "d/m/Y",
                                        strtotime($laporan["tanggal"])
                                    )) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="data-kosong">
                                Belum ada laporan pada rentang tanggal ini.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer-statistik">

        <i class="fa-solid fa-chart-simple"></i>

        Statistik diperbarui berdasarkan data laporan
        dalam database.

    </footer>

</main>


<!-- DATA GRAFIK -->
<script>

// Data grafik dari PHP
const bulanLabels = <?= json_encode(
    $bulanLabels,
    JSON_HEX_TAG | JSON_HEX_APOS |
    JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const hilangBulanan = <?= json_encode($hilangBulanan) ?>;

const ditemukanBulanan = <?= json_encode($ditemukanBulanan) ?>;

const kategoriLabels = <?= json_encode(
    $kategoriLabels,
    JSON_HEX_TAG | JSON_HEX_APOS |
    JSON_HEX_QUOT | JSON_HEX_AMP
) ?>;

const kategoriJumlah = <?= json_encode($kategoriJumlah) ?>;


// GRAFIK LAPORAN BULANAN
const elemenBulanan = document.getElementById("grafikBulanan");

if (elemenBulanan) {

    new Chart(elemenBulanan, {

        type: "bar",

        data: {

            labels: bulanLabels,

            datasets: [

                {
                    label: "Hilang",
                    data: hilangBulanan,
                    backgroundColor: "#3988df",
                    borderRadius: 3
                },

                {
                    label: "Ditemukan",
                    data: ditemukanBulanan,
                    backgroundColor: "#55b98e",
                    borderRadius: 3
                }

            ]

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
                },

                x: {
                    grid: {
                        display: false
                    }
                }

            }

        }

    });

}


// GRAFIK KATEGORI BARANG
const elemenKategori = document.getElementById("grafikKategori");

if (elemenKategori) {

    new Chart(elemenKategori, {

        type: "pie",

        data: {

            labels: kategoriLabels,

            datasets: [{

                data: kategoriJumlah,

                backgroundColor: [
                    "#69a8e8",
                    "#8fd3bd",
                    "#ffbd91",
                    "#c6b3e9",
                    "#f18b9a",
                    "#83c8d1"
                ],

                borderColor: "#ffffff",
                borderWidth: 2

            }]

        },

        options: {

            responsive: true,
            maintainAspectRatio: false,

            plugins: {

                legend: {

                    position: "right",

                    labels: {
                        usePointStyle: true,
                        padding: 14,
                        boxWidth: 9
                    }

                }

            }

        }

    });

}


// MENU ADMIN
const tombolAdmin = document.getElementById("tombolAdmin");
const menuAdmin = document.getElementById("menuAdmin");

if (tombolAdmin && menuAdmin) {

    tombolAdmin.addEventListener("click", () => {
        menuAdmin.classList.toggle("show");
    });

    document.addEventListener("click", (event) => {

        if (
            !tombolAdmin.contains(event.target) &&
            !menuAdmin.contains(event.target)
        ) {
            menuAdmin.classList.remove("show");
        }

    });

}


// VALIDASI RENTANG TANGGAL
const mulaiInput = document.getElementById("mulai");
const akhirInput = document.getElementById("akhir");

if (mulaiInput && akhirInput) {

    mulaiInput.addEventListener("change", () => {
        akhirInput.min = mulaiInput.value;
    });

    akhirInput.addEventListener("change", () => {
        mulaiInput.max = akhirInput.value;
    });

}

</script>

</body>
</html>
