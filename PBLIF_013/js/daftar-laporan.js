document.addEventListener("DOMContentLoaded", function () {
  const tombolAdmin = document.getElementById("tombolAdmin");
  const menuAdmin = document.getElementById("menuAdmin");

  if (tombolAdmin && menuAdmin) {
    tombolAdmin.addEventListener("click", function (event) {
      event.stopPropagation();
      menuAdmin.classList.toggle("aktif");
    });

    document.addEventListener("click", function (event) {
      if (!tombolAdmin.contains(event.target) &&
          !menuAdmin.contains(event.target)) {
        menuAdmin.classList.remove("aktif");
      }
    });
  }

  const tombolNotifikasi = document.getElementById("tombolNotifikasi");

  if (tombolNotifikasi) {
    tombolNotifikasi.addEventListener("click", function () {
      alert("Belum ada notifikasi baru.");
    });
  }
});