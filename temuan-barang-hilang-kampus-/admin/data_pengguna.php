<?php
session_start();
require_once '../config/koneksi.php';

if (!isset($_SESSION['id_user']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../auth/login.php');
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Pengguna</title>
    <link rel="stylesheet" href="../src/assets/css/data-pengguna.css">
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
            <a class="aktif" href="data-pengguna.php"><i class="fa-solid fa-users"></i><span>Data Pengguna</span></a>
            <a href="laporan-statistik.php"><i class="fa-solid fa-chart-simple"></i><span>Laporan Statistik</span></a>
            <a href="kelola-barang.php"><i class="fa-solid fa-cube"></i><span>Kelola Barang</span></a>
            <a href="../auth/logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
        </nav>
    </aside>

    <main class="konten">
        <header class="navbar">
            <div class="pencarian">
                <i class="fa-solid fa-magnifying-glass"></i>
                <form method="GET">
                    <input type="search" name="cari" placeholder="Cari nama, NIM, atau kontak..." value="<?= htmlspecialchars($cari) ?>">
                </form>
            </div>
            <div class="navbar-kanan">
                <strong>Admin</strong>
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
                            <th>NIM</th>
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
