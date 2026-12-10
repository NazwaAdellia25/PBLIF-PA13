document.addEventListener("DOMContentLoaded", () => {
  const $ = (id) => document.getElementById(id);
  const tbody = $("daftarBarang");
  const modal = $("modalBarang");
  const form = $("formBarang");
  const search = $("cariBarang");
  const globalSearch = $("pencarianGlobal");
  const filterKategori = $("filterKategori");
  const filterStatus = $("filterStatus");
  const PAGE_SIZE = 6;
  let currentPage = 1;
  let editingId = null;

  const contohBarang = [
    {id:1,nama:"iPhone 13",kategori:"Handphone",lokasi:"Gedung A, Lantai 2",tanggal:"2025-10-28T10:24",status:"Ditemukan",foto:"📱"},
    {id:2,nama:"Tas Ransel",kategori:"Tas",lokasi:"Perpustakaan",tanggal:"2025-10-27T14:18",status:"Ditemukan",foto:"🎒"},
    {id:3,nama:"Laptop",kategori:"Laptop",lokasi:"Kantin",tanggal:"2025-10-26T09:45",status:"Ditemukan",foto:"💻"},
    {id:4,nama:"Dompet",kategori:"Dompet",lokasi:"Gedung B, Lantai 1",tanggal:"2025-10-25T16:32",status:"Ditemukan",foto:"👛"},
    {id:5,nama:"Headphone",kategori:"Elektronik",lokasi:"Parkiran Motor",tanggal:"2025-10-24T11:20",status:"Hilang",foto:"🎧"},
    {id:6,nama:"Tumbler",kategori:"Botol Minum",lokasi:"Ruang Kelas C1",tanggal:"2025-10-23T13:15",status:"Dikembalikan",foto:"🧴"},
    {id:7,nama:"Kunci Motor",kategori:"Kunci",lokasi:"Gedung C",tanggal:"2025-10-22T08:30",status:"Ditemukan",foto:"🔑"},
    {id:8,nama:"Buku Catatan",kategori:"Buku",lokasi:"Ruang Kelas B2",tanggal:"2025-10-21T12:00",status:"Hilang",foto:"📓"},
    {id:9,nama:"Kartu Mahasiswa",kategori:"Dokumen",lokasi:"Kantin",tanggal:"2025-10-20T15:40",status:"Dikembalikan",foto:"🪪"}
  ];
  let barang = [];
  try {
    const saved = JSON.parse(localStorage.getItem("kelolaBarang"));
    barang = Array.isArray(saved) && saved.length ? saved : contohBarang;
  } catch { barang = contohBarang; }

  function simpan() { localStorage.setItem("kelolaBarang", JSON.stringify(barang)); }
  function formatTanggal(value) {
    const d = new Date(value);
    if (Number.isNaN(d.getTime())) return value || "-";
    return new Intl.DateTimeFormat("id-ID", {day:"2-digit",month:"2-digit",year:"numeric"}).format(d) +
      "<br>" + new Intl.DateTimeFormat("id-ID", {hour:"2-digit",minute:"2-digit",hour12:false}).format(d);
  }
  function kategoriOptions() {
    const selected = filterKategori.value;
    const categories = [...new Set(barang.map(x => x.kategori).filter(Boolean))].sort((a,b)=>a.localeCompare(b));
    filterKategori.innerHTML = '<option value="">Semua Kategori</option>' + categories.map(x => `<option value="${escapeHtml(x)}">${escapeHtml(x)}</option>`).join("");
    if (categories.includes(selected)) filterKategori.value = selected;
  }
  function escapeHtml(s) {
    return String(s ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
  }
  function renderStats() {
    $("totalBarang").textContent = barang.length;
    $("jumlahDitemukan").textContent = barang.filter(x=>x.status==="Ditemukan").length;
    $("jumlahHilang").textContent = barang.filter(x=>x.status==="Hilang").length;
    $("jumlahKembali").textContent = barang.filter(x=>x.status==="Dikembalikan").length;
  }
  function filtered() {
    const q = `${search.value} ${globalSearch.value}`.toLowerCase().trim();
    return barang.filter(x => {
      const text = `${x.nama} ${x.kategori} ${x.lokasi} ${x.id} ${x.status}`.toLowerCase();
      return (!q || text.includes(q)) && (!filterKategori.value || x.kategori===filterKategori.value) && (!filterStatus.value || x.status===filterStatus.value);
    });
  }
  function render() {
    kategoriOptions(); renderStats();
    const rows = filtered();
    const pages = Math.max(1, Math.ceil(rows.length/PAGE_SIZE));
    currentPage = Math.min(currentPage,pages);
    const shown = rows.slice((currentPage-1)*PAGE_SIZE,currentPage*PAGE_SIZE);
    tbody.innerHTML = shown.map((x,i) => `<tr>
      <td>${(currentPage-1)*PAGE_SIZE+i+1}</td>
      <td><span class="foto-barang" role="img" aria-label="${escapeHtml(x.nama)}">${escapeHtml(x.foto || "📦")}</span></td>
      <td><strong>${escapeHtml(x.nama)}</strong></td>
      <td><span class="kategori-chip">${escapeHtml(x.kategori)}</span></td>
      <td>${escapeHtml(x.lokasi).replace(/, /g,"<br>")}</td>
      <td>${formatTanggal(x.tanggal)}</td>
      <td><span class="status-chip ${x.status.toLowerCase()}">${escapeHtml(x.status)}</span></td>
      <td><div class="aksi-barang">
        <button type="button" class="btn-lihat" title="Lihat detail" data-action="view" data-id="${x.id}"><i class="fa-solid fa-eye"></i></button>
        <button type="button" class="btn-edit" title="Edit barang" data-action="edit" data-id="${x.id}"><i class="fa-solid fa-pen"></i></button>
        <button type="button" class="btn-hapus" title="Hapus barang" data-action="delete" data-id="${x.id}"><i class="fa-regular fa-trash-can"></i></button>
      </div></td></tr>`).join("");
    $("pesanKosong").style.display = rows.length ? "none" : "block";
    $("infoJumlah").textContent = rows.length ? `Menampilkan ${(currentPage-1)*PAGE_SIZE+1} - ${Math.min(currentPage*PAGE_SIZE,rows.length)} dari ${rows.length} barang` : "Menampilkan 0 barang";
    const pag = $("pagination");
    pag.innerHTML = "";
    const addButton = (label,page,active=false,disabled=false) => {
      const b=document.createElement("button"); b.type="button"; b.textContent=label;
      if(active) b.className="terpilih"; b.disabled=disabled;
      b.addEventListener("click",()=>{currentPage=page;render();});
      pag.appendChild(b);
    };
    addButton("‹",Math.max(1,currentPage-1),false,currentPage===1);
    for(let p=1;p<=pages;p++) addButton(String(p),p,p===currentPage);
    addButton("›",Math.min(pages,currentPage+1),false,currentPage===pages);
  }
  function bukaModal(item=null) {
    editingId = item ? item.id : null;
    $("judulModal").textContent = item ? "Edit Barang" : "Tambah Barang";
    $("namaBarang").value = item?.nama || "";
    $("kategoriBarang").value = item?.kategori || "";
    $("lokasiBarang").value = item?.lokasi || "";
    $("tanggalBarang").value = item?.tanggal || new Date().toISOString().slice(0,16);
    $("statusBarang").value = item?.status || "Ditemukan";
    $("fotoBarang").value = item?.foto || "";
    modal.hidden = false; $("namaBarang").focus();
  }
  function tutupModal(){ modal.hidden = true; form.reset(); editingId = null; }
  $("tambahBarang").addEventListener("click",()=>bukaModal());
  $("tutupModal").addEventListener("click",tutupModal);
  $("batalModal").addEventListener("click",tutupModal);
  modal.addEventListener("click",e=>{if(e.target===modal)tutupModal();});
  form.addEventListener("submit",e=>{
    e.preventDefault();
    const item={nama:$("namaBarang").value.trim(),kategori:$("kategoriBarang").value.trim(),lokasi:$("lokasiBarang").value.trim(),tanggal:$("tanggalBarang").value,status:$("statusBarang").value,foto:$("fotoBarang").value.trim()||"📦"};
    if(editingId!==null){ barang=barang.map(x=>x.id===editingId?{...x,...item}:x); }
    else { item.id=barang.reduce((m,x)=>Math.max(m,Number(x.id)||0),0)+1; barang.unshift(item); }
    simpan(); currentPage=1; tutupModal(); render();
  });
  tbody.addEventListener("click",e=>{
    const button=e.target.closest("button[data-action]"); if(!button)return;
    const id=Number(button.dataset.id), item=barang.find(x=>Number(x.id)===id); if(!item)return;
    if(button.dataset.action==="view") alert(`Detail Barang\\nNama: ${item.nama}\\nKategori: ${item.kategori}\\nLokasi: ${item.lokasi}\\nTanggal: ${item.tanggal.replace("T"," ")}\\nStatus: ${item.status}`);
    if(button.dataset.action==="edit") bukaModal(item);
    if(button.dataset.action==="delete" && confirm(`Hapus data barang "${item.nama}"?`)){barang=barang.filter(x=>Number(x.id)!==id);simpan();render();}
  });
  [search,globalSearch].forEach(el=>el.addEventListener("input",()=>{currentPage=1;render();}));
  [filterKategori,filterStatus].forEach(el=>el.addEventListener("change",()=>{currentPage=1;render();}));
  const adminBtn=$("tombolAdmin"), menu=$("menuAdmin");
  adminBtn?.addEventListener("click",e=>{e.stopPropagation();menu.classList.toggle("aktif");});
  document.addEventListener("click",e=>{if(!e.target.closest(".akun-admin"))menu?.classList.remove("aktif");});
  $("tombolNotifikasi")?.addEventListener("click",()=>alert("Belum ada notifikasi baru."));
  simpan(); render();
});