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
});