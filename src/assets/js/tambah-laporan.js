
// Mengambil elemen HTML
const formLaporan = document.getElementById("formLaporan");
const tombolAdmin = document.getElementById("tombolAdmin");
const menuAdmin = document.getElementById("menuAdmin");
const tombolNotifikasi = document.getElementById("tombolNotifikasi");
// MENGAMBIL DATA KATEGORI
const pilihKategori = document.getElementById("kategori");

const dataKategori = JSON.parse(
    localStorage.getItem("dataKategori")
) || [];

dataKategori.forEach(function(item) {
    const option = document.createElement("option");

    option.value = item.nama;
    option.textContent = item.nama;

    pilihKategori.appendChild(option);
});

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


// Mengambil laporan yang sudah tersimpan
let daftarLaporan = JSON.parse(
    localStorage.getItem("daftarLaporan")
  ) || [];

// Membuat data laporan baru
const laporanBaru = {
    id: Date.now(),
    tipe: tipe.value,
    namaBarang: namaBarang,
    kategori: kategori,
    tanggal: tanggal,
    lokasi: lokasi,
    ciriBarang: ciriBarang,
    namaPelapor: namaPelapor,
    nim: nim,
    kontak: kontak,
    status: "Aktif"
  };

  // Menambahkan laporan baru ke daftar
  daftarLaporan.push(laporanBaru);

// Menyimpan daftar laporan ke browser
  localStorage.setItem(
    "daftarLaporan",
    JSON.stringify(daftarLaporan)
  );

// Menampilkan pesan berhasil
  alert("Laporan berhasil dikirim!");

// Mengosongkan formulir setelah dikirim
  formLaporan.reset();

});
