document.addEventListener("DOMContentLoaded",()=>{
const $=id=>document.getElementById(id);
const categories=[
{name:"Handphone",pct:35,color:"#4d8fc5",count:55,emoji:"📱"},
{name:"Tas",pct:28,color:"#78a9d2",count:44,emoji:"🎒"},
{name:"Laptop",pct:20,color:"#9bbbd8",count:31,emoji:"💻"},
{name:"Dompet",pct:10,color:"#6e9fc9",count:16,emoji:"👛"},
{name:"Elektronik",pct:7,color:"#b4cce2",count:10,emoji:"🎧"}
];
const statusData=[{name:"Laporan Baru",pct:40,color:"#4d8fc5"},{name:"Dalam Proses",pct:35,color:"#78a9d2"},{name:"Selesai",pct:25,color:"#9bbbd8"}];
const months=[{m:"Mei",v:45},{m:"Jun",v:60},{m:"Jul",v:55},{m:"Agu",v:70},{m:"Sep",v:65},{m:"Okt",v:78}];
function render(){
 const selected=$("filterKategori").value;
 const cats=selected?categories.filter(c=>c.name===selected):categories;
 const sum=cats.reduce((n,c)=>n+c.count,0);
 const total=selected?sum:156;
 $("totalLaporan").textContent=total;
 $("barangHilang").textContent=selected?Math.round(total*.5):78;
 $("barangDitemukan").textContent=selected?Math.round(total*.5):78;
 $("barangDikembalikan").textContent=selected?Math.round(total*.397):62;
 $("totalDonut").textContent=total;$("totalStatusDonut").textContent=total;
 const pctSum=cats.reduce((n,c)=>n+c.pct,0)||1;let start=0;
 const stops=cats.map(c=>{const end=start+c.pct/pctSum*100;const s=`${c.color} ${start}% ${end}%`;start=end;return s;}).join(",");
 document.querySelector(".kategori-donut").style.background=`conic-gradient(${stops})`;
 $("legendKategori").innerHTML=cats.map(c=>`<div class="legend-item"><i style="background:${c.color}"></i><span>${c.name}</span><strong>${Math.round(c.pct/pctSum*100)}%</strong></div>`).join("");
 $("legendStatus").innerHTML=statusData.map(c=>`<div class="legend-item"><i style="background:${c.color}"></i><span>${c.name}</span><strong>${c.pct}%</strong></div>`).join("");
 const max=Math.max(...months.map(x=>x.v));
 $("grafikBulanan").innerHTML=months.map(x=>`<div class="bar-col"><span class="bar-value">${x.v}</span><div class="bar" style="height:${x.v/max*75}%"></div><span class="bar-label">${x.m}</span></div>`).join("");
 const popular=[...cats].sort((a,b)=>b.count-a.count).slice(0,3);
 $("barangSering").innerHTML=popular.map((c,i)=>`<div class="barang-row"><span class="rank">${i+1}</span><span class="emoji">${c.emoji}</span><span>${c.name}</span><span class="jumlah">${selected?c.count:({Handphone:45,Tas:42,Dompet:30}[c.name]||c.count)} laporan</span></div>`).join("");
}
$("filterKategori").addEventListener("change",render);
$("refreshStatistik").addEventListener("click",()=>{render();const b=$("refreshStatistik");b.innerHTML='<i class="fa-solid fa-check"></i> Diperbarui';setTimeout(()=>b.innerHTML='<i class="fa-solid fa-arrows-rotate"></i> Refresh',1300);});
$("tanggalMulai").addEventListener("change",render);$("tanggalAkhir").addEventListener("change",render);
$("cariStatistik").addEventListener("keydown",e=>{if(e.key==="Enter"){const q=e.target.value.trim();if(q)alert("Pencarian statistik: "+q+"\nGunakan filter kategori untuk menyaring grafik.");}});
$("tombolAdmin")?.addEventListener("click",e=>{e.stopPropagation();$("menuAdmin").classList.toggle("aktif");});
document.addEventListener("click",e=>{if(!e.target.closest(".akun-admin"))$("menuAdmin")?.classList.remove("aktif");});
$("notifikasiStatistik")?.addEventListener("click",()=>alert("Belum ada notifikasi baru."));
render();
});