//  MENGAMBIL ELEMEN HTML
const daftarKategori = document.getElementById("daftarKategori");
const pesanKosong = document.getElementById("pesanKosong");
const tombolTambah = document.getElementById("tombolTambah");
const modalKategori = document.getElementById("modalKategori");
const formKategori = document.getElementById("formKategori");
const judulModal = document.getElementById("judulModal");
const namaKategori = document.getElementById("namaKategori");
const keteranganKategori = document.getElementById("keteranganKategori");
const cariKategori = document.getElementById("cariKategori");
const tutupModal = document.getElementById("tutupModal");
const batalModal = document.getElementById("batalModal");


// DATA AWAL KATEGORI

const dataAwal = [
    {
        id: 1,
        nama: "Elektronik",
        keterangan: "Laptop, HP, tablet, dan aksesoris elektronik.",
        jumlah: 1
    },
    {
        id: 2,
        nama: "Aksesori",
        keterangan: "Jam tangan, kacamata, tas, dan perhiasan.",
        jumlah: 8
    },
    {
        id: 3,
        nama: "Dokumen",
        keterangan: "KTM, KTP, SIM, dan kartu identitas lainnya.",
        jumlah: 2
    },
    
   
];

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


// MENYIMPAN DAN MENGAMBIL DATA

let kategori = JSON.parse(localStorage.getItem("dataKategori"));

if (!Array.isArray(kategori) || kategori.length === 0) {
    kategori = [...dataAwal];
    simpanData();
}

let idEdit = null;

function simpanData() {
    localStorage.setItem("dataKategori", JSON.stringify(kategori));
}


//  MENAMPILKAN KATEGORI

function tampilkanKategori(data = kategori) {

    daftarKategori.innerHTML = "";

    if (data.length === 0) {
        pesanKosong.hidden = false;
        return;
    }

    pesanKosong.hidden = true;

    data.forEach((item, index) => {

        const baris = document.createElement("tr");

        baris.innerHTML = `
            <td>${index + 1}</td>
            <td>${escapeHTML(item.nama)}</td>
            <td>${escapeHTML(item.keterangan)}</td>
            <td>${item.jumlah}</td>

            <td>
                <div class="aksi-tabel">

                    <button type="button"
                            class="tombol-edit"
                            data-aksi="edit"
                            data-id="${item.id}">
                        <i class="fa-solid fa-pen"></i>
                        Edit
                    </button>

                    <button type="button"
                            class="tombol-hapus"
                            data-aksi="hapus"
                            data-id="${item.id}">
                        <i class="fa-solid fa-trash"></i>
                        Hapus
                    </button>

                </div>
            </td>
        `;

        daftarKategori.appendChild(baris);
    });
}

// Mengamankan teks yang ditampilkan
function escapeHTML(teks) {
    return String(teks).replace(/[&<>"']/g, karakter => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#39;"
    })[karakter]);
}


// MEMBUKA FORM TAMBAH
tombolTambah.addEventListener("click", function () {

    idEdit = null;

    judulModal.textContent = "Tambah Kategori";

    formKategori.reset();

    modalKategori.hidden = false;

    namaKategori.focus();
});


// MENUTUP FORM


function tutupForm() {
    modalKategori.hidden = true;
    formKategori.reset();
    idEdit = null;
}

tutupModal.addEventListener("click", tutupForm);
batalModal.addEventListener("click", tutupForm);


//  MENAMBAH DAN MENGEDIT KATEGORI

formKategori.addEventListener("submit", function (event) {

    event.preventDefault();

    const nama = namaKategori.value.trim();
    const keterangan = keteranganKategori.value.trim();

    if (!nama || !keterangan) {
        alert("Nama dan keterangan wajib diisi!");
        return;
    }

    // Memeriksa kategori yang sama
    const namaSama = kategori.some(item =>
        item.nama.toLowerCase() === nama.toLowerCase() &&
        item.id !== idEdit
    );

    if (namaSama) {
        alert("Kategori tersebut sudah tersedia!");
        return;
    }

    if (idEdit === null) {

        // CREATE: menambah kategori
        kategori.push({
            id: Date.now(),
            nama: nama,
            keterangan: keterangan,
            jumlah: 0
        });

        alert("Kategori berhasil ditambahkan!");

    } else {

        // UPDATE: memperbarui kategori
        const index = kategori.findIndex(item => item.id === idEdit);

        if (index !== -1) {
            kategori[index].nama = nama;
            kategori[index].keterangan = keterangan;
        }

        alert("Kategori berhasil diperbarui!");
    }

    simpanData();
    tampilkanKategori();

    tutupForm();
});


// EDIT DAN HAPUS KATEGORI


daftarKategori.addEventListener("click", function (event) {

    const tombol = event.target.closest("button");

    if (!tombol) return;

    const id = Number(tombol.dataset.id);
    const aksi = tombol.dataset.aksi;

    const item = kategori.find(data => data.id === id);

    if (!item) return;

    if (aksi === "edit") {

        // Mengisi form dengan data lama
        idEdit = id;

        judulModal.textContent = "Edit Kategori";

        namaKategori.value = item.nama;
        keteranganKategori.value = item.keterangan;

        modalKategori.hidden = false;

        namaKategori.focus();
    }

    if (aksi === "hapus") {

        const yakin = confirm(
            "Apakah kamu yakin ingin menghapus kategori " + item.nama + "?"
        );

        if (yakin) {

            kategori = kategori.filter(data => data.id !== id);

            simpanData();
            cariKategori.dispatchEvent(new Event("input"));

            alert("Kategori berhasil dihapus!");
        }
    }

});

//  PENCARIAN KATEGORI

cariKategori.addEventListener("input", function () {

    const kataKunci = cariKategori.value.toLowerCase();

    const hasil = kategori.filter(item =>
        item.nama.toLowerCase().includes(kataKunci) ||
        item.keterangan.toLowerCase().includes(kataKunci)
    );

    tampilkanKategori(hasil);
});


// MENUTUP MODAL KLIK AREA LUAR


modalKategori.addEventListener("click", function (event) {

    if (event.target === modalKategori) {
        tutupForm();
    }

});


tampilkanKategori();