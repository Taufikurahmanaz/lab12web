# lab12web

# Lab10Web

Aplikasi PHP sederhana untuk membaca dan mengelola artikel. Proyek ini menggunakan PHP, MySQL, autentikasi berbasis session, dan Fetch API untuk operasi CRUD artikel.

## Fitur

- Daftar artikel publik.
- Registrasi, login, logout, dan dashboard pengguna.
- Pengguna yang sudah login dapat menambah, mengubah, dan menghapus artikel.
- Route pengelolaan pengguna hanya untuk admin.
- Endpoint JSON artikel mendukung GET, POST, PUT, PATCH, dan DELETE.
- Form artikel menggunakan Fetch saat JavaScript aktif, dengan pengiriman form biasa sebagai fallback.
- Token CSRF melindungi operasi perubahan data.

## Persyaratan

- PHP 8.0 atau lebih baru dengan ekstensi PDO MySQL
- MySQL atau MariaDB
- Apache; `mod_rewrite` opsional
- XAMPP direkomendasikan untuk penggunaan lokal di Windows

## Menjalankan di XAMPP

1. Letakkan folder proyek di `C:\xampp\htdocs\Lab10Web`.
2. Jalankan Apache dan MySQL dari XAMPP Control Panel.
3. Buka phpMyAdmin, lalu impor `schema.sql`. Berkas ini membuat database `lab10web` beserta tabel yang dibutuhkan.
4. Untuk mengisi empat artikel contoh, impor `data-dummy.sql` setelah `schema.sql`. Seed dapat dijalankan kembali tanpa menggandakan artikel contoh.
5. Pastikan pengaturan koneksi di `config.php` sesuai:

   ```php
   define('DB_HOST', '127.0.0.1');
   define('DB_NAME', 'lab10web');
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

6. Buka [http://localhost/Lab10Web/](http://localhost/Lab10Web/) di browser. Atau jalankan `Buka Website.bat` untuk membuka aplikasi.
7. Daftar akun dari halaman **Buat akun**, lalu login untuk mengelola artikel.

Alamat `localhost` hanya dapat diakses dari komputer yang menjalankan XAMPP. Agar dapat dibuka melalui internet, aplikasi perlu dipasang pada hosting dan menggunakan domain.

### Menjadikan akun sebagai admin

Registrasi publik selalu membuat akun dengan role `user`. Setelah membuat akun, ubah rolenya melalui phpMyAdmin atau MySQL:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'email-admin@example.com';
```

Logout lalu login kembali agar role baru dimuat ke session. Admin dapat membuka route `dashboard/pengelolaan`.

## Route halaman

Semua halaman dapat diakses melalui `index.php?route=...`. Contoh: `http://localhost/Lab10Web/index.php?route=auth/login`.

| Route | Akses | Keterangan |
|---|---|---|
| `artikel` | Publik | Daftar dan baca artikel |
| `artikel/tambah` | Login | Form tambah artikel |
| `artikel/ubah&id={id}` | Login | Form ubah artikel |
| `artikel/hapus` | Login | Hapus artikel; form biasa memakai POST + CSRF |
| `auth/register` | Tamu | Registrasi akun sebagai user |
| `auth/login` | Tamu | Login |
| `auth/logout` | Login | Logout melalui POST + CSRF |
| `dashboard` | Login | Profil pengguna |
| `dashboard/pengelolaan` | Admin | Pengelolaan pengguna |

## Fetch API artikel

Endpoint berada di `api/artikel.php`. Respons menggunakan JSON dengan bentuk umum `{"data": ...}`. Daftar artikel dan detail artikel dapat dibaca tanpa login. Operasi tulis memerlukan login dan header `X-CSRF-Token`.

| Metode | Parameter | Keterangan |
|---|---|---|
| `GET` | `?id={id}` opsional | Mengambil daftar artikel atau satu artikel |
| `POST` | JSON `judul`, `isi` | Membuat artikel |
| `PUT` | JSON `id`, `judul`, `isi` | Mengganti seluruh kolom artikel |
| `PATCH` | JSON `id` dan satu atau lebih kolom | Memperbarui hanya kolom yang dikirim |
| `DELETE` | JSON `id` | Menghapus artikel |

Contoh mengambil data langsung:

```js
const response = await fetch('/Lab10Web/api/artikel.php');
const result = await response.json();
console.log(result.data);
```

Di halaman aplikasi, helper `window.ArtikelApi` dari `assets/js/artikel-api.js` menyediakan metode yang menangani Fetch dan token CSRF:

```js
const articles = await ArtikelApi.list();
const article = await ArtikelApi.get(1);

// Operasi tulis berikut memerlukan pengguna yang sudah login.
const created = await ArtikelApi.create({
    judul: 'Artikel baru',
    isi: 'Isi artikel baru.'
});
const replaced = await ArtikelApi.update(created.id, {
    judul: 'Judul pengganti',
    isi: 'Isi pengganti.'
});
const patched = await ArtikelApi.patch(created.id, {
    judul: 'Judul yang diperbarui sebagian'
});
await ArtikelApi.remove(created.id);
```

Pada antarmuka, daftar artikel diambil dan dirender dengan Fetch. Tombol **Muat ulang via Fetch** mengulangi permintaan GET. Form tambah mengirim POST menggunakan Fetch; form ubah menyediakan pilihan PUT atau PATCH; dan tombol hapus mengirim DELETE. Kesalahan API ditampilkan pada halaman.

Kode respons error yang umum: `400` untuk JSON atau ID yang tidak valid, `401` jika belum login, `403` jika token CSRF tidak valid, `404` jika artikel tidak ditemukan, dan `422` jika data artikel tidak valid.

## Struktur proyek

```text
Lab10Web/
├── api/
│   └── artikel.php
├── assets/
│   ├── js/
│   │   └── artikel-api.js
│   └── style.css
├── class/
│   ├── Auth.php
│   ├── Database.php
│   └── Form.php
├── module/
│   ├── artikel/
│   │   ├── hapus.php
│   │   ├── index.php
│   │   ├── tambah.php
│   │   └── ubah.php
│   ├── auth/
│   └── dashboard/
├── template/
├── config.php
├── data-dummy.sql
├── index.php
└── schema.sql
```
<img width="899" height="766" alt="hasil 1" src="https://github.com/user-attachments/assets/59d94c1f-4f86-4ee7-83ee-14c325e4b898" />
<img width="1516" height="798" alt="gambar 2" src="https://github.com/user-attachments/assets/78d7e550-2f72-4642-a658-8b74990741f3" />
