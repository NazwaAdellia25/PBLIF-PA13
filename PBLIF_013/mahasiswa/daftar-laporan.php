
<?php
session_start();
require_once "../koneksi.php";

// Mengambil kategori dari URL
$kategori = $_GET['kategori'] ?? '';

// Menyiapkan query laporan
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

// Filter berdasarkan kategori
if ($kategori !== '') {
    $sql .= " AND kategori_barang.nama_kategori = ?";
    $types .= "s";
    $params[] = $kategori;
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

        <!-- Judul halaman -->
        <section class="judul-halaman">
            <h1>Daftar Laporan</h1>
            <p>
                Berikut adalah semua laporan barang hilang dan ditemukan
            </p>
        </section>


<!-- Filter laporan berdasarkan kategori -->
<form method="GET" action="" class="filter-bar">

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
</body>
</html>
