// Mengambil elemen HTML
const formLaporan = document.getElementById("formLaporan");
const tombolAdmin = document.getElementById("tombolAdmin");
const menuAdmin = document.getElementById("menuAdmin");
const tombolNotifikasi = document.getElementById("tombolNotifikasi");

// Membuka dan menutup menu Admin
tombolAdmin.addEventListener("click", function (event) {
  event.stopPropagation();
  menuAdmin.classList.toggle("aktif");
});

// Menutup menu Admin ketika bagian luar diklik
document.addEventListener("click", function (event) {
  if (!event.target.closest(".akun-admin")) {
    menuAdmin.classList.remove("aktif");
  }
});

// Tombol notifikasi
tombolNotifikasi.addEventListener("click", function () {
  alert("Belum ada notifikasi baru.");
});

// Mengirim laporan
formLaporan.addEventListener("submit", function (event) {
  // Mencegah halaman dimuat ulang
  event.preventDefault();

  // Mengambil data formulir
  const tipe = document.querySelector(
    'input[name="tipe"]:checked'
  );

  const namaBarang = document.querySelector(
    'input[name="namaBarang"]'
  ).value;

  const kategori = document.querySelector(
    'select[name="kategori"]'
  ).value;

  const tanggal = document.querySelector(
    'input[name="tanggal"]'
  ).value;

  const lokasi = document.querySelector(
    'input[name="lokasi"]'
  ).value;

  const ciriBarang = document.querySelector(
    'textarea[name="ciriBarang"]'
  ).value;

  const namaPelapor = document.querySelector(
    'input[name="namaPelapor"]'
  ).value;

  const nim = document.querySelector(
    'input[name="nim"]'
  ).value;

  const kontak = document.querySelector(
    'input[name="kontak"]'
  ).value;

  // Menampilkan data laporan
  alert(
    "Laporan berhasil dikirim!\n\n" +
    "Tipe: Barang " + tipe.value + "\n" +
    "Nama barang: " + namaBarang + "\n" +
    "Kategori: " + kategori + "\n" +
    "Tanggal: " + tanggal + "\n" +
    "Lokasi: " + lokasi + "\n" +
    "Ciri-ciri: " + ciriBarang + "\n\n" +
    "Nama pelapor: " + namaPelapor + "\n" +
    "NIM: " + nim + "\n" +
    "Kontak: " + kontak
  );

  // Mengosongkan formulir setelah dikirim
  formLaporan.reset();
});
