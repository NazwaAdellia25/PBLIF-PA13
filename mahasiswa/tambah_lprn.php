<!DOCTYPE html>
<html lang="id">

<head>
  <title>Tambah Laporan</title>
  <link rel="stylesheet" href="../assets/css/tambah-laporan.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/theme-global.css">
</head>

<body>
  <aside class="sidebar">

    <div class="logo">
      <img src="../assets/img/logo.png" alt="Logo aplikasi">

      <p>
        <strong>APLIKASI TEMUAN BARANG<br>
          HILANG DI LINGKUNGAN<br>
          KAMPUS</strong>
      </p>
    </div>

    <nav>
      <a href="dashboard.html" class=""><i class="fa-solid fa-house"></i><span>Dashboard</span></a>
      <a href="tambah-lprn.php" class="aktif"><i class="fa-solid fa-file-circle-plus"></i><span>Tambah
          laporan</span></a>
      <a href="daftar-laporan.html" class=""><i class="fa-solid fa-clipboard-list"></i><span>Daftar Laporan</span></a>
      <a href="detail.html" class=""><i class="fa-solid fa-clipboard-check"></i><span>Detail</span></a>
      <a href="admin-laporan.html" class=""><i class="fa-solid fa-border-all"></i><span>Admin/Laporan</span></a>
      <a href="logout.html" class=""><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a>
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
            <strong>Admin</strong>
            <span>⌄</span>
          </button>

          <div class="menu-admin" id="menuAdmin">
            <a href="login.html">Login Admin</a>
            <a href="login.html">Logout</a>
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

      <form action="../backend/" method="POST" id="formLaporan">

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
            <label>Kategori</label>
            <select name="kategori" id="kategori" required>
              <option value="">Pilih Kategori</option>
              <option value="Elektronik">Elektronik</option>
              <option value="Aksesoris">Aksesoris</option>
              <option value="Dokumen">Dokumen</option>
              <option value="Perlengkapan Kuliah">Perlengkapan Kuliah</option>
              <option value="Lainnya">Lainnya</option>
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
            <label>NIM</label>
            <input type="text" name="nim" placeholder="Contoh: 331256789" required>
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
  <script src="../assets/js/tambah-laporan.js"></script>

</body>

</html>