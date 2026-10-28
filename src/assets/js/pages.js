document.addEventListener('DOMContentLoaded', () => {
  // Elemen navbar
  const search = document.getElementById('pencarianGlobal');
  const adminBtn = document.getElementById('tombolAdmin');
  const menu = document.getElementById('menuAdmin');
  const notif = document.getElementById('tombolNotifikasi');

  // Dropdown admin
  if (adminBtn && menu) {
    adminBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      menu.classList.toggle('aktif');
    });

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.akun-admin')) {
        menu.classList.remove('aktif');
      }
    });
  }

  // Notifikasi
  if (notif) {
    notif.addEventListener('click', () => {
      alert('Belum ada notifikasi baru.');
    });
  }

  // Elemen filter laporan
  const rows = [
    ...document.querySelectorAll('#daftarLaporan tr')
  ];

  const type = document.getElementById('filterJenis');
  const cat = document.getElementById('filterKategori');
  const status = document.getElementById('filterStatus');
  const empty = document.getElementById('pesanKosong');

  // Filter dan pencarian laporan
  function filterRows() {
    let count = 0;

    const q = (search?.value || '')
      .toLowerCase()
      .trim();

    rows.forEach((row) => {
      const text = row.textContent.toLowerCase();
      const kind = row.dataset.jenis || '';
      const category = row.cells[2]?.textContent.trim() || '';
      const state = row.cells[3]?.textContent.trim() || '';

      const ok =
        text.includes(q) &&
        (!type?.value || kind === type.value) &&
        (!cat?.value || category === cat.value) &&
        (!status?.value || state === status.value);

      row.style.display = ok ? '' : 'none';

      if (ok) {
        count++;
      }
    });

    // Pesan jika laporan tidak ditemukan
    if (empty) {
      empty.style.display = count ? 'none' : 'block';
    }
  }

  // Event pencarian dan filter
  [search, type, cat, status]
    .filter(Boolean)
    .forEach((el) => {
      el.addEventListener('input', filterRows);
    });

  document.getElementById('btnCari')
    ?.addEventListener('click', filterRows);

  // Informasi kartu admin
  document.querySelectorAll('.admin-card[data-info]')
    .forEach((card) => {
      card.addEventListener('click', (e) => {
        e.preventDefault();
        alert(card.dataset.info);
      });
    });

  // Tombol batal logout
  document.getElementById('batalLogout')
    ?.addEventListener('click', () => {
      window.location.href = 'dashboard.html';
    });

  // Tombol konfirmasi logout
  document.getElementById('konfirmasiLogout')
    ?.addEventListener('click', () => {
      window.location.href = 'login.html';
    });

  // Pagination
  document.querySelectorAll('.pagination button')
    .forEach((btn) => {
      btn.addEventListener('click', () => {
        const value = btn.textContent.trim();

        if (/^\d+$/.test(value)) {
          document.querySelectorAll('.pagination button')
            .forEach((button) => {
              button.classList.remove('selected');
            });

          btn.classList.add('selected');
        } else {
          alert('Pagination masih berupa tampilan contoh.');
        }
      });
    });
});