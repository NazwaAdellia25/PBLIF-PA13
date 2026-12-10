<?php
require_once "../koneksi.php";

$pesan = "";
$jenisPesan = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $tipe = $_POST["tipe"] ?? "";
    $namaBarang = trim($_POST["namaBarang"] ?? "");
    $kategori = (int) ($_POST["kategori"] ?? 0);
    $tanggal = $_POST["tanggal"] ?? "";
    $lokasi = trim($_POST["lokasi"] ?? "");
    $ciriBarang = trim($_POST["ciriBarang"] ?? "");
    $namaPelapor = trim($_POST["namaPelapor"] ?? "");
    $nim = trim($_POST["nim"] ?? "");
    $kontak = trim($_POST["kontak"] ?? "");

    if (
        !in_array($tipe, ["Hilang", "Ditemukan"]) ||
        $namaBarang == "" ||
        $kategori <= 0 ||
        $tanggal == "" ||
        $lokasi == "" ||
        $ciriBarang == "" ||
        $namaPelapor == "" ||
        $nim == "" ||
        $kontak == ""
    ) {
        $pesan = "Semua data wajib diisi dengan benar.";
        $jenisPesan = "error";
    } else {
        try {
            mysqli_begin_transaction($conn);

            // Memeriksa apakah kategori tersedia
            $stmtKategori = mysqli_prepare(
                $conn,
                "SELECT id_kategori FROM kategori_barang WHERE id_kategori = ?"
            );
            mysqli_stmt_bind_param($stmtKategori, "i", $kategori);
            mysqli_stmt_execute($stmtKategori);
            mysqli_stmt_store_result($stmtKategori);

            if (mysqli_stmt_num_rows($stmtKategori) == 0) {
                throw new Exception("Kategori barang tidak ditemukan.");
            }

            mysqli_stmt_close($stmtKategori);

            // Memeriksa apakah NIM pelapor sudah terdaftar
            $stmtPelapor = mysqli_prepare(
                $conn,
                "SELECT id_pelapor FROM pelapor WHERE nim = ? LIMIT 1"
            );
            mysqli_stmt_bind_param($stmtPelapor, "s", $nim);
            mysqli_stmt_execute($stmtPelapor);
            mysqli_stmt_bind_result($stmtPelapor, $idPelapor);

            if (mysqli_stmt_fetch($stmtPelapor)) {
                mysqli_stmt_close($stmtPelapor);
            } else {
                mysqli_stmt_close($stmtPelapor);

                // Menambahkan data pelapor baru
                $stmtTambahPelapor = mysqli_prepare(
                    $conn,
                    "INSERT INTO pelapor (nama, nim, kontak) VALUES (?, ?, ?)"
                );
                mysqli_stmt_bind_param(
                    $stmtTambahPelapor,
                    "sss",
                    $namaPelapor,
                    $nim,
                    $kontak
                );
                mysqli_stmt_execute($stmtTambahPelapor);

                $idPelapor = mysqli_insert_id($conn);
                mysqli_stmt_close($stmtTambahPelapor);
            }

            // Menambahkan laporan barang
            $stmtLaporan = mysqli_prepare(
                $conn,
                "INSERT INTO laporan_barang
                (id_kategori, id_pelapor, tipe, nama_barang, tanggal, lokasi, ciri)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            mysqli_stmt_bind_param(
                $stmtLaporan,
                "iisssss",
                $kategori,
                $idPelapor,
                $tipe,
                $namaBarang,
                $tanggal,
                $lokasi,
                $ciriBarang
            );

            mysqli_stmt_execute($stmtLaporan);
            mysqli_stmt_close($stmtLaporan);

            mysqli_commit($conn);

            $pesan = "Laporan berhasil dikirim!";
            $jenisPesan = "sukses";

        } catch (Throwable $e) {
            mysqli_rollback($conn);
            $pesan = "Laporan gagal dikirim. Silakan coba kembali.";
            $jenisPesan = "error";
        }
    }
}

$queryKategori = mysqli_query(
    $conn,
    "SELECT * FROM kategori_barang
     ORDER BY
     CASE
         WHEN nama_kategori = 'Lainnya' THEN 1
         ELSE 0
     END,
     nama_kategori ASC"
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah Laporan</title>
  <link rel="stylesheet" href="../css/tambah-laporan.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
  <link rel="stylesheet" href="../css/theme-global.css">
</head>

<body>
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

    <a href="tambah-laporan.php" class="aktif">
        <i class="fa-solid fa-file-circle-plus"></i>
        <span>Tambah Laporan</span>
    </a>

    <a href="daftar-laporan.php">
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
                <input
                    type="search"
                    id="pencarian"
                    placeholder="Cari barang atau laporan...">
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
    <div class="judul-halaman">
      <h1>Tambah Laporan</h1>
      <p>Beranda <span>&gt;</span> Tambah Laporan</p>
    </div>

    <!-- Formulir laporan -->
    <div class="form-container">
      <h3>Form laporan barang</h3>
      <?php if ($pesan != ""): ?>
    <p class="message">
        <?= htmlspecialchars($pesan) ?>
    </p>
<?php endif; ?>
      <form id="formLaporan" method="POST" action="">
        <label>Tipe laporan</label>

        <div class="pilihan-tipe">
          <label>
            <input type="radio" name="tipe" value="Hilang" required>
            <i class="fa-solid fa-magnifying-glass"></i>
            Barang hilang
          </label>

          <label>
            <input type="radio" name="tipe" value="Ditemukan">
            <i class="fa-solid fa-cube"></i>
            Barang temuan
          </label>
        </div>

        <!-- Nama, kategori, tanggal, lokasi -->
        <div class="form-baris">

          <div>
            <label>Nama barang</label>
            <input type="text" name="namaBarang" placeholder="Contoh: Dompet, Laptop, Kunci" required>
          </div>

          <div>
            <select name="kategori" id="kategori" required>
            <option value="" selected disabled>
                 Pilih Kategori Barang
            </option>

        <?php while ($kategori = mysqli_fetch_assoc($queryKategori)): ?>
        <option value="<?= $kategori['id_kategori'] ?>">
            <?= htmlspecialchars($kategori['nama_kategori']) ?>
        </option>
    <?php endwhile; ?>
</select>
          </div>

          <div>
            <label>Tanggal</label>
            <input type="date" name="tanggal" required>
          </div>

          <div>
            <label>Lokasi</label>
            <input type="text" name="lokasi" placeholder="Contoh: Gedung Pes - Lantai 7" required>
          </div>

        </div>

        <!-- Ciri-ciri barang -->
        <div class="ciri-barang">
          <label>Ciri-ciri barang</label>
          <textarea name="ciriBarang" placeholder="Jelaskan warna, merek, atau ciri khusus lainnya" required></textarea>
        </div>

        <hr>

        <!-- Data pelapor -->
        <h3>Data pelapor</h3>

        <div class="data-pelapor">

          <div>
            <label>Nama</label>
            <input type="text" name="namaPelapor" placeholder="Nama lengkap" required>
          </div>

          <div>
            <label>NIM/NIK</label>
            <input type="text" name="nim" placeholder="Masukkan NIM/NIK" required>
          </div>

        </div>

        <div class="kontak-pelapor">
          <label>Kontak</label>
          <input type="tel" name="kontak" placeholder="Nomor WhatsApp yang bisa dihubungi" required>
        </div>

        <!-- Tombol -->
        <div class="tombol-form">
          <button type="submit">Kirim Laporan</button>
          <button type="reset">Batal</button>
        </div>
      </form>
    </div>
  </main>
 <script src="../js/tambah-laporan.js"></script>

</body>
</html>