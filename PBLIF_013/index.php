<?php
session_start();
require_once "koneksi.php";

$totalHilang = 0;
$totalDitemukan = 0;
$totalProses = 0;
$totalSelesai = 0;

if (isset($conn) && $conn) {
    $qHilang = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE tipe = 'Hilang'");
    if ($qHilang) {
        $totalHilang = (int) mysqli_fetch_assoc($qHilang)['total'];
    }

    $qDitemukan = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE status = 'Cocok/Ditemukan'");
    if ($qDitemukan) {
        $totalDitemukan = (int) mysqli_fetch_assoc($qDitemukan)['total'];
    }

    $qProses = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE status = 'Aktif'");
    if ($qProses) {
        $totalProses = (int) mysqli_fetch_assoc($qProses)['total'];
    }

    $qSelesai = mysqli_query($conn, "SELECT COUNT(*) AS total FROM laporan_barang WHERE status IN ('Cocok/Ditemukan', 'Dikembalikan', 'Ditutup')");
    if ($qSelesai) {
        $totalSelesai = (int) mysqli_fetch_assoc($qSelesai)['total'];
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temuan Barang Hilang - Kampus</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="stylesheet" href="css/theme-global.css">
    <link rel="stylesheet" href="css/landing.css">
</head>
<body class="landing-body">
    <header class="landing-header">
        <div class="landing-container landing-header-inner">
            <a href="index.php" class="landing-brand">
                <img src="img/logo.png" alt="Logo Aplikasi">
                <div>
                    <strong>APLIKASI TEMUAN BARANG HILANG</strong>
                    <span>Lingkungan Kampus</span>
                </div>
            </a>

            <div class="landing-header-actions">
                <a href="mahasiswa/dashboard.php" class="landing-btn landing-btn-soft">
                    <i class="fa-solid fa-user"></i>
                    <span>Dashboard Pelapor</span>
                </a>
                <a href="login.php" class="landing-btn landing-btn-primary">
                    <i class="fa-solid fa-user-shield"></i>
                    <span>Login Admin</span>
                </a>
            </div>
        </div>
    </header>

    <main class="landing-main">
        <section class="landing-hero">
            <div class="landing-container">
                <span class="landing-badge">
                    <i class="fa-solid fa-circle-info"></i>
                    Portal Informasi & Pelaporan Kampus
                </span>
                <h1>Temuan Barang Hilang di Lingkungan Kampus</h1>
                <p>
                    Laporkan barang hilang atau temukan barang milik civitas akademika dengan lebih cepat dan terstruktur.
                    Silakan pilih peran akses sesuai kebutuhan Anda.
                </p>

                <div class="role-grid">
                    <a href="mahasiswa/dashboard.php" class="role-card">
                        <div class="role-icon">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div class="role-content">
                            <h2>Masuk sebagai Pelapor</h2>
                            <p>
                                Buka dashboard pelapor untuk melihat status laporan, mencari barang, atau membuat laporan barang hilang dan ditemukan.
                            </p>
                        </div>
                        <span class="role-cta">
                            <span>Ke Dashboard Pelapor</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </a>

                    <a href="login.php" class="role-card role-card-admin">
                        <div class="role-icon role-icon-admin">
                            <i class="fa-solid fa-user-shield"></i>
                        </div>
                        <div class="role-content">
                            <h2>Masuk sebagai Admin</h2>
                            <p>
                                Masuk ke halaman login petugas/admin untuk mengelola laporan, kategori barang, data pengguna, dan statistik kampus.
                            </p>
                        </div>
                        <span class="role-cta">
                            <span>Ke Halaman Login Admin</span>
                            <i class="fa-solid fa-arrow-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </section>

        <section class="landing-stats-section">
            <div class="landing-container">
                <div class="landing-stats-grid">
                    <div class="landing-stat-card">
                        <i class="fa-regular fa-rectangle-list"></i>
                        <div>
                            <strong><?= $totalHilang ?></strong>
                            <span>Barang Hilang</span>
                        </div>
                    </div>

                    <div class="landing-stat-card">
                        <i class="fa-regular fa-file-lines"></i>
                        <div>
                            <strong><?= $totalDitemukan ?></strong>
                            <span>Barang Ditemukan</span>
                        </div>
                    </div>

                    <div class="landing-stat-card">
                        <i class="fa-solid fa-arrows-rotate"></i>
                        <div>
                            <strong><?= $totalProses ?></strong>
                            <span>Dalam Proses</span>
                        </div>
                    </div>

                    <div class="landing-stat-card">
                        <i class="fa-regular fa-square-check"></i>
                        <div>
                            <strong><?= $totalSelesai ?></strong>
                            <span>Selesai</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="landing-container landing-footer-inner">
            <span>Aplikasi Temuan Barang Hilang Lingkungan Kampus</span>
            <span>Pilih peran Pelapor atau Admin untuk melanjutkan</span>
        </div>
    </footer>
</body>
</html>