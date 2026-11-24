
// Mengambil elemen HTML
const formLaporan = document.getElementById("formLaporan");
const tombolAdmin = document.getElementById("tombolAdmin");
const menuAdmin = document.getElementById("menuAdmin");
const tombolNotifikasi = document.getElementById("tombolNotifikasi");
// MENGAMBIL DATA KATEGORI
const pilihKategori = document.getElementById("kategori");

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


// Mengirim laporan ke PHP
formLaporan.addEventListener("submit", function (event) {
  // Mencegah halaman dimuat ulang
  event.preventDefault();

  // Mengambil data formulir
  const formData = new FormData(formLaporan);

  // Mengubah data formulir menjadi objek
  const laporanBaru = {
    tipe: formData.get("tipe"),
    namaBarang: formData.get("namaBarang"),
    kategori: formData.get("kategori"),
    tanggal: formData.get("tanggal"),
    lokasi: formData.get("lokasi"),
    ciriBarang: formData.get("ciriBarang"),
    namaPelapor: formData.get("namaPelapor"),
    nim: formData.get("nim"),
    kontak: formData.get("kontak")
  };

  // Mengirim data ke PHP
  fetch("../../backend/laporan/tambah.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json"
    },
    body: JSON.stringify(laporanBaru)
  })

  // Membaca hasil dari PHP
  .then(function (response) {
    return response.json();
  })

  // Menampilkan hasil
  .then(function (hasil) {
    alert(hasil.pesan);

    // Mengosongkan formulir jika berhasil
    if (hasil.status === "success") {
      formLaporan.reset();
    }
  })

  // Menangani kesalahan
  .catch(function (error) {
    console.error("Terjadi kesalahan:", error);
    alert("Gagal mengirim laporan. Periksa koneksi server.");
  });
});
