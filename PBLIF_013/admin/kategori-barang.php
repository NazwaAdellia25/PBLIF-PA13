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


$pesan = "";
$jenisPesan = "";
$judulPesan = "";
$ikonPesan = "";
$edit = null;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $aksi = $_POST["aksi"] ?? "";
    $nama = trim($_POST["nama_kategori"] ?? "");
    $id = (int)($_POST["id_kategori"] ?? 0);

    if ($aksi === "simpan") {
        if ($nama === "") {
            $pesan = "Nama kategori wajib diisi.";
            $jenisPesan = "peringatan";
            $judulPesan = "Nama kategori belum diisi";
            $ikonPesan = "fa-triangle-exclamation";

        } else {
            $cek = mysqli_prepare($conn, "SELECT id_kategori FROM kategori_barang WHERE nama_kategori = ? AND id_kategori <> ?");
            mysqli_stmt_bind_param($cek, "si", $nama, $id);
            mysqli_stmt_execute($cek);
            $duplikat = mysqli_stmt_get_result($cek);

            if (mysqli_num_rows($duplikat) > 0) {
                $pesan = "Nama kategori sudah digunakan.";
                $jenisPesan = "peringatan";
                $judulPesan = "Kategori sudah tersedia";
                $ikonPesan = "fa-triangle-exclamation";

            } elseif ($id > 0) {
                $stmt = mysqli_prepare($conn, "UPDATE kategori_barang SET nama_kategori = ? WHERE id_kategori = ?");
                mysqli_stmt_bind_param($stmt, "si", $nama, $id);
                mysqli_stmt_execute($stmt);

                header("Location: kategori-barang.php?pesan=diubah");
                exit;

            } else {
                $stmt = mysqli_prepare($conn, "INSERT INTO kategori_barang (nama_kategori) VALUES (?)");
                mysqli_stmt_bind_param($stmt, "s", $nama);
                mysqli_stmt_execute($stmt);

                header("Location: kategori-barang.php?pesan=ditambah");
                exit;
            }
        }

    } elseif ($aksi === "hapus" && $id > 0) {
        $cek = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE id_kategori = ?");
        mysqli_stmt_bind_param($cek, "i", $id);
        mysqli_stmt_execute($cek);

        $jumlah = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($cek))["total"];

        if ($jumlah > 0) {
            $pesan = "Kategori tidak bisa dihapus karena masih digunakan oleh laporan.";
            $jenisPesan = "peringatan";
            $judulPesan = "Kategori belum bisa dihapus";
            $ikonPesan = "fa-triangle-exclamation";

        } else {
            $hapus = mysqli_prepare($conn, "DELETE FROM kategori_barang WHERE id_kategori = ?");
            mysqli_stmt_bind_param($hapus, "i", $id);
            mysqli_stmt_execute($hapus);

            header("Location: kategori-barang.php?pesan=dihapus");
            exit;
        }
    }
}

if (isset($_GET["edit"]) && ctype_digit((string)$_GET["edit"])) {
    $idEdit = (int)$_GET["edit"];
    $stmt = mysqli_prepare($conn, "SELECT * FROM kategori_barang WHERE id_kategori = ?");
    mysqli_stmt_bind_param($stmt, "i", $idEdit);
    mysqli_stmt_execute($stmt);
    $edit = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

$hasil = mysqli_query($conn, "
    SELECT k.id_kategori, k.nama_kategori, COUNT(l.id_laporan) AS jumlah_barang
    FROM kategori_barang k
    LEFT JOIN laporan_barang l ON l.id_kategori = k.id_kategori
    GROUP BY k.id_kategori, k.nama_kategori
    ORDER BY k.nama_kategori ASC
");
if (isset($_GET["pesan"])) {
    if ($_GET["pesan"] === "ditambah") {
        $pesan = "Kategori berhasil ditambahkan.";
        $jenisPesan = "tambah";
        $judulPesan = "Berhasil ditambahkan!";
        $ikonPesan = "fa-circle-check";

    } elseif ($_GET["pesan"] === "diubah") {
        $pesan = "Kategori berhasil diperbarui.";
        $jenisPesan = "edit";
        $judulPesan = "Berhasil diperbarui!";
        $ikonPesan = "fa-pen-to-square";

    } elseif ($_GET["pesan"] === "dihapus") {
        $pesan = "Kategori berhasil dihapus.";
        $jenisPesan = "hapus";
        $judulPesan = "Berhasil dihapus!";
        $ikonPesan = "fa-trash-can";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kategori Barang</title>
<link rel="stylesheet" href="../css/kategori-barang.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
<link rel="stylesheet" href="../css/theme-global.css">
</head>
<body>
<aside class="sidebar">
    <div class="logo">
        <img src="../img/logo.png" alt="Logo aplikasi">
        <p><strong>APLIKASI TEMUAN BARANG<br>HILANG DI LINGKUNGAN<br>KAMPUS</strong></p>
    </div>
    <nav>
        <a href="dashboard.php"><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
            <a href="daftar-laporan.php"><i class="fa-solid fa-clipboard-list"></i><span>Daftar Laporan</span></a>
            <a href="kelola-laporan.php"><i class="fa-solid fa-file-pen"></i><span>Kelola Laporan</span></a>
            <a class="aktif" href="kategori-barang.php"><i class="fa-solid fa-tags"></i><span>Kategori Barang</span></a>
            <a href="laporan_statistik.php"><i class="fa-solid fa-chart-simple"></i><span>Laporan Statistik</span></a>
            <a href="data_pengguna.php"><i class="fa-solid fa-users"></i><span>Data Pengguna</span></a>
            <a href="../logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
    </nav>
</aside>
<main class="konten">
  <header class="navbar admin-header">

        <!-- Judul di sebelah kiri -->
        <section class="judul-halaman admin-page-heading">

            <h1>Kategori Barang</h1>

            <p>
                Admin/Kategori Barang.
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

<section class="kontainer-kategori">
    <div class="bagian-atas">
        <div><h2>Daftar Kategori Barang</h2><p>Kelola kategori untuk laporan kehilangan dan penemuan barang.</p></div>
        <button type="button" class="tombol-tambah" id="tombolTambah"><i class="fa-solid fa-plus"></i> Tambah Kategori</button>
    </div>
    <?php if ($pesan !== ""): ?>
    <div class="notifikasi-toast <?= htmlspecialchars($jenisPesan) ?>" id="notifikasiToast" role="status" aria-live="polite">

        <i class="fa-solid <?= htmlspecialchars($ikonPesan) ?> ikon-toast"></i>

        <div class="isi-toast">
            <strong><?= htmlspecialchars($judulPesan) ?></strong>
            <p><?= htmlspecialchars($pesan) ?></p>
        </div>

        <button type="button" class="tutup-toast" id="tutupToast" aria-label="Tutup notifikasi">
            &times;
        </button>
    </div>
<?php endif; ?>
    <div class="tabel-wrapper">
    <table>
        <thead><tr><th>No.</th><th>Nama Kategori</th><th>Jumlah Barang</th><th>Aksi</th></tr></thead>
        <tbody id="daftarKategori">
        <?php $no=1; while ($k = mysqli_fetch_assoc($hasil)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= htmlspecialchars($k["nama_kategori"]) ?></td>
            <td><?= (int)$k["jumlah_barang"] ?></td>
            <td><div class="aksi-tabel">
                <a class="tombol-edit" href="kategori-barang.php?edit=<?= (int)$k["id_kategori"] ?>"><i class="fa-solid fa-pen"></i> Edit</a>
                <form method="POST" action="kategori-barang.php" onsubmit="return confirm('Hapus kategori ini?')">
                    <input type="hidden" name="aksi" value="hapus">
                    <input type="hidden" name="id_kategori" value="<?= (int)$k["id_kategori"] ?>">
                    <button type="submit" class="tombol-hapus"><i class="fa-solid fa-trash"></i> Hapus</button>
                </form>
            </div></td>
        </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
    </div>
    <?php if (mysqli_num_rows($hasil) === 0): ?><p id="pesanKosong">Belum ada kategori barang.</p><?php endif; ?>
</section>
</main>
<div class="modal" id="modalKategori" <?= $edit ? '' : 'hidden' ?>>
    <div class="modal-konten">
        <div class="modal-header"><h2><?= $edit ? "Edit Kategori" : "Tambah Kategori" ?></h2><a class="tombol-tutup" href="kategori-barang.php">&times;</a></div>
        <form method="POST" action="kategori-barang.php">
            <input type="hidden" name="aksi" value="simpan">
            <input type="hidden" name="id_kategori" value="<?= (int)($edit["id_kategori"] ?? 0) ?>">
            <div class="form-group"><label for="namaKategori">Nama Kategori</label>
            <input type="text" name="nama_kategori" id="namaKategori" maxlength="50" required value="<?= htmlspecialchars($edit["nama_kategori"] ?? "") ?>" placeholder="Masukkan nama kategori"></div>
            <div class="aksi-form"><a href="kategori-barang.php" class="tombol-batal">Batal</a><button type="submit" class="tombol-simpan">Simpan</button></div>
        </form>
    </div>
</div>
<script>

// Membuka modal tambah kategori
document.getElementById("tombolTambah").addEventListener("click", () => {
    document.getElementById("modalKategori").hidden = false;
});

// Mengatur notifikasi toast
const toast = document.getElementById("notifikasiToast");
if (toast) {
    const tombolTutup = document.getElementById("tutupToast");
    function hilangkanToast() {
        if (!toast.isConnected) return;
        toast.style.transition = "opacity 0.3s ease, transform 0.3s ease";
        toast.style.opacity = "0";
        toast.style.transform = "translateX(20px)";
        setTimeout(() => toast.remove(), 300);
    }
    tombolTutup.addEventListener("click", hilangkanToast);
    setTimeout(hilangkanToast, 4500);
}

// Pencarian kategori jika kolomnya tersedia
const cariKategori = document.getElementById("cariKategori");
if (cariKategori) {
    cariKategori.addEventListener("input", function () {
        const q = this.value.toLowerCase();

        document.querySelectorAll("#daftarKategori tr").forEach(row => {
            row.hidden = !row.cells[1].textContent.toLowerCase().includes(q);
        });
    });
}

</script>
</body>
</html>
