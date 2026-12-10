
// Mengambil elemen HTML
const tombolHubungi = document.getElementById("tombolHubungi");
const tombolKembali = document.getElementById("tombolKembali");
const statusLaporan = document.getElementById("statusLaporan");
const pilihanStatus = document.querySelectorAll('input[name="status"]');
const tombolAdmin = document.getElementById("tombolAdmin");
const menuAdmin = document.getElementById("menuAdmin");
const tombolNotifikasi = document.getElementById("tombolNotifikasi");

// Membuka dan menutup menu Admin
tombolAdmin.addEventListener("click", function () {
  menuAdmin.classList.toggle("aktif");
});

// Menampilkan notifikasi
tombolNotifikasi.addEventListener("click", function () {
  alert("Belum ada notifikasi baru.");
});

// Menutup menu jika bagian luar diklik
document.addEventListener("click", function (event) {
  if (!event.target.closest(".akun-admin")) {
    menuAdmin.classList.remove("aktif");
  }
});
// Tombol hubungi pelapor
tombolHubungi.addEventListener("click", function () {
  alert("Kontak pelapor: 08xxx-xxxx-xxxx");
});

// Tombol kembali ke daftar laporan
tombolKembali.addEventListener("click", function () {
  window.location.href = "daftar-laporan.html";
});

// Mengubah status melalui pilihan dropdown
statusLaporan.addEventListener("change", function () {
  pilihanStatus.forEach(function (radio) {
    radio.checked = radio.value === statusLaporan.value;
  });
});

// Mengubah dropdown ketika radio dipilih
pilihanStatus.forEach(function (radio) {
  radio.addEventListener("change", function () {
    statusLaporan.value = radio.value;
  });
  // Mengambil data laporan dari localStorage
const dataLaporan = JSON.parse(
  localStorage.getItem("daftarLaporan")
) || [];

// Mengambil ID laporan yang dipilih
const idLaporan = new URLSearchParams(
  window.location.search
).get("id");

// Mencari laporan berdasarkan ID
const laporanDipilih = dataLaporan.find(function (laporan) {
  return String(laporan.id) === idLaporan;
});

// Menampilkan informasi laporan
if (laporanDipilih) {
  document.getElementById("tipeBarang").textContent =
    "Barang " + laporanDipilih.tipe;

  document.getElementById("namaBarang").textContent =
    laporanDipilih.namaBarang;

  document.getElementById("kategoriBarang").textContent =
    laporanDipilih.kategori;

  document.getElementById("tanggalBarang").textContent =
    laporanDipilih.tanggal;

  document.getElementById("lokasiBarang").textContent =
    laporanDipilih.lokasi;

  document.getElementById("ciriBarang").textContent =
    laporanDipilih.ciriBarang;

  document.getElementById("namaPelapor").textContent =
    laporanDipilih.namaPelapor;

  document.getElementById("nimPelapor").textContent =
    laporanDipilih.nim;

  document.getElementById("kontakPelapor").textContent =
    laporanDipilih.kontak;
}
});