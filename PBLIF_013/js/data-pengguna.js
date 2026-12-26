document.addEventListener('DOMContentLoaded', () => {
  const key = 'dataPenggunaKampus';
  const seed = [
    {id:1,nama:'Ayu Lestari',nomor:'3123100012',peran:'Mahasiswa',email:'ayu.lestari@polibatam.ac.id',status:'Aktif'},
    {id:2,nama:'Rizky Pratama',nomor:'3123100045',peran:'Mahasiswa',email:'rizky.pratama@polibatam.ac.id',status:'Aktif'},
    {id:3,nama:'Siti Nurhaliza',nomor:'3123100078',peran:'Mahasiswa',email:'siti.nurhaliza@polibatam.ac.id',status:'Aktif'},
    {id:4,nama:'Budi Santoso',nomor:'NIP. 198705102019031012',peran:'Dosen',email:'budi.santoso@polibatam.ac.id',status:'Aktif'},
    {id:5,nama:'Rina Amelia',nomor:'3123100099',peran:'Mahasiswa',email:'rina.amelia@polibatam.ac.id',status:'Nonaktif'},
    {id:6,nama:'Fajar Maulana',nomor:'NIP. 199001232018031005',peran:'Dosen',email:'fajar.maulana@polibatam.ac.id',status:'Aktif'},
    {id:7,nama:'Dewi Anggraini',nomor:'3123100123',peran:'Mahasiswa',email:'dewi.anggraini@polibatam.ac.id',status:'Aktif'},
    {id:8,nama:'Andi Setiawan',nomor:'NIP. 198512072016071001',peran:'Admin',email:'andi.setiawan@polibatam.ac.id',status:'Aktif'}
  ];
  let users;
  try { users = JSON.parse(localStorage.getItem(key)); } catch(e) { users = null; }
  if (!Array.isArray(users)) users = seed;
  let editingId = null, page = 1;
  const perPage = 8;
  const $ = id => document.getElementById(id);
  const modal = $('modalPengguna'), form = $('formPengguna');
  const initials = name => name.split(/\s+/).slice(0,2).map(x=>x[0]).join('').toUpperCase();
  const save = () => localStorage.setItem(key, JSON.stringify(users));

  function render() {
    const q = ($('cariPengguna').value || $('pencarianGlobal').value).toLowerCase().trim();
    const role = $('filterPeran').value, status = $('filterStatus').value;
    const filtered = users.filter(u => [u.nama,u.nomor,u.email,u.peran,u.status].join(' ').toLowerCase().includes(q) && (!role || u.peran===role) && (!status || u.status===status));
    const pages = Math.max(1,Math.ceil(filtered.length/perPage)); page=Math.min(page,pages);
    $('totalPengguna').textContent=users.length;
    $('totalMahasiswa').textContent=users.filter(u=>u.peran==='Mahasiswa').length;
    $('totalDosen').textContent=users.filter(u=>u.peran==='Dosen').length;
    $('totalAdmin').textContent=users.filter(u=>u.peran==='Admin').length;
    $('daftarPengguna').innerHTML=filtered.slice((page-1)*perPage,page*perPage).map((u,i)=>`<tr>
      <td>${(page-1)*perPage+i+1}</td><td><div class="avatar">${initials(u.nama)}</div></td><td><strong>${escapeHtml(u.nama)}</strong></td><td>${escapeHtml(u.nomor)}</td>
      <td><span class="peran ${u.peran.toLowerCase()}">${escapeHtml(u.peran)}</span></td><td>${escapeHtml(u.email)}</td>
      <td><span class="status ${u.status.toLowerCase()}"><i class="fa-solid fa-circle" style="font-size:7px;margin-right:6px"></i>${u.status}</span></td>
      <td><div class="aksi"><button class="edit" data-edit="${u.id}" title="Edit"><i class="fa-solid fa-pen"></i></button><button class="hapus" data-delete="${u.id}" title="Hapus"><i class="fa-solid fa-trash"></i></button></div></td></tr>`).join('');
    $('pesanKosong').hidden=filtered.length>0;
    $('infoJumlah').textContent=filtered.length?`Menampilkan ${(page-1)*perPage+1} - ${Math.min(page*perPage,filtered.length)} dari ${filtered.length} pengguna`:'Menampilkan 0 pengguna';
    $('nomorHalaman').textContent=page;
    $('halSebelumnya').disabled=page<=1; $('halBerikutnya').disabled=page>=pages;
  }

  function escapeHtml(s){return String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}

  function openModal(user=null){
    editingId=user?.id??null;
    $('judulModal').textContent=user?'Edit Pengguna':'Tambah Pengguna';
    $('nama').value=user?.nama||'';
    $('nomorIdentitas').value=user?.nomor||'';
    $('email').value=user?.email||'';
    $('peran').value=user?.peran||'Mahasiswa';
    $('status').value=user?.status||'Aktif';
    modal.hidden=false;
    $('nama').focus();
  }

  function closeModal(){modal.hidden=true;form.reset();editingId=null;}

  $('tambahPengguna').addEventListener('click',()=>openModal());
  ['tutupModal','batalModal'].forEach(id=>$(id).addEventListener('click',closeModal));
  modal.addEventListener('click',e=>{if(e.target===modal)closeModal();});

  form.addEventListener('submit',e=>{
    e.preventDefault();
    const user={
      id:editingId??Date.now(),
      nama:$('nama').value.trim(),
      nomor:$('nomorIdentitas').value.trim(),
      email:$('email').value.trim(),
      peran:$('peran').value,
      status:$('status').value
    };
    if(editingId!==null){
      users=users.map(u=>u.id===editingId?user:u);
    }else{
      users.push(user);
    }
    save();
    closeModal();
    page=1;
    render();
  });

  $('daftarPengguna').addEventListener('click',e=>{
    const edit=e.target.closest('[data-edit]'),del=e.target.closest('[data-delete]');
    if(edit){
      openModal(users.find(u=>u.id===Number(edit.dataset.edit)));
    }
    if(del){
      const id=Number(del.dataset.delete),u=users.find(x=>x.id===id);
      if(confirm(`Hapus pengguna ${u.nama}?`)){
        users=users.filter(x=>x.id!==id);
        save();
        render();
      }
    }
  });

  ['cariPengguna','pencarianGlobal','filterPeran','filterStatus'].forEach(id=>$(id).addEventListener('input',()=>{
    page=1;
    render();
  }));

  $('halSebelumnya').addEventListener('click',()=>{
    page=Math.max(1,page-1);
    render();
  });

  $('halBerikutnya').addEventListener('click',()=>{
    page++;
    render();
  });

  $('tombolAdmin').addEventListener('click',e=>{
    e.stopPropagation();
    $('menuAdmin').classList.toggle('aktif');
  });

  document.addEventListener('click',e=>{
    if(!e.target.closest('.akun-admin'))$('menuAdmin').classList.remove('aktif');
  });

  save();
  render();
});