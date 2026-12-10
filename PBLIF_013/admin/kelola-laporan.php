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


// Mengambil filter dari URL
$cari = trim($_GET["cari"] ?? "");
$kategoriFilter = $_GET["kategori"] ?? "";
$lokasiFilter = trim($_GET["lokasi"] ?? "");
$tipeFilter = $_GET["tipe"] ?? "";
$statusFilter = $_GET["status"] ?? "";
$tanggalFilter = $_GET["tanggal"] ?? "";

// Query dasar laporan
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

// Pencarian nama barang, lokasi, dan pelapor
if ($cari !== "") {
    $sql .= "
        AND (
            laporan_barang.nama_barang LIKE ?
            OR laporan_barang.lokasi LIKE ?
            OR pelapor.nama LIKE ?
        )
    ";

    $keyword = "%" . $cari . "%";
    $types .= "sss";
    $params[] = $keyword;
    $params[] = $keyword;
    $params[] = $keyword;
}

// Filter kategori
if ($kategoriFilter !== "" && ctype_digit((string)$kategoriFilter)) {
    $sql .= " AND laporan_barang.id_kategori = ?";
    $types .= "i";
    $params[] = (int)$kategoriFilter;
}

// Filter lokasi
if ($lokasiFilter !== "") {
    $sql .= " AND laporan_barang.lokasi LIKE ?";
    $types .= "s";
    $params[] = "%" . $lokasiFilter . "%";
}

// Filter tipe
if (in_array($tipeFilter, ["Hilang", "Ditemukan"], true)) {
    $sql .= " AND laporan_barang.tipe = ?";
    $types .= "s";
    $params[] = $tipeFilter;
}

// Filter status
$statusValid = [
    "Aktif",
    "Cocok/Ditemukan",
    "Dikembalikan",
    "Ditutup"
];

if (in_array($statusFilter, $statusValid, true)) {
    $sql .= " AND laporan_barang.status = ?";
    $types .= "s";
    $params[] = $statusFilter;
}

// Filter tanggal
if (
    preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggalFilter) &&
    strtotime($tanggalFilter) !== false
) {
    $sql .= " AND laporan_barang.tanggal = ?";
    $types .= "s";
    $params[] = $tanggalFilter;
}

$sql .= " ORDER BY laporan_barang.id_laporan DESC";

// Menjalankan query
$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Gagal menyiapkan query: " . mysqli_error($conn));
}

if (!empty($params)) {
    $bindParams = [$types];

    foreach ($params as $key => &$value) {
        $bindParams[] = &$value;
    }

    call_user_func_array(
        [$stmt, "bind_param"],
        $bindParams
    );
}

mysqli_stmt_execute($stmt);
$queryLaporan = mysqli_stmt_get_result($stmt);

if (!$queryLaporan) {
    die("Gagal mengambil data laporan.");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Laporan</title>

    <link rel="stylesheet" href="../css/pages.css">
    <link rel="stylesheet" href="../css/kelola-laporan.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="stylesheet" href="../css/theme-global.css">
</head>

<body>

<!-- SIDEBAR ADMIN -->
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

        <a href="kelola-laporan.php" class="aktif">
            <i class="fa-solid fa-border-all"></i>
            <span>Kelola Laporan</span>
        </a>
 
        <a href="kategori-barang.php">
            <i class="fa-solid fa-tags"></i>
            <span>Kategori Barang</span>
        </a>

        <a href="kelola_barang.php"><i class="fa-solid fa-cube"></i><span>Kelola Barang</span></a>
        <a href="data_pengguna.php"><i class="fa-solid fa-users"></i><span>Data Pengguna</span></a>
        <a href="laporan_statistik.php"><i class="fa-solid fa-chart-simple"></i><span>Laporan Statistik</span></a>
        <a href="../logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Logout</span>
        </a>
    </nav>
</aside>

<!-- KONTEN UTAMA -->
<main class="konten kelola-laporan-konten">

    <header class="navbar">
        <label class="pencarian pencarian-laporan">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
                id="pencarianGlobal"
                type="search"
                placeholder="Cari laporan, barang, atau pengguna...">
        </label>

        <div class="navbar-kanan">
            <button
                type="button"
                class="tombol-notifikasi"
                id="tombolNotifikasi"
                title="Notifikasi">
                <i class="fa-regular fa-bell"></i>
            </button>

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

    <!-- JUDUL HALAMAN -->
    <section class="judul-halaman judul-kelola-laporan">
        <div class="ikon-laporan">
            <i class="fa-regular fa-file-lines"></i>
        </div>

        <div>
            <h1>Kelola Laporan</h1>
            <p>Kelola laporan barang hilang dan ditemukan di lingkungan kampus.</p>
        </div>
    </section>

    <!-- PANEL LAPORAN -->
    <section class="panel-laporan">

        <div class="laporan-toolbar-atas">
            <span></span>

            <button
                type="button"
                id="tambahLaporan"
                class="btn-tambah-laporan">
                <i class="fa-solid fa-plus"></i>
                Tambah Laporan
            </button>
        </div>

        <!-- FILTER -->
        <div class="filter-laporan">

            <label class="cari-laporan">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input
                    id="cariLaporan"
                    type="search"
                    placeholder="Cari nama barang, lokasi, atau pelapor..."
                    value="<?= htmlspecialchars($cari) ?>">
            </label>

            <select id="filterTipe" aria-label="Filter tipe">
                <option value="">Semua Tipe</option>
                <option value="Hilang" <?= $tipeFilter === "Hilang" ? "selected" : "" ?>>
                    Hilang
                </option>
                <option value="Ditemukan" <?= $tipeFilter === "Ditemukan" ? "selected" : "" ?>>
                    Ditemukan
                </option>
            </select>

            <select id="filterKategori" aria-label="Filter kategori">
                <option value="">Semua Kategori</option>

                <?php
                $daftarKategori = mysqli_query(
                    $conn,
                    "SELECT * FROM kategori_barang ORDER BY nama_kategori ASC"
                );

                while ($k = mysqli_fetch_assoc($daftarKategori)):
                ?>
                    <option
                        value="<?= $k['id_kategori'] ?>"
                        <?= (string)$kategoriFilter === (string)$k['id_kategori'] ? "selected" : "" ?>>
                        <?= htmlspecialchars($k['nama_kategori']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <input
                type="search"
                id="filterLokasi"
                placeholder="Filter lokasi"
                value="<?= htmlspecialchars($lokasiFilter) ?>">

            <select id="filterStatus" aria-label="Filter status">
                <option value="">Semua Status</option>

                <?php foreach ($statusValid as $s): ?>
                    <option
                        value="<?= htmlspecialchars($s) ?>"
                        <?= $statusFilter === $s ? "selected" : "" ?>>
                        <?= htmlspecialchars($s) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label class="tanggal-filter">
                <i class="fa-regular fa-calendar-days"></i>
                <input
                    id="filterTanggal"
                    type="date"
                    value="<?= htmlspecialchars($tanggalFilter) ?>"
                    aria-label="Pilih tanggal">
            </label>

        </div>

        <!-- TABEL LAPORAN -->
        <div class="tabel-laporan-wrap">
            <table class="tabel-kelola-laporan">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Tipe</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="daftarKelolaLaporan">

                    <?php if (mysqli_num_rows($queryLaporan) > 0): ?>
                        <?php $no = 1; ?>

                        <?php while ($laporan = mysqli_fetch_assoc($queryLaporan)): ?>

                            <tr>
                                <td><?= $no++ ?></td>

                                <td>
                                    <?= date("d/m/Y", strtotime($laporan['tanggal'])) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($laporan['tipe']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($laporan['nama_barang']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($laporan['nama_kategori']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($laporan['lokasi']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($laporan['nama_pelapor']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($laporan['status']) ?>
                                </td>

                                <td class="aksi-tabel-laporan">

                                    <!-- EDIT -->
                                    <button
                                        type="button"
                                        class="btn-edit-laporan"
                                        title="Edit laporan"
                                        aria-label="Edit laporan"
                                        data-id="<?= $laporan['id_laporan'] ?>"
                                        data-nama="<?= htmlspecialchars($laporan['nama_barang'], ENT_QUOTES) ?>"
                                        data-tipe="<?= htmlspecialchars($laporan['tipe'], ENT_QUOTES) ?>"
                                        data-kategori="<?= $laporan['id_kategori'] ?>"
                                        data-lokasi="<?= htmlspecialchars($laporan['lokasi'], ENT_QUOTES) ?>"
                                        data-pelapor="<?= htmlspecialchars($laporan['nama_pelapor'], ENT_QUOTES) ?>"
                                        data-nim="<?= htmlspecialchars($laporan['nim'], ENT_QUOTES) ?>"
                                        data-kontak="<?= htmlspecialchars($laporan['kontak'], ENT_QUOTES) ?>"
                                        data-tanggal="<?= htmlspecialchars($laporan['tanggal'], ENT_QUOTES) ?>"
                                        data-ciri="<?= htmlspecialchars($laporan['ciri'], ENT_QUOTES) ?>"
                                        data-status="<?= htmlspecialchars($laporan['status'], ENT_QUOTES) ?>">

                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>

                                    <!-- HAPUS -->
                                    <form
                                        method="POST"
                                        action="proses-laporan.php"
                                        onsubmit="return confirm('Yakin ingin menghapus laporan ini?');">

                                        <input type="hidden" name="aksi" value="hapus">

                                        <input
                                            type="hidden"
                                            name="id_laporan"
                                            value="<?= $laporan['id_laporan'] ?>">

                                        <button
                                            type="submit"
                                            class="btn-hapus-laporan"
                                            title="Hapus laporan"
                                            aria-label="Hapus laporan">

                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" style="text-align:center;">
                                Belum ada laporan.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>
        </div>

        <footer class="footer-laporan">
            <span id="infoLaporan">
                Menampilkan <?= mysqli_num_rows($queryLaporan) ?> laporan
            </span>

            <div class="pagination-laporan" id="paginationLaporan"></div>
        </footer>

    </section>
</main>

<!-- MODAL TAMBAH DAN EDIT LAPORAN -->
<div class="modal-laporan" id="modalLaporan" hidden>

    <div
        class="modal-laporan-box"
        role="dialog"
        aria-modal="true"
        aria-labelledby="judulModalLaporan">

        <header>
            <h2 id="judulModalLaporan">Tambah Laporan</h2>

            <button
                type="button"
                id="tutupModalLaporan"
                aria-label="Tutup">
                &times;
            </button>
        </header>

        <form
            id="formLaporan"
            method="POST"
            action="proses-laporan.php">

            <input type="hidden" name="aksi" id="aksiLaporan" value="tambah">
            <input type="hidden" name="id_laporan" id="idLaporan">

            <label>Nama Barang
                <input
                    type="text"
                    name="nama_barang"
                    id="namaLaporan"
                    required
                    maxlength="100"
                    placeholder="Contoh: iPhone 13">
            </label>

            <label>Tipe Laporan
                <select name="tipe" id="tipeLaporan" required>
                    <option value="">Pilih Tipe</option>
                    <option value="Hilang">Hilang</option>
                    <option value="Ditemukan">Ditemukan</option>
                </select>
            </label>

            <label>Kategori
                <select name="id_kategori" id="kategoriLaporan" required>
                    <option value="">Pilih Kategori</option>

                    <?php
                    $kategori = mysqli_query(
                        $conn,
                        "SELECT * FROM kategori_barang ORDER BY nama_kategori ASC"
                    );

                    while ($k = mysqli_fetch_assoc($kategori)):
                    ?>
                        <option value="<?= $k['id_kategori'] ?>">
                            <?= htmlspecialchars($k['nama_kategori']) ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </label>

            <label>Lokasi
                <input
                    type="text"
                    name="lokasi"
                    id="lokasiLaporan"
                    required
                    placeholder="Contoh: Gedung A, Lantai 2">
            </label>

            <label>Nama Pelapor
                <input
                    type="text"
                    name="nama_pelapor"
                    id="pelaporLaporan"
                    required
                    placeholder="Nama pelapor">
            </label>

            <label>NIM
                <input
                    type="text"
                    name="nim"
                    id="nimLaporan"
                    required
                    placeholder="NIM pelapor">
            </label>

            <label>Kontak
                <input
                    type="text"
                    name="kontak"
                    id="kontakLaporan"
                    required
                    placeholder="Kontak pelapor">
            </label>

            <label>Tanggal
                <input
                    type="date"
                    name="tanggal"
                    id="tanggalLaporan"
                    required>
            </label>

            <label>Ciri-ciri Barang
                <textarea
                    name="ciri"
                    id="ciriLaporan"
                    required
                    placeholder="Jelaskan ciri-ciri barang"></textarea>
            </label>

            <label>Status
                <select name="status" id="statusLaporan" required>
                    <option value="Aktif">Aktif</option>
                    <option value="Cocok/Ditemukan">Cocok/Ditemukan</option>
                    <option value="Dikembalikan">Dikembalikan</option>
                    <option value="Ditutup">Ditutup</option>
                </select>
            </label>

            <div class="aksi-modal-laporan">
                <button type="button" id="batalModalLaporan">
                    Batal
                </button>

                <button type="submit">
                    Simpan Laporan
                </button>
            </div>

        </form>
    </div>
</div>

<script src="../js/kelola-laporan.js"></script>

</body>
</html>
