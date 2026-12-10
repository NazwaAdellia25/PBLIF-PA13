<?php
require_once "../koneksi.php";

// Mengambil nilai pencarian dan filter dari URL
$cari = trim($_GET['cari'] ?? '');
$jenis = $_GET['jenis'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$lokasi = trim($_GET['lokasi'] ?? '');
$status = $_GET['status'] ?? '';

// Menyiapkan query pencarian
$sql = "
    SELECT
        laporan_barang.*,
        kategori_barang.nama_kategori,
        pelapor.nama AS nama_pelapor,
        pelapor.nim,
        pelapor.kontak
    FROM laporan_barang
    INNER JOIN kategori_barang
        ON laporan_barang.id_kategori = kategori_barang.id_kategori
    INNER JOIN pelapor
        ON laporan_barang.id_pelapor = pelapor.id_pelapor
    WHERE 1=1
";

$types = "";
$params = [];

// Pencarian nama barang
if ($cari !== '') {
    $sql .= " AND laporan_barang.nama_barang LIKE ?";
    $types .= "s";
    $params[] = "%$cari%";
}

// Filter jenis barang
if (in_array($jenis, ["Hilang", "Ditemukan"])) {
    $sql .= " AND laporan_barang.tipe = ?";
    $types .= "s";
    $params[] = $jenis;
}

// Filter kategori
if ($kategori !== '') {
    $sql .= " AND kategori_barang.nama_kategori = ?";
    $types .= "s";
    $params[] = $kategori;
}

// Filter lokasi
if ($lokasi !== '') {
    $sql .= " AND laporan_barang.lokasi LIKE ?";
    $types .= "s";
    $params[] = "%$lokasi%";
}

// Filter status
if (in_array($status, ["Aktif", "Cocok/Ditemukan", "Dikembalikan", "Ditutup"])) {
    $sql .= " AND laporan_barang.status = ?";
    $types .= "s";
    $params[] = $status;
}

$sql .= " ORDER BY laporan_barang.id_laporan DESC";

// Menjalankan query
$stmt = mysqli_prepare($conn, $sql);

if (!empty($params)) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}

mysqli_stmt_execute($stmt);
$queryLaporan = mysqli_stmt_get_result($stmt);
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Laporan</title>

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
                <strong>APLIKASI TEMUAN BARANG<br>
                HILANG DI LINGKUNGAN<br>
                KAMPUS</strong>
            </p>
        </div>
        
    <nav>
    <a href="dashboard.php">
        <i class="fa-solid fa-house"></i>
        <span>Dashboard</span>
    </a>

    <a href="tambah-laporan.php">
        <i class="fa-solid fa-file-circle-plus"></i>
        <span>Tambah Laporan</span>
    </a>

    <a href="daftar-laporan.php" class="aktif">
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
        <input type="search" id="pencarian" placeholder="Cari barang atau laporan...">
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

        <!-- Judul halaman -->
        <section class="judul-halaman">
            <h1>Daftar Laporan</h1>
            <p>
                Berikut adalah semua laporan barang hilang dan ditemukan
            </p>
        </section>

        <!-- Filter laporan -->
        
<form method="GET" action="" class="filter-bar">

    <!-- Pencarian nama barang -->
    <input
        type="search"
        name="cari"
        placeholder="Cari nama barang..."
        value="<?= htmlspecialchars($cari) ?>"
    >

    <!-- Filter jenis -->
    <select name="jenis">
        <option value="">Semua jenis</option>
        <option value="Hilang" <?= $jenis == "Hilang" ? "selected" : "" ?>>
            Hilang
        </option>
        <option value="Ditemukan" <?= $jenis == "Ditemukan" ? "selected" : "" ?>>
            Ditemukan
        </option>
    </select>

    <!-- Filter kategori -->
    <select name="kategori">
        <option value="">Semua kategori</option>

        <?php
        $queryKategori = mysqli_query(
            $conn,
            "SELECT * FROM kategori_barang ORDER BY nama_kategori ASC"
        );

        while ($kategoriData = mysqli_fetch_assoc($queryKategori)):
        ?>
            <option
                value="<?= htmlspecialchars($kategoriData['nama_kategori']) ?>"
                <?= $kategori == $kategoriData['nama_kategori'] ? "selected" : "" ?>
            >
                <?= htmlspecialchars($kategoriData['nama_kategori']) ?>
            </option>
        <?php endwhile; ?>
    </select>

    <!-- Filter lokasi -->
    <input
        type="text"
        name="lokasi"
        placeholder="Cari lokasi..."
        value="<?= htmlspecialchars($lokasi) ?>"
    >

    <!-- Filter status -->
    <select name="status">
        <option value="">Semua status</option>

        <?php
        $daftarStatus = [
            "Aktif",
            "Cocok/Ditemukan",
            "Dikembalikan",
            "Ditutup"
        ];

        foreach ($daftarStatus as $pilihanStatus):
        ?>
            <option
                value="<?= htmlspecialchars($pilihanStatus) ?>"
                <?= $status == $pilihanStatus ? "selected" : "" ?>
            >
                <?= htmlspecialchars($pilihanStatus) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <button type="submit" class="btn">
        <i class="fa-solid fa-magnifying-glass"></i>
        Cari
    </button>

    <a href="daftar-laporan.php" class="btn">
        Reset
    </a>

</form>


        <!-- Tabel laporan -->
        <div class="tabel-container">

            <table id="tabelLaporan">

                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="daftarLaporan">

                    <?php if (mysqli_num_rows($queryLaporan) > 0): ?>

                        <?php while ($laporan = mysqli_fetch_assoc($queryLaporan)): ?>

                            <tr data-jenis="<?= htmlspecialchars($laporan['tipe']) ?>">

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

                                <td>
                                    <a
                                        class="btn detail-btn"
                                        href="detail.php?id=<?= $laporan['id_laporan'] ?>"
                                    >
                                        <i class="fa-regular fa-eye"></i>
                                        Detail
                                    </a>
                                </td>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="5" style="text-align:center;">
                                Belum ada laporan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </div>
    </main>
    <script src="../js/daftar-laporan.js"></script>
</body>
</html>
