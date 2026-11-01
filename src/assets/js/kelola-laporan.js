document.addEventListener("DOMContentLoaded",()=>{
  const $=id=>document.getElementById(id), PAGE_SIZE=5;
  let page=1, editingId=null, activeMenuId=null;
  const modal=$("modalLaporan"), form=$("formLaporan"), tbody=$("daftarKelolaLaporan"), menu=$("menuAksiLaporan");
  const seed=[
    {id:1,tanggal:"2025-10-28T10:24",nama:"iPhone 13",kategori:"Handphone",lokasi:"Gedung A, Lantai 2",pelapor:"Andi Pratama",status:"Ditemukan",foto:"📱"},
    {id:2,tanggal:"2025-10-27T14:18",nama:"Tas Ransel",kategori:"Tas",lokasi:"Perpustakaan",pelapor:"Siti Nurhaliza",status:"Dilaporkan",foto:"🎒"},
    {id:3,tanggal:"2025-10-26T09:45",nama:"Laptop",kategori:"Laptop",lokasi:"Kantin",pelapor:"Budi Santoso",status:"Dalam Proses",foto:"💻"},
    {id:4,tanggal:"2025-10-25T16:32",nama:"Dompet",kategori:"Dompet",lokasi:"Gedung B, Lantai 1",pelapor:"Rina Amelia",status:"Ditemukan",foto:"👛"},
    {id:5,tanggal:"2025-10-24T11:20",nama:"Headphone",kategori:"Elektronik",lokasi:"Parkiran Motor",pelapor:"Fajar Maulana",status:"Dilaporkan",foto:"🎧"},
    {id:6,tanggal:"2025-10-23T13:15",nama:"Tumbler",kategori:"Botol Minum",lokasi:"Ruang Kelas C1",pelapor:"Dewi Lestari",status:"Selesai",foto:"🧴"},
    {id:7,tanggal:"2025-10-22T08:30",nama:"Kunci Motor",kategori:"Kunci",lokasi:"Gedung C",pelapor:"Rizky Firmansyah",status:"Ditemukan",foto:"🔑"},
    {id:8,tanggal:"2025-10-21T12:00",nama:"Buku Catatan",kategori:"Buku",lokasi:"Ruang Kelas B2",pelapor:"Nadia Putri",status:"Dilaporkan",foto:"📓"},
    {id:9,tanggal:"2025-10-20T15:40",nama:"Kartu Mahasiswa",kategori:"Dokumen",lokasi:"Kantin",pelapor:"Agus Saputra",status:"Dalam Proses",foto:"🪪"},
    {id:10,tanggal:"2025-10-19T10:10",nama:"Payung",kategori:"Aksesori",lokasi:"Lobi Gedung A",pelapor:"Maya Sari",status:"Selesai",foto:"🌂"},
    {id:11,tanggal:"2025-10-18T11:20",nama:"Flashdisk",kategori:"Elektronik",lokasi:"Lab Komputer",pelapor:"Doni Kurniawan",status:"Ditemukan",foto:"💾"},
    {id:12,tanggal:"2025-10-17T09:15",nama:"Jaket",kategori:"Pakaian",lokasi:"Aula Kampus",pelapor:"Putri Ananda",status:"Dilaporkan",foto:"🧥"},
    {id:13,tanggal:"2025-10-16T13:05",nama:"Kacamata",kategori:"Aksesori",lokasi:"Perpustakaan",pelapor:"Arif Setiawan",status:"Dalam Proses",foto:"👓"},
    {id:14,tanggal:"2025-10-15T14:25",nama:"Charger",kategori:"Elektronik",lokasi:"Kantin",pelapor:"Lia Amelia",status:"Ditemukan",foto:"🔌"},
    {id:15,tanggal:"2025-10-14T08:40",nama:"KTP",kategori:"Dokumen",lokasi:"Gerbang Kampus",pelapor:"Hendra Wijaya",status:"Selesai",foto:"🪪"},
    {id:16,tanggal:"2025-10-13T15:30",nama:"Sepatu",kategori:"Pakaian",lokasi:"Lapangan",pelapor:"Intan Permata",status:"Dilaporkan",foto:"👟"},
    {id:17,tanggal:"2025-10-12T10:50",nama:"Botol Minum",kategori:"Botol Minum",lokasi:"Ruang Kelas A3",pelapor:"Rafi Ahmad",status:"Dalam Proses",foto:"🧴"},
    {id:18,tanggal:"2025-10-11T12:35",nama:"Buku",kategori:"Buku",lokasi:"Taman Kampus",pelapor:"Vina Oktavia",status:"Ditemukan",foto:"📚"},
    {id:19,tanggal:"2025-10-10T09:00",nama:"Kartu ATM",kategori:"Dokumen",lokasi:"ATM Center",pelapor:"Dimas Prakoso",status:"Dilaporkan",foto:"💳"},
    {id:20,tanggal:"2025-10-09T16:45",nama:"Mouse Wireless",kategori:"Elektronik",lokasi:"Lab Komputer",pelapor:"Naufal Hakim",status:"Selesai",foto:"🖱️"}
  ];
  let reports;
  try {const saved=JSON.parse(localStorage.getItem("kelolaLaporan"));reports=Array.isArray(saved)&&saved.length?saved:seed;} catch {reports=seed;}
  const esc=s=>String(s??"").replace(/[&<>"']/g,c=>({"&":"&amp;","<":"&lt;",">":"&gt;",'"':"&quot;","'":"&#39;"}[c]));
  const dateOnly=v=>{const d=new Date(v);return Number.isNaN(d.getTime())?String(v||"-"):new Intl.DateTimeFormat("id-ID",{day:"2-digit",month:"2-digit",year:"numeric"}).format(d);};
  const timeOnly=v=>{const d=new Date(v);return Number.isNaN(d.getTime())?"":new Intl.DateTimeFormat("id-ID",{hour:"2-digit",minute:"2-digit",hour12:false}).format(d);};
  const statusClass=s=>s.toLowerCase().replace(/\s+/g,"-");
  function save(){localStorage.setItem("kelolaLaporan",JSON.stringify(reports));}
  function getFiltered(){
    const q=(`${$("cariLaporan").value} ${$("pencarianGlobal").value}`).toLowerCase().trim(), status=$("filterStatus").value, date=$("filterTanggal").value;
    return reports.filter(r=>{
      const hay=`${r.nama} ${r.kategori} ${r.lokasi} ${r.pelapor} ${r.status} ${r.id}`.toLowerCase();
      return (!q||hay.includes(q))&&(!status||r.status===status)&&(!date||String(r.tanggal).slice(0,10)===date);
    }).sort((a,b)=>new Date(b.tanggal)-new Date(a.tanggal));
  }
  function render(){
    const list=getFiltered(), pages=Math.max(1,Math.ceil(list.length/PAGE_SIZE));page=Math.min(page,pages);
    const rows=list.slice((page-1)*PAGE_SIZE,page*PAGE_SIZE);
    tbody.innerHTML=rows.map((r,i)=>`<tr>
      <td>${(page-1)*PAGE_SIZE+i+1}</td><td>${dateOnly(r.tanggal)}<br><span class="jam-laporan">${timeOnly(r.tanggal)}</span></td>
      <td><span class="foto-laporan">${esc(r.foto||"📦")}</span></td><td class="nama-laporan">${esc(r.nama)}</td>
      <td><span class="kategori-laporan ${r.kategori.toLowerCase()}">${esc(r.kategori)}</span></td>
      <td>${esc(r.lokasi).replace(/, /g,"<br>")}</td><td>${esc(r.pelapor)}</td>
      <td><span class="status-laporan ${statusClass(r.status)}">${esc(r.status)}</span></td>
      <td><div class="aksi-laporan"><button type="button" class="btn-lihat-laporan" title="Lihat detail" data-action="view" data-id="${r.id}"><i class="fa-regular fa-eye"></i></button><button type="button" class="btn-menu-laporan" title="Aksi lainnya" data-action="menu" data-id="${r.id}"><i class="fa-solid fa-ellipsis-vertical"></i></button></div></td>
    </tr>`).join("");
    $("pesanKosongLaporan").style.display=list.length?"none":"block";
    $("infoLaporan").textContent=list.length?`Menampilkan ${(page-1)*PAGE_SIZE+1} - ${Math.min(page*PAGE_SIZE,list.length)} dari ${list.length} laporan`:"Menampilkan 0 laporan";
    const pg=$("paginationLaporan");pg.innerHTML="";
    const btn=(label,p,selected=false,disabled=false)=>{const b=document.createElement("button");b.type="button";b.textContent=label;if(selected)b.className="selected";b.disabled=disabled;b.addEventListener("click",()=>{page=p;render();});pg.appendChild(b);};
    btn("‹",Math.max(1,page-1),false,page===1);for(let p=1;p<=pages;p++)btn(p,p,p===page);btn("›",Math.min(pages,page+1),false,page===pages);
  }
  function openModal(item=null){
    editingId=item?item.id:null;$("judulModalLaporan").textContent=item?"Edit Laporan":"Tambah Laporan";
    $("namaLaporan").value=item?.nama||"";$("kategoriLaporan").value=item?.kategori||"";$("lokasiLaporan").value=item?.lokasi||"";
    $("pelaporLaporan").value=item?.pelapor||"";$("tanggalLaporan").value=item?.tanggal||new Date().toISOString().slice(0,16);
    $("statusLaporan").value=item?.status||"Ditemukan";$("fotoLaporan").value=item?.foto||"";modal.hidden=false;hideMenu();$("namaLaporan").focus();
  }
  function closeModal(){modal.hidden=true;form.reset();editingId=null;}
  function hideMenu(){menu.hidden=true;activeMenuId=null;}
  $("tambahLaporan").addEventListener("click",()=>openModal());
  $("tutupModalLaporan").addEventListener("click",closeModal);$("batalModalLaporan").addEventListener("click",closeModal);
  modal.addEventListener("click",e=>{if(e.target===modal)closeModal();});
  form.addEventListener("submit",e=>{
    e.preventDefault();const item={nama:$("namaLaporan").value.trim(),kategori:$("kategoriLaporan").value.trim(),lokasi:$("lokasiLaporan").value.trim(),pelapor:$("pelaporLaporan").value.trim(),tanggal:$("tanggalLaporan").value,status:$("statusLaporan").value,foto:$("fotoLaporan").value.trim()||"📦"};
    if(editingId!==null)reports=reports.map(r=>r.id===editingId?{...r,...item}:r);else{item.id=reports.reduce((m,r)=>Math.max(m,Number(r.id)||0),0)+1;reports.push(item);}
    save();closeModal();page=1;render();
  });
  tbody.addEventListener("click",e=>{
    const b=e.target.closest("button[data-action]");if(!b)return;const item=reports.find(r=>Number(r.id)===Number(b.dataset.id));if(!item)return;
    if(b.dataset.action==="view"){alert(`Detail Laporan\\nNama Barang: ${item.nama}\\nKategori: ${item.kategori}\\nLokasi: ${item.lokasi}\\nPelapor: ${item.pelapor}\\nTanggal: ${String(item.tanggal).replace("T"," ")}\\nStatus: ${item.status}`);return;}
    if(b.dataset.action==="menu"){activeMenuId=item.id;const rect=b.getBoundingClientRect();menu.style.top=`${Math.min(rect.bottom+5,window.innerHeight-100)}px`;menu.style.left=`${Math.max(8,Math.min(rect.right-160,window.innerWidth-168))}px`;menu.hidden=false;}
  });
  menu.addEventListener("click",e=>{const b=e.target.closest("button[data-action]");if(!b||activeMenuId===null)return;const item=reports.find(r=>r.id===activeMenuId);if(!item)return;
    if(b.dataset.action==="edit")openModal(item);
    if(b.dataset.action==="delete"&&confirm(`Hapus laporan "${item.nama}"?`)){reports=reports.filter(r=>r.id!==activeMenuId);save();hideMenu();render();}else if(b.dataset.action!=="edit")hideMenu();
  });
  document.addEventListener("click",e=>{if(!e.target.closest(".menu-aksi-laporan")&&!e.target.closest(".btn-menu-laporan"))hideMenu();if(!e.target.closest(".akun-admin"))$("menuAdmin")?.classList.remove("aktif");});
  [$("cariLaporan"),$("pencarianGlobal")].forEach(el=>el.addEventListener("input",()=>{page=1;render();}));
  $("filterStatus").addEventListener("change",()=>{page=1;render();});
  $("filterTanggal").addEventListener("change",()=>{page=1;$("placeholderTanggal").style.display=$("filterTanggal").value?"none":"inline";render();});
  $("tombolAdmin")?.addEventListener("click",e=>{e.stopPropagation();$("menuAdmin").classList.toggle("aktif");});
  $("tombolNotifikasi")?.addEventListener("click",()=>alert("Belum ada notifikasi baru."));
  save();render();
});