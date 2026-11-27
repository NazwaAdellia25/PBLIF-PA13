# Standar Penulisan Kode

Kesepakatan kelompok agar source code rapi, konsisten, mudah dibaca, dan mudah dipelihara oleh seluruh anggota tim.

## Prinsip Dasar

1. Gunakan nama variabel yang jelas. Contoh: `namaBarang`, `tanggalKehilangan`.
2. Gunakan indentasi secara konsisten (disepakati: 2 spasi).
3. Hindari nama variabel yang tidak bermakna seperti `x`, `a1`, `data2`.
4. Pisahkan struktur, tampilan, dan logika aplikasi ke file yang berbeda.
5. Gunakan komentar hanya pada bagian yang membutuhkan penjelasan.
6. Gunakan struktur folder yang konsisten (lihat README.md).
7. Hapus kode yang tidak digunakan sebelum commit.
8. Lakukan pengujian setelah melakukan perubahan, sebelum push.

## Penamaan

| Jenis | Aturan | Contoh |
|-------|--------|--------|
| Variabel dan fungsi | camelCase | `hitungJumlahLaporan` |
| File dan folder | huruf kecil, pakai tanda hubung | `daftar-barang.html` |
| Class CSS | huruf kecil, pakai tanda hubung | `kartu-barang` |
| Nama tabel database | huruf kecil, pakai garis bawah | `barang_hilang` |

## Format Pesan Commit

Format: `jenis: deskripsi singkat dalam bahasa Indonesia`

| Jenis | Kegunaan |
|-------|----------|
| `feat` | menambah fitur baru |
| `fix` | memperbaiki bug |
| `style` | perubahan tampilan atau format (tanpa ubah logika) |
| `docs` | perubahan dokumentasi |
| `refactor` | merapikan kode tanpa mengubah fungsi |
| `chore` | tugas rutin atau setup |

Contoh:

```
feat: menambahkan halaman lapor barang hilang
fix: memperbaiki validasi form login
style: memperbaiki tampilan navbar
```

## Aturan Kerja dengan Git

- Jalankan `git pull` sebelum mulai bekerja.
- Commit kecil dan bertahap, satu commit untuk satu pekerjaan.
- Jangan commit file rahasia (password, token, file `.env`).
- Jangan menimpa pekerjaan anggota lain; kalau terjadi konflik, selesaikan bersama.

> Source code bukan hanya harus dapat dijalankan, tetapi juga harus dapat dibaca dan dipahami oleh anggota tim lainnya.
