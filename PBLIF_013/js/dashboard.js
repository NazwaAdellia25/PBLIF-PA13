document.addEventListener("DOMContentLoaded", function () {
  const pencarian = document.getElementById("pencarian");
  const daftarLaporan = document.getElementById("daftarLaporan");
  const judulBagian = document.querySelector(".judul-laporan h2");

  if (pencarian && daftarLaporan) {
    const barisKosongBawaan = daftarLaporan.querySelector('tr[data-empty="true"]');
    const barisData = Array.from(daftarLaporan.querySelectorAll("tr")).filter(
      function (baris) {
        return baris.cells.length >= 5 && baris.dataset.empty !== "true";
      }
    );

    const barisKosong = document.createElement("tr");
    barisKosong.innerHTML =
      '<td colspan="5" style="text-align:center;">Data tidak ditemukan.</td>';
    barisKosong.style.display = "none";
    daftarLaporan.appendChild(barisKosong);

    function normalisasi(teks) {
      return teks.replace(/\s+/g, " ").trim().toLowerCase();
    }

    function saringLaporan() {
      const kataKunci = normalisasi(pencarian.value);
      const token = kataKunci === "" ? [] : kataKunci.split(" ");
      let jumlahCocok = 0;

      barisData.forEach(function (baris, index) {
        if (kataKunci === "") {
          baris.style.display = index < 5 ? "" : "none";
          jumlahCocok++;
        } else {
          const isiBaris = normalisasi(baris.textContent);
          const cocok = token.every(function (kata) {
            return isiBaris.includes(kata);
          });
          baris.style.display = cocok ? "" : "none";
          if (cocok) jumlahCocok++;
        }
      });

      if (barisKosongBawaan) {
        barisKosongBawaan.style.display =
          barisData.length === 0 && kataKunci === "" ? "" : "none";
      }

      if (judulBagian) {
        judulBagian.textContent =
          kataKunci === ""
            ? "Laporan Terbaru"
            : `Hasil Pencarian: "${pencarian.value.trim()}"`;
      }

      barisKosong.style.display =
        kataKunci !== "" && jumlahCocok === 0 ? "" : "none";
    }

    const form = pencarian.closest("form");
    if (form) {
      form.addEventListener("submit", function (e) {
        e.preventDefault();
        saringLaporan();
      });
    }

    pencarian.addEventListener("input", saringLaporan);
    saringLaporan();
  }
});