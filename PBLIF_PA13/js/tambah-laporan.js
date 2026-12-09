// Mengambil elemen HTML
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
