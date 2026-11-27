// Pengelolaan kategori barang menggunakan localStorage.
const $ = (id) => document.getElementById(id);
const daftarKategori = $("daftarKategori");
const pesanKosong = $("pesanKosong");
const tombolTambah = $("tombolTambah");
const modalKategori = $("modalKategori");
const formKategori = $("formKategori");
const judulModal = $("judulModal");
const namaKategori = $("namaKategori");
const keteranganKategori = $("keteranganKategori");
const cariKategori = $("cariKategori");
const tutupModal = $("tutupModal");
const batalModal = $("batalModal");
const tombolAdmin = $("tombolAdmin");
const menuAdmin = $("menuAdmin");
const tombolNotifikasi = $("tombolNotifikasi");

const dataAwal = [
  { id: 1, nama: "Elektronik", keterangan: "Laptop, HP, tablet, dan aksesoris elektronik." },
  { id: 2, nama: "Aksesori", keterangan: "Jam tangan, kacamata, tas, dan perhiasan." },
  { id: 3, nama: "Dokumen", keterangan: "KTM, KTP, SIM, dan kartu identitas lainnya." }
];

function baca(key, fallback) {
  try {
    const value = JSON.parse(localStorage.getItem(key));
    return value ?? fallback;
  } catch { return fallback; }
}
let kategori = baca("dataKategori", null);
if (!Array.isArray(kategori)) kategori = dataAwal;
function simpanData() {
  localStorage.setItem("dataKategori", JSON.stringify(kategori));
}
function escapeHTML(value) {
  return String(value).replace(/[&<>"']/g, c => ({
    "&":"&amp;", "<":"&lt;", ">":"&gt;", '"':"&quot;", "'":"&#39;"
  })[c]);
}
function hitungJumlah(nama) {
  const laporan = baca("daftarLaporan", []);
  return laporan.filter(item => String(item.kategori || "").toLowerCase() === nama.toLowerCase()).length;
}
function tampilkanKategori(data = kategori) {
  daftarKategori.innerHTML = "";
  pesanKosong.hidden = data.length !== 0;
  data.forEach((item, index) => {
    const tr = document.createElement("tr");
    tr.innerHTML = `
      <td>${index + 1}</td>
      <td>${escapeHTML(item.nama)}</td>
      <td>${escapeHTML(item.keterangan)}</td>
      <td>${hitungJumlah(item.nama)}</td>
      <td><div class="aksi-tabel">
        <button type="button" class="tombol-edit" data-aksi="edit" data-id="${item.id}"><i class="fa-solid fa-pen"></i> Edit</button>
        <button type="button" class="tombol-hapus" data-aksi="hapus" data-id="${item.id}"><i class="fa-solid fa-trash"></i> Hapus</button>
      </div></td>`;
    daftarKategori.appendChild(tr);
  });
}
function tutupForm() {
  modalKategori.hidden = true;
  formKategori.reset();
  delete formKategori.dataset.editId;
}
tombolTambah.addEventListener("click", () => {
  judulModal.textContent = "Tambah Kategori";
  formKategori.reset();
  delete formKategori.dataset.editId;
  modalKategori.hidden = false;
  namaKategori.focus();
});
tutupModal.addEventListener("click", tutupForm);
batalModal.addEventListener("click", tutupForm);
formKategori.addEventListener("submit", event => {
  event.preventDefault();
  const nama = namaKategori.value.trim();
  const keterangan = keteranganKategori.value.trim();
  const editId = formKategori.dataset.editId;
  if (!nama || !keterangan) return;
  if (kategori.some(item => item.nama.toLowerCase() === nama.toLowerCase() && String(item.id) !== editId)) {
    alert("Kategori tersebut sudah tersedia!");
    return;
  }
  if (editId) {
    const item = kategori.find(row => String(row.id) === editId);
    if (item) Object.assign(item, { nama, keterangan });
  } else {
    kategori.push({ id: Date.now(), nama, keterangan });
  }
  simpanData();
  tampilkanKategori();
  tutupForm();
});
daftarKategori.addEventListener("click", event => {
  const button = event.target.closest("button[data-aksi]");
  if (!button) return;
  const item = kategori.find(row => String(row.id) === button.dataset.id);
  if (!item) return;
  if (button.dataset.aksi === "edit") {
    judulModal.textContent = "Edit Kategori";
    namaKategori.value = item.nama;
    keteranganKategori.value = item.keterangan;
    formKategori.dataset.editId = item.id;
    modalKategori.hidden = false;
    namaKategori.focus();
  } else if (confirm(`Hapus kategori "${item.nama}"?`)) {
    const dipakai = baca("daftarLaporan", []).some(row =>
      String(row.kategori || "").toLowerCase() === item.nama.toLowerCase()
    );
    if (dipakai && !confirm("Kategori ini sudah digunakan dalam laporan. Tetap hapus?")) return;
    kategori = kategori.filter(row => row.id !== item.id);
    simpanData();
    tampilkanKategori();
  }
});
cariKategori.addEventListener("input", () => {
  const q = cariKategori.value.trim().toLowerCase();
  tampilkanKategori(kategori.filter(item =>
    item.nama.toLowerCase().includes(q) || item.keterangan.toLowerCase().includes(q)
  ));
});
modalKategori.addEventListener("click", event => {
  if (event.target === modalKategori) tutupForm();
});
if (tombolAdmin && menuAdmin) {
  tombolAdmin.addEventListener("click", event => {
    event.stopPropagation();
    menuAdmin.classList.toggle("aktif");
  });
  document.addEventListener("click", event => {
    if (!event.target.closest(".akun-admin")) menuAdmin.classList.remove("aktif");
  });
}
if (tombolNotifikasi) tombolNotifikasi.addEventListener("click", () => alert("Belum ada notifikasi baru."));
simpanData();
tampilkanKategori();