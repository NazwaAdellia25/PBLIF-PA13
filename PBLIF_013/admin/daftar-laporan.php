<?php
session_start();

// Mencegah browser menampilkan halaman dari cache setelah logout
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=1", false);
header("Pragma: no-cache");

require_once "../koneksi.php";

// Memeriksa session admin
if (!isset($_SESSION["id_user"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../login.php");
    exit;
}

// Mengambil kategori dari URL
$kategori = $_GET["kategori"] ?? "";

// Menyiapkan query laporan
$sql = "SELECT lb.id_laporan, lb.nama_barang, lb.tipe, lb.tanggal,
               lb.lokasi, lb.status, kb.nama_kategori,
               p.nama AS nama_pelapor, p.nim
        FROM laporan_barang lb
        INNER JOIN kategori_barang kb ON lb.id_kategori = kb.id_kategori
        INNER JOIN pelapor p ON lb.id_pelapor = p.id_pelapor
        WHERE 1=1";

$types = "";
$params = [];

// Filter berdasarkan kategori
if ($kategori !== "" && ctype_digit((string)$kategori)) {
    $sql .= " AND lb.id_kategori = ?";
    $types .= "i";
    $params[] = (int)$kategori;
}

$sql .= " ORDER BY lb.id_laporan DESC";

// Menjalankan query laporan
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    error_log("Query daftar laporan gagal: " . mysqli_error($conn));
    http_response_code(500);
    exit("Terjadi kesalahan saat memuat daftar laporan.");
}

// Menghubungkan parameter query
if (!empty($params)) {
    $bind = [$types];

    foreach ($params as $key => &$value) {
        $bind[] = &$value;
    }

    call_user_func_array([$stmt, "bind_param"], $bind);
    unset($value);
}

mysqli_stmt_execute($stmt);
$laporanResult = mysqli_stmt_get_result($stmt);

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

    <title>Daftar Laporan - Admin</title>

    <link rel="stylesheet" href="../css/pages.css">
    <link rel="stylesheet" href="../css/theme-global.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>

<body>

<!-- Sidebar -->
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

    <!-- Menu navigasi -->
    <nav>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
            <a class="aktif" href="daftar-laporan.php"><i class="fa-solid fa-clipboard-list"></i><span>Daftar Laporan</span></a>
            <a href="kelola-laporan.php"><i class="fa-solid fa-file-pen"></i><span>Kelola Laporan</span></a>
            <a href="kategori-barang.php"><i class="fa-solid fa-tags"></i><span>Kategori Barang</span></a>
            <a href="laporan_statistik.php"><i class="fa-solid fa-chart-simple"></i><span>Laporan Statistik</span></a>
            <a href="data_pengguna.php"><i class="fa-solid fa-users"></i><span>Data Pengguna</span></a>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
    </nav>

</aside>

<!-- Konten utama -->
<main class="konten">

    <!-- Header dan judul halaman -->
    <header class="navbar admin-header">

        <!-- Judul di sebelah kiri -->
        <section class="judul-halaman admin-page-heading">

            <h1>Daftar Laporan</h1>

            <p>
                Seluruh laporan barang hilang dan ditemukan yang masuk ke sistem.
            </p>

        </section>

        <!-- Notifikasi dan akun admin di sebelah kanan -->
        <div class="navbar-kanan">

            <button
                type="button"
                class="tombol-notifikasi"
                id="tombolNotifikasi"
                title="Notifikasi"
            >
                <i class="fa-regular fa-bell"></i>
            </button>

            <div class="akun-admin">

                <button
                    type="button"
                    class="tombol-admin"
                    id="tombolAdmin"
                >
                    <i class="fa-solid fa-circle-user"></i>

                    <strong>Admin</strong>

                    <span>⌄</span>
                </button>

                <!-- Menu akun admin -->
                <div class="menu-admin" id="menuAdmin">
                    <a href="../logout.php">Logout</a>
                </div>

            </div>

        </div>

    </header>

    <!-- Filter laporan berdasarkan kategori -->
    <form method="GET" action="" class="filter-bar">

        <select name="kategori">

            <option value="">Semua kategori</option>

            <?php
            $queryKategori = mysqli_query(
                $conn,
                "SELECT id_kategori, nama_kategori
                 FROM kategori_barang
                 ORDER BY nama_kategori ASC"
            );

            if ($queryKategori):
                while ($kategoriData = mysqli_fetch_assoc($queryKategori)):
            ?>

                <option
                    value="<?= e($kategoriData['id_kategori']) ?>"
                    <?= (string)$kategori === (string)$kategoriData['id_kategori'] ? "selected" : "" ?>
                >
                    <?= e($kategoriData['nama_kategori']) ?>
                </option>

            <?php
                endwhile;
            endif;
            ?>

        </select>

        <button type="submit" class="btn">

            <i class="fa-solid fa-magnifying-glass"></i>
            Cari

        </button>

        <a href="daftar-laporan.php" class="btn">
            Reset
        </a>

    </form>

    <!-- Tabel daftar laporan -->
    <div class="tabel-container">

        <table id="tabelLaporan">

            <thead>

                <tr>
                    <th>Tanggal</th>
                    <th>Nama Barang</th>
                    <th>Jenis</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>

            </thead>

            <tbody id="daftarLaporan">

                <?php if ($laporanResult && mysqli_num_rows($laporanResult) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($laporanResult)): ?>

                        <tr>

                            <td>
                                <?= e(date("d M Y", strtotime($row["tanggal"]))) ?>
                            </td>

                            <td>
                                <?= e($row["nama_barang"]) ?>
                            </td>

                            <td>
                                <?= e($row["tipe"]) ?>
                            </td>

                            <td>
                                <?= e($row["nama_kategori"]) ?>
                            </td>

                            <td>
                                <?= e($row["lokasi"]) ?>
                            </td>

                            <td>
                                <?= e($row["nama_pelapor"]) ?>
                                <br>
                                <small>
                                    <?= e($row["nim"]) ?>
                                </small>
                            </td>

                            <td>
                                <span class="status">
                                    <?= e($row["status"] ?? "Aktif") ?>
                                </span>
                            </td>

                            <td>

                                <a
                                    class="btn detail-btn"
                                    href="kelola-laporan.php"
                                >
                                    <i class="fa-regular fa-eye"></i>
                                    Kelola
                                </a>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="8" style="text-align:center;">
                            Belum ada laporan yang sesuai dengan kategori.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</main>

<!-- JavaScript -->
<script src="../js/daftar-laporan.js"></script>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
