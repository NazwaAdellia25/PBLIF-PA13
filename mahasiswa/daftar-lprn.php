<?php
// Menyiapkan data laporan kosong
$dataLaporan = [];
// Mengambil kata pencarian dan filter
$pencarian = $_GET["pencarian"] ?? "";
$jenis = $_GET["jenis"] ?? "";
$kategori = $_GET["kategori"] ?? "";
$status = $_GET["status"] ?? "";
// Menyiapkan hasil laporan
$hasilLaporan = [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Laporan</title>
    <link rel="stylesheet" href="../assets/css/pages.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/theme-global.css">
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
    <div class="logo">
      <img
        src="../assets/img/logo.png"
        alt="Logo aplikasi">

      <p>
        <strong>APLIKASI TEMUAN BARANG<br>
        HILANG DI LINGKUNGAN<br>
        KAMPUS</strong>
      </p>
    </div>

        <!-- Menu navigasi -->
    <nav>
      <a href="dashboard.html" class=""><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
      <a href="tambah-laporan.html" class=""><i class="fa-solid fa-file-circle-plus"></i><span>Tambah laporan</span></a>
      <a href="daftar-laporan.html" class="aktif"><i class="fa-solid fa-clipboard-list"></i><span>Daftar Laporan</span></a>
      <a href="detail.html" class=""><i class="fa-solid fa-clipboard-check"></i><span>Detail</span></a>
      <a href="admin-laporan.html" class="" ><i class="fa-solid fa-border-all"></i><span>Admin/Laporan</span></a>
      <a href="logout.html" class=""><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
    </nav>

    </aside>

    <!-- Konten utama -->
    <main class="konten">

        <!-- Navbar -->
        <header class="navbar">

            <label class="pencarian">
                <i class="fa-solid fa-magnifying-glass"></i>

                <input
                    id="pencarianGlobal"
                    type="search"
                    placeholder="Cari barang atau laporan..."
                >
            </label>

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
                        <a href="login.html">Login Admin</a>
                        <a href="logout.html">Logout</a>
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
        <section class="filter-bar">

            <select id="filterJenis">
                <option value="">Semua jenis</option>
                <option>Hilang</option>
                <option>Ditemukan</option>
            </select>

            <select id="filterKategori">
                <option value="">Semua kategori</option>
                <option>Kunci</option>
                <option>Dokumen</option>
                <option>Handphone</option>
                <option>Buku</option>
                <option>Kartu</option>
                <option>Helm</option>
            </select>

            <select id="filterStatus">
                <option value="">Semua status</option>
                <option>Ditemukan</option>
                <option>Selesai</option>
                <option>Diproses</option>
            </select>

            <button type="button" class="btn" id="btnCari">
                <i class="fa-solid fa-magnifying-glass"></i>
                Cari
            </button>

        </section>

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

                    <tr data-jenis="Ditemukan">
                        <td>02 Sept 2026</td>
                        <td>Kunci Motor</td>
                        <td>Kunci</td>
                        <td>
                            <span class="status ditemukan">
                                Ditemukan
                            </span>
                        </td>
                        <td>
                            <a class="btn detail-btn" href="detail.html">
                                <i class="fa-regular fa-eye"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                    <tr data-jenis="Ditemukan">
                        <td>03 Sept 2026</td>
                        <td>KTP</td>
                        <td>Dokumen</td>
                        <td>
                            <span class="status ditemukan">
                                Ditemukan
                            </span>
                        </td>
                        <td>
                            <a class="btn detail-btn" href="detail.html">
                                <i class="fa-regular fa-eye"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                    <tr data-jenis="Hilang">
                        <td>09 Sept 2026</td>
                        <td>Hp Iphone</td>
                        <td>Handphone</td>
                        <td>
                            <span class="status selesai">
                                Selesai
                            </span>
                        </td>
                        <td>
                            <a class="btn detail-btn" href="detail.html">
                                <i class="fa-regular fa-eye"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                    <tr data-jenis="Ditemukan">
                        <td>11 Sept 2026</td>
                        <td>Buku Catatan</td>
                        <td>Buku</td>
                        <td>
                            <span class="status selesai">
                                Selesai
                            </span>
                        </td>
                        <td>
                            <a class="btn detail-btn" href="detail.html">
                                <i class="fa-regular fa-eye"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                    <tr data-jenis="Hilang">
                        <td>13 Sept 2026</td>
                        <td>Kartu ATM BCA</td>
                        <td>Kartu</td>
                        <td>
                            <span class="status diproses">
                                Diproses
                            </span>
                        </td>
                        <td>
                            <a class="btn detail-btn" href="detail.html">
                                <i class="fa-regular fa-eye"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                    <tr data-jenis="Ditemukan">
                        <td>14 Sept 2026</td>
                        <td>Helm KYT</td>
                        <td>Helm</td>
                        <td>
                            <span class="status selesai">
                                Selesai
                            </span>
                        </td>
                        <td>
                            <a class="btn detail-btn" href="detail.html">
                                <i class="fa-regular fa-eye"></i>
                                Detail
                            </a>
                        </td>
                    </tr>

                </tbody>

            </table>

            <!-- Pesan jika laporan tidak ditemukan -->
            <p id="pesanKosong" class="pesan-kosong">
                Laporan tidak ditemukan.
            </p>

        </div>

        <!-- Pagination -->
        <div class="pagination">

            <button type="button" aria-label="Sebelumnya">
                ‹
            </button>

            <button type="button" class="selected">1</button>
            <button type="button">2</button>
            <button type="button">3</button>
            <button type="button">4</button>
            <button type="button">5</button>

            <button type="button" aria-label="Berikutnya">
                ›
            </button>

        </div>

    </main>

    <!-- JavaScript -->
    <script src="../assets/js/pages.js"></script>

</body>
</html>