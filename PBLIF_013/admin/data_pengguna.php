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


$cari = trim($_GET['cari'] ?? '');
$sql = "SELECT id_pelapor, nama, nim, kontak FROM pelapor";

if ($cari !== '') {
    $sql .= " WHERE nama LIKE ? OR nim LIKE ? OR kontak LIKE ?";
    $stmt = mysqli_prepare($conn, $sql . " ORDER BY id_pelapor DESC");
    $like = "%" . $cari . "%";
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
    mysqli_stmt_execute($stmt);
    $data = mysqli_stmt_get_result($stmt);
} else {
    $data = mysqli_query($conn, $sql . " ORDER BY id_pelapor DESC");
}

$total = (int)(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM pelapor"))['total'] ?? 0);
$admin = (int)(mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role='admin'"))['total'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pengguna</title>

    <link rel="stylesheet" href="../css/data-pengguna.css">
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
            <a href="kategori-barang.php"><i class="fa-solid fa-tags"></i><span>Kategori Barang</span></a>
            <a href="laporan_statistik.php"><i class="fa-solid fa-file-pen"></i><span>Laporan Statistik</span></a>
            <a class="aktif" href="data_pengguna.php"><i class="fa-solid fa-users"></i><span>Data Pengguna</span></a>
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
            <h1>Data Pengguna</h1>
            <p>Daftar mahasiswa yang pernah mengirim laporan.</p>
        </section>

        <section class="ringkasan">
            <article class="kartu">
                <strong><?= $total ?></strong>
                <span>Total Pelapor</span>
            </article>
            <article class="kartu">
                <strong><?= $total ?></strong>
                <span>Mahasiswa/Pelapor</span>
            </article>
            <article class="kartu">
                <strong><?= $admin ?></strong>
                <span>Admin</span>
            </article>
        </section>

        <section class="tabel-card">
            <h2>Daftar Pengguna</h2>
            <div class="tabel-scroll">
                <table>
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama</th>
                            <th>NIM/NIK</th>
                            <th>Kontak</th>
                            <th>Peran</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        if (mysqli_num_rows($data) > 0):
                            while ($u = mysqli_fetch_assoc($data)):
                        ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($u['nama']) ?></td>
                                    <td><?= htmlspecialchars($u['nim']) ?></td>
                                    <td><?= htmlspecialchars($u['kontak']) ?></td>
                                    <td>Mahasiswa</td>
                                </tr>
                        <?php
                            endwhile;
                        else:
                        ?>
                            <tr>
                                <td colspan="5">Data pengguna belum tersedia.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</body>
</html>
