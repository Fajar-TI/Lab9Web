# Lab9Web
Tugas Post Test Praktikum 9

# Lab9Web - Praktikum 9: PHP Modular

Repository ini berisi hasil Praktikum Pemrograman Web 9: modularisasi program PHP
menggunakan template, function, struktur direktori, dan routing sederhana.

## Identitas

- Nama  : Fajar Dwi Santoso
- NIM   : 312510141
- Kelas : I253C

## Tujuan Project

1. Memahami modularisasi dan perbedaan `include`, `require`, `include_once`, `require_once`.
2. Membuat template (header/footer) yang dipakai bersama banyak halaman.
3. Membuat function dengan parameter dan nilai kembalian, lalu memisahkannya ke file helper.
4. Menyusun struktur direktori aplikasi PHP secara modular.
5. Menerapkan routing berbasis parameter URL dengan whitelist dan halaman 404.
6. Me-refactor aplikasi CRUD agar berjalan di struktur modular.

## Kebutuhan Perangkat

- PHP 8.1 atau lebih baru (project memakai `never`, `str_starts_with`)
- MySQL/MariaDB (XAMPP atau Laragon)
- Apache (mod_rewrite hanya untuk fitur `.htaccess` yang opsional)
- Browser dan editor kode (VS Code)

## Cara Menjalankan

1. Salin folder `Lab9Web` ke docroot web server (`htdocs` pada XAMPP).
2. Jalankan Apache dan MySQL.
3. Impor `project/database.sql` melalui phpMyAdmin (membuat database `db_latihan` dan tabel `users`).
4. Sesuaikan kredensial pada `project/config/database.php` bila perlu.
5. Buka di browser:
   - Praktik dasar : `http://localhost/Lab9Web/praktik-dasar/home.php`
   - Aplikasi CRUD : `http://localhost/Lab9Web/project/index.php`

Alternatif tanpa Apache: `cd project && php -S localhost:8000`, lalu buka `http://localhost:8000`.

## Struktur Direktori

```
Lab9Web/
├── README.md
├── JAWABAN.md                 # jawaban Pertanyaan Pemahaman (bagian L)
├── praktik-dasar/             # latihan bagian C, D, E, J (Latihan 1 dan 2)
│   ├── pesan.php, uji-include.php
│   ├── header.php, footer.php, style.css
│   ├── home.php, about.php, profil.php, kontak.php
│   ├── contoh-function.php, helpers.php
│   └── contoh-panggil.php, latihan-function.php
└── project/                   # aplikasi CRUD modular (Latihan 3 dan 4)
    ├── index.php              # router
    ├── .htaccess              # URL ringkas (opsional)
    ├── database.sql
    ├── config/database.php
    ├── views/                 # header, footer, dashboard, about, 404
    ├── helpers/functions.php
    ├── modules/user/          # list, add, edit, delete
    └── assets/                # css, js
```

## Daftar Rute

| Rute (`?page=`) | File | Keterangan |
|---|---|---|
| `dashboard` (default) | `views/dashboard.php` | Ringkasan jumlah pengguna |
| `about` | `views/about.php` | Tentang aplikasi |
| `user/list` | `modules/user/list.php` | Daftar pengguna |
| `user/add` | `modules/user/add.php` | Form tambah pengguna |
| `user/edit` | `modules/user/edit.php` | Form ubah pengguna (`&id=...`) |
| `user/delete` | `modules/user/delete.php` | Hapus pengguna (hanya POST) |
| selain di atas | `views/404.php` | Status HTTP 404 |

Contoh: `index.php?page=user/list`. Dengan `.htaccess` aktif: `/project/user/list`.

## Catatan Keamanan yang Diterapkan

- Router memakai whitelist, input `page` tidak pernah digabung langsung menjadi path file.
- Query database memakai prepared statement (PDO).
- Output ke HTML di-escape dengan `e()`.
- Tambah, ubah, hapus diproses lewat POST dengan token CSRF; hapus lewat GET ditolak (405).
- Detail error koneksi database hanya masuk log, tidak ditampilkan ke pengguna.

## Fitur Tantangan Mandiri

- Menu aktif berdasarkan rute (`isActive()` di `helpers/functions.php`, dipakai `views/header.php`).
- Pesan sukses/gagal setelah operasi CRUD (`setFlash()` / `getFlash()`).
- URL rewrite lewat `.htaccess`.
- Belum dikerjakan: pembatasan akses login (menunggu materi autentikasi).

## Langkah Praktikum

1. Menguji `include` vs `require` (`praktik-dasar/uji-include.php`).
2. Membuat template header/footer dan halaman Home, Tentang, Profil, Kontak.
3. Membuat function dan memindahkannya ke `helpers.php`.
4. Menyusun struktur direktori `project/`.
5. Membuat router whitelist dan halaman 404.
6. Memindahkan CRUD ke `modules/user/` dan menghubungkannya lewat router.
7. Menguji seluruh fitur CRUD dan rute tidak dikenal.


| (isi kendala yang kamu temui) | (isi cara mengatasinya) |
