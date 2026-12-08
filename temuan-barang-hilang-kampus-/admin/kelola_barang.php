<?php
session_start();
require_once "../config/koneksi.php";

if (!isset($_SESSION["id_user"]) || ($_SESSION["role"] ?? "") !== "admin") {
    header("Location: ../auth/login.php");
    exit;
}

$kategori = (int)($_GET["kategori"] ?? 0);
$tipe = $_GET["tipe"] ?? "";

$sql = "SELECT l.id_laporan, l.nama_barang, l.tipe, l.lokasi, l.tanggal, l.status, k.nama_kategori 
        FROM laporan_barang l 
        INNER JOIN kategori_barang k ON l.id_kategori = k.id_kategori 
        WHERE 1=1";

$types = "";
$params = [];

if ($kategori > 0) {
    $sql .= " AND l.id_kategori = ?";
    $types .= "i";
    $params[] = $kategori;
}

if (in_array($tipe, ["Hilang", "Ditemukan"], true)) {
    $sql .= " AND l.tipe = ?";
    $types .= "s";
    $params[] = $tipe;
}

$sql .= " ORDER BY l.id_laporan DESC";

$stmt = mysqli_prepare($conn, $sql);
if ($types !== "") {
    $args = [$types];
    foreach ($params as $i => &$v) {
        $args[] = &$v;
    }
    call_user_func_array([$stmt, "bind_param"], $args);
}
mysqli_stmt_execute($stmt);
$data = mysqli_stmt_get_result($stmt);

$total = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang"))["total"];
$hilang = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE tipe='Hilang'"))["total"];
$ditemukan = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE tipe='Ditemukan'"))["total"];
$kembali = (int)mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE status='Dikembalikan'"))["total"];
$kategoris = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori_barang ORDER BY nama_kategori");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Barang</title>
    <link rel="stylesheet" href="../src/assets/css/pages.css">
    <link rel="stylesheet" href="../src/assets/css/kelola-barang.css">
    <link rel="stylesheet" href="../src/assets/css/theme-global.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
</head>
<body>

    <aside class="sidebar">
        <div class="logo">
            <img src="../src/assets/img/logo.png" alt="Logo aplikasi">
            <p><strong>APLIKASI TEMUAN BARANG<br>HILANG DI LINGKUNGAN<br>KAMPUS</strong></p>
        </div>
        <nav>
            <a href="dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
            <a href="daftar-laporan.php"><i class="fa-solid fa-clipboard-list"></i><span>Daftar Laporan</span></a>
            <a href="kelola-laporan.php"><i class="fa-solid fa-file-pen"></i><span>Kelola Laporan</span></a>
            <a href="kategori-barang.php"><i class="fa-solid fa-tags"></i><span>Kategori Barang</span></a>
            <a class="aktif" href="kelola-barang.php"><i class="fa-solid fa-cube"></i><span>Kelola Barang</span></a>
            <a href="data-pengguna.php"><i class="fa-solid fa-users"></i><span>Data Pengguna</span></a>
            <a href="laporan-statistik.php"><i class="fa-solid fa-chart-simple"></i><span>Laporan Statistik</span></a>
            <a href="../auth/logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
        </nav>
    </aside>

    <main class="konten">
        <header class="navbar">
            <div class="pencarian">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input id="pencarianGlobal" type="search" placeholder="Cari barang...">
            </div>
            <div class="navbar-kanan">
                <strong>Admin</strong>
            </div>
        </header>

        <section class="judul-halaman">
            <h1>Kelola Barang</h1>
            <p>Data barang berasal dari laporan kehilangan dan penemuan.</p>
        </section>

        <section class="statistik-barang">
            <article class="stat-card">
                <strong><?= $total ?></strong>
                <p>Total Barang</p>
            </article>
            <article class="stat-card">
                <strong><?= $ditemukan ?></strong>
                <p>Barang Ditemukan</p>
            </article>
            <article class="stat-card">
                <strong><?= $hilang ?></strong>
                <p>Barang Hilang</p>
            </article>
            <article class="stat-card">
                <strong><?= $kembali ?></strong>
                <p>Sudah Dikembalikan</p>
            </article>
        </section>

        <form method="GET" class="toolbar-bar">
            <input type="search" name="cari" placeholder="Cari barang (gunakan daftar laporan untuk pencarian lengkap)">
            <select name="kategori">
                <option value="0">Semua Kategori</option>
                <?php while ($k = mysqli_fetch_assoc($kategoris)): ?>
                    <option value="<?= (int)$k["id_kategori"] ?>" <?= $kategori === (int)$k["id_kategori"] ? "selected" : "" ?>>
                        <?= htmlspecialchars($k["nama_kategori"]) ?>
                    </option>
                <?php endwhile; ?>
            </select>
            <select name="tipe">
                <option value="">Semua Tipe</option>
                <option value="Hilang" <?= $tipe === "Hilang" ? "selected" : "" ?>>Hilang</option>
                <option value="Ditemukan" <?= $tipe === "Ditemukan" ? "selected" : "" ?>>Ditemukan</option>
            </select>
            <button type="submit">Filter</button>
        </form>

        <section class="tabel-barang-wrap">
            <table class="tabel-barang">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    if (mysqli_num_rows($data) > 0):
                        while ($b = mysqli_fetch_assoc($data)):
                    ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($b["nama_barang"]) ?></td>
                                <td><?= htmlspecialchars($b["nama_kategori"]) ?></td>
                                <td><?= htmlspecialchars($b["lokasi"]) ?></td>
                                <td><?= date("d-m-Y", strtotime($b["tanggal"])) ?></td>
                                <td><?= htmlspecialchars($b["tipe"]) ?></td>
                                <td><?= htmlspecialchars($b["status"]) ?></td>
                                <td><a href="kelola-laporan.php">Kelola</a></td>
                            </tr>
                    <?php
                        endwhile;
                    else:
                    ?>
                        <tr>
                            <td colspan="8">Belum ada data barang.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>

</body>
</html>
