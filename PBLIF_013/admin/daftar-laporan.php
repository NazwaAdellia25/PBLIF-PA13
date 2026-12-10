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


$cari = trim($_GET["cari"] ?? "");
$tipe = $_GET["tipe"] ?? "";
$kategori = $_GET["kategori"] ?? "";
$lokasi = trim($_GET["lokasi"] ?? "");
$status = $_GET["status"] ?? "";

$sql = "SELECT lb.id_laporan, lb.nama_barang, lb.tipe, lb.tanggal,
               lb.lokasi, lb.status, kb.nama_kategori,
               p.nama AS nama_pelapor, p.nim
        FROM laporan_barang lb
        INNER JOIN kategori_barang kb ON lb.id_kategori = kb.id_kategori
        INNER JOIN pelapor p ON lb.id_pelapor = p.id_pelapor
        WHERE 1=1";
$types = "";
$params = [];

if ($cari !== "") {
    $sql .= " AND (lb.nama_barang LIKE ? OR p.nama LIKE ? OR p.nim LIKE ?)";
    $keyword = "%" . $cari . "%";
    $types .= "sss";
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
}
if (in_array($tipe, ["Hilang", "Ditemukan"], true)) {
    $sql .= " AND lb.tipe = ?";
    $types .= "s";
    $params[] = $tipe;
}
if ($kategori !== "" && ctype_digit((string)$kategori)) {
    $sql .= " AND lb.id_kategori = ?";
    $types .= "i";
    $params[] = (int)$kategori;
}
if ($lokasi !== "") {
    $sql .= " AND lb.lokasi LIKE ?";
    $types .= "s";
    $params[] = "%" . $lokasi . "%";
}
$statusValid = ["Aktif", "Cocok/Ditemukan", "Dikembalikan", "Ditutup"];
if (in_array($status, $statusValid, true)) {
    $sql .= " AND lb.status = ?";
    $types .= "s";
    $params[] = $status;
}
$sql .= " ORDER BY lb.id_laporan DESC";

$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    error_log("Query daftar laporan gagal: " . mysqli_error($conn));
    http_response_code(500);
    exit("Terjadi kesalahan saat memuat daftar laporan.");
}
if ($params) {
    $bind = [$types];
    foreach ($params as $key => &$value) {
        $bind[] = &$value;
    }
    call_user_func_array([$stmt, "bind_param"], $bind);
    unset($value);
}
mysqli_stmt_execute($stmt);
$laporanResult = mysqli_stmt_get_result($stmt);
$kategoriResult = mysqli_query($conn, "SELECT id_kategori, nama_kategori FROM kategori_barang ORDER BY nama_kategori ASC");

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
<aside class="sidebar">
    <div class="logo">
        <img src="../img/logo.png" alt="Logo aplikasi">
        <p><strong>APLIKASI TEMUAN BARANG<br>HILANG DI LINGKUNGAN<br>KAMPUS</strong></p>
    </div>
    <nav>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
            <a class="aktif" href="daftar-laporan.php"><i class="fa-solid fa-clipboard-list"></i><span>Daftar Laporan</span></a>
            <a href="kelola-laporan.php"><i class="fa-solid fa-file-pen"></i><span>Kelola Laporan</span></a>
            <a href="kategori-barang.php"><i class="fa-solid fa-tags"></i><span>Kategori Barang</span></a>
            <a href="laporan_statistik.php"><i class="fa-solid fa-file-pen"></i><span>Laporan Statistik</span></a>
            <a href="data_pengguna.php"><i class="fa-solid fa-users"></i><span>Data Pengguna</span></a>
            <a href="kelola_barang.php"><i class="fa-solid fa-cube"></i><span>Kelola Barang</span></a>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
    </nav>
</aside>
<main class="konten">
    <header class="navbar">

      <div class="pencarian">
        <i class="fa-solid fa-magnifying-glass"></i>

        <input
          type="search"
          id="pencarian"
          placeholder="Cari barang atau laporan..."
        >
      </div>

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

          <div class="menu-admin" id="menuAdmin">
            <a href="../logout.php">Logout</a>
          </div>
        </div>
      </div>
    </header>
    <section class="judul-halaman">
        <h1>Daftar Laporan</h1>
        <p>Seluruh laporan barang hilang dan ditemukan yang masuk ke sistem.</p>
    </section>
    <form method="GET" class="filter-bar">
        <input type="search" name="cari" placeholder="Cari barang / pelapor / NIM..." value="<?= e($cari) ?>">
        <select name="tipe">
            <option value="">Semua jenis</option>
            <option value="Hilang" <?= $tipe === "Hilang" ? "selected" : "" ?>>Hilang</option>
            <option value="Ditemukan" <?= $tipe === "Ditemukan" ? "selected" : "" ?>>Ditemukan</option>
        </select>
        <select name="kategori">
            <option value="">Semua kategori</option>
            <?php if ($kategoriResult): while ($kat = mysqli_fetch_assoc($kategoriResult)): ?>
                <option value="<?= e($kat['id_kategori']) ?>" <?= (string)$kategori === (string)$kat['id_kategori'] ? "selected" : "" ?>><?= e($kat['nama_kategori']) ?></option>
            <?php endwhile; endif; ?>
        </select>
        <input type="text" name="lokasi" placeholder="Cari lokasi..." value="<?= e($lokasi) ?>">
        <select name="status">
            <option value="">Semua status</option>
            <?php foreach ($statusValid as $pilihan): ?>
                <option value="<?= e($pilihan) ?>" <?= $status === $pilihan ? "selected" : "" ?>><?= e($pilihan) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn"><i class="fa-solid fa-magnifying-glass"></i> Cari</button>
        <a href="daftar-laporan.php" class="btn">Reset</a>
    </form>
    <div class="tabel-container">
        <table>
            <thead><tr><th>Tanggal</th><th>Nama Barang</th><th>Jenis</th><th>Kategori</th><th>Lokasi</th><th>Pelapor</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            <?php if ($laporanResult && mysqli_num_rows($laporanResult) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($laporanResult)): ?>
                <tr>
                    <td><?= e(date("d M Y", strtotime($row["tanggal"]))) ?></td>
                    <td><?= e($row["nama_barang"]) ?></td>
                    <td><?= e($row["tipe"]) ?></td>
                    <td><?= e($row["nama_kategori"]) ?></td>
                    <td><?= e($row["lokasi"]) ?></td>
                    <td><?= e($row["nama_pelapor"]) ?><br><small><?= e($row["nim"]) ?></small></td>
                    <td><span class="status"><?= e($row["status"] ?? "Aktif") ?></span></td>
                    <td><a class="btn detail-btn" href="kelola-laporan.php"><i class="fa-regular fa-eye"></i> Kelola</a></td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="8" style="text-align:center;">Belum ada laporan yang sesuai dengan pencarian.</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
<script src="../js/daftar-laporan.js"></script>
</body>
</html>
<?php mysqli_stmt_close($stmt); ?>
