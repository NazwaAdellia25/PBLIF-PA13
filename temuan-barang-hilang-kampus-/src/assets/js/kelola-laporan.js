
document.addEventListener("DOMContentLoaded", () => {
    const $ = id => document.getElementById(id);

    const modal = $("modalLaporan");
    const form = $("formLaporan");
    const tbody = $("daftarKelolaLaporan");

    const field = {
        aksi: $("aksiLaporan"),
        id: $("idLaporan"),
        nama: $("namaLaporan"),
        tipe: $("tipeLaporan"),
        kategori: $("kategoriLaporan"),
        lokasi: $("lokasiLaporan"),
        pelapor: $("pelaporLaporan"),
        nim: $("nimLaporan"),
        kontak: $("kontakLaporan"),
        tanggal: $("tanggalLaporan"),
        ciri: $("ciriLaporan"),
        status: $("statusLaporan")
    };

    // Membuka modal tambah
    $("tambahLaporan")?.addEventListener("click", () => {
        form.reset();

        field.aksi.value = "tambah";
        field.id.value = "";
        field.status.value = "Aktif";

        $("judulModalLaporan").textContent = "Tambah Laporan";
        modal.hidden = false;
    });

    // Membuka modal edit
    tbody?.addEventListener("click", event => {
        const tombol = event.target.closest(".btn-edit-laporan");

        if (!tombol) return;

        field.aksi.value = "edit";
        field.id.value = tombol.dataset.id;
        field.nama.value = tombol.dataset.nama;
        field.tipe.value = tombol.dataset.tipe;
        field.kategori.value = tombol.dataset.kategori;
        field.lokasi.value = tombol.dataset.lokasi;
        field.pelapor.value = tombol.dataset.pelapor;
        field.nim.value = tombol.dataset.nim;
        field.kontak.value = tombol.dataset.kontak;
        field.tanggal.value = tombol.dataset.tanggal;
        field.ciri.value = tombol.dataset.ciri;
        field.status.value = tombol.dataset.status;

        $("judulModalLaporan").textContent = "Edit Laporan";
        modal.hidden = false;
    });

    // Menutup modal
    function tutupModal() {
        modal.hidden = true;
        form.reset();
    }

    $("tutupModalLaporan")?.addEventListener("click", tutupModal);
    $("batalModalLaporan")?.addEventListener("click", tutupModal);

    modal?.addEventListener("click", event => {
        if (event.target === modal) {
            tutupModal();
        }
    });

    // Validasi form
    form?.addEventListener("submit", event => {
        if (!form.reportValidity()) {
            event.preventDefault();
        }
    });

    // Pencarian dan seluruh filter
    const filter = [
        $("cariLaporan"),
        $("filterKategori"),
        $("filterLokasi"),
        $("filterTipe"),
        $("filterStatus"),
        $("filterTanggal")
    ];

    const namaParameter = [
        "cari",
        "kategori",
        "lokasi",
        "tipe",
        "status",
        "tanggal"
    ];

    filter.forEach((el, index) => {
        if (!el) return;

        el.name = namaParameter[index];

        const terapkanFilter = () => {
            const params = new URLSearchParams();

            filter.forEach(input => {
                if (input && input.value.trim() !== "") {
                    params.set(input.name, input.value.trim());
                }
            });

            window.location.href =
                "kelola-laporan.php" +
                (params.toString() ? "?" + params.toString() : "");
        };

        if (index === 0 || index === 2) {
            el.addEventListener("keydown", event => {
                if (event.key === "Enter") {
                    event.preventDefault();
                    terapkanFilter();
                }
            });
        } else {
            el.addEventListener("change", terapkanFilter);
        }
    });

    // Menu admin
    $("tombolAdmin")?.addEventListener("click", event => {
        event.stopPropagation();
        $("menuAdmin")?.classList.toggle("aktif");
    });

    document.addEventListener("click", event => {
        if (!event.target.closest(".akun-admin")) {
            $("menuAdmin")?.classList.remove("aktif");
        }
    });

    // Notifikasi
    $("tombolNotifikasi")?.addEventListener("click", () => {
        alert("Belum ada notifikasi baru.");
    });
});
