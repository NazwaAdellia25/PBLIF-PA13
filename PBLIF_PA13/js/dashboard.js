
// Mengambil elemen HTML
const pencarian = document.getElementById("pencarian");
const daftarLaporan = document.getElementById("daftarLaporan");
const pesanKosong = document.getElementById("pesanKosong");
const tombolAdmin = document.getElementById("tombolAdmin");
const menuAdmin = document.getElementById("menuAdmin");
const tombolNotifikasi = document.getElementById("tombolNotifikasi");

// Fitur pencarian laporan
pencarian.addEventListener("input", function () {
  const kataKunci = pencarian.value.toLowerCase();
  const barisLaporan = daftarLaporan.querySelectorAll("tr");

  let jumlahDitemukan = 0;

  barisLaporan.forEach(function (baris) {
    const isiLaporan = baris.textContent.toLowerCase();

    if (isiLaporan.includes(kataKunci)) {
      baris.style.display = "";
      jumlahDitemukan++;
    } else {
      baris.style.display = "none";
    }
  });

  // Menampilkan pesan jika laporan tidak ditemukan
  if (jumlahDitemukan === 0) {
    pesanKosong.style.display = "block";
  } else {
    pesanKosong.style.display = "none";
  }
});

// Membuka dan menutup menu Admin
tombolAdmin.addEventListener("click", function () {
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

// Menghitung jumlah laporan pada kartu Dashboard
function perbaruiKartu() {
  // Mengambil data laporan dari localStorage
  const dataLaporan = JSON.parse(
    localStorage.getItem("daftarLaporan")
  ) || [];

  // Menghitung barang hilang
  const jumlahHilang = dataLaporan.filter(function (laporan) {
    return laporan.tipe === "Hilang";
  }).length;

  // Menghitung barang ditemukan
  const jumlahDitemukan = dataLaporan.filter(function (laporan) {
    return laporan.tipe === "Ditemukan";
  }).length;

  // Menghitung laporan yang masih diproses
  const jumlahProses = dataLaporan.filter(function (laporan) {
    return laporan.status !== "Selesai";
  }).length;

  // Menghitung laporan yang sudah selesai
  const jumlahSelesai = dataLaporan.filter(function (laporan) {
    return laporan.status === "Selesai";
  }).length;

  // Memperbarui angka pada kartu Dashboard
  document.getElementById("jumlahHilang").textContent = jumlahHilang;
  document.getElementById("jumlahDitemukan").textContent = jumlahDitemukan;
  document.getElementById("jumlahProses").textContent = jumlahProses;
  document.getElementById("jumlahSelesai").textContent = jumlahSelesai;
}

// Menjalankan penghitung saat Dashboard dibuka
perbaruiKartu();
