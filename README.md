# PiguraKu — UTS Pemrograman Web 1

Website toko pigura (PHP native + MySQL + Bootstrap 5) beserta CRUD REST API.

- **Nama / NPM** : Muhamad Ridwan Ardiansyah / 25552011323
- **Kelas**      : TIF RP 24 CID B
- **Dosen**      : Nova Agustina, S.T., M.Kom.

Project 1 (website) dan Project 2 (CRUD API) berada di repository yang sama.

## Struktur folder

```
resource/
├── backend/
│   ├── config/koneksi.php      koneksi database (PDO)
│   ├── database/piguraku.sql   struktur tabel + data dummy
│   ├── auth.php                API login / daftar / keluar
│   ├── produk.php              CRUD API produk
│   └── uploads/                foto produk (dibuat otomatis)
└── view/
    ├── index.php               Halaman Utama (informasi perusahaan + koleksi)
    ├── detail.php              Halaman Detail Informasi (detail.php?id=...)
    ├── login.php               Halaman Login
    ├── register.php            Halaman Registrasi
    ├── dashboard.php           Halaman Menu Utama (setelah login)
    ├── includes/               header, navbar, footer, fungsi bantu
    └── asset/                  css, js, img
docs/                           screenshot untuk README
```

## Cara menjalankan

1. Salin folder proyek ke `htdocs` (XAMPP) lalu nyalakan **Apache** dan **MySQL**.
2. Buka phpMyAdmin → **Import** → pilih `resource/backend/database/piguraku.sql`.
3. Sesuaikan akun database di `resource/backend/config/koneksi.php` bila perlu (default: `root`, tanpa password).
4. Buka `http://localhost/pemweb-uts-piguraku/resource/view/index.php`.

Akun uji coba: **admin@piguraku.id** / **admin123** (atau daftar akun baru lewat halaman Registrasi).

## Project 1 — Website

| Halaman | File | Keterangan |
|---|---|---|
| Halaman Utama | `index.php` | Tentang, koleksi produk (filter kategori), cara pesan, kontak |
| Detail Informasi | `detail.php?id=` | Tampil saat salah satu produk dipilih di Halaman Utama |
| Login | `login.php` | Validasi JavaScript dengan percabangan `if`, lalu dicek server |
| Registrasi | `register.php` | Validasi JavaScript + server, password di-hash |
| Menu Utama | `dashboard.php` | Hanya bisa dibuka setelah login; kelola produk (CRUD) |

Footer di semua halaman: `@Copyright by 25552011323_MUHAMAD RIDWAN ARDIANSYAH_TIF RP 24 CID B`

### Screenshot

| Halaman Utama | Detail Informasi |
|---|---|
| ![Halaman Utama](docs/01-halaman-utama.png) | ![Detail](docs/02-detail.png) |

| Login | Registrasi |
|---|---|
| ![Login](docs/03-login.png) | ![Registrasi](docs/04-registrasi.png) |

| Menu Utama (setelah login) |
|---|
| ![Menu Utama](docs/05-menu-utama.png) |

## Project 2 — CRUD API (`backend/produk.php`)

Semua respons berupa JSON. Tambah/ubah/hapus wajib login (session); lihat data terbuka.

| Operasi | Method | Endpoint | Body |
|---|---|---|---|
| Read (semua) | GET | `produk.php` | - |
| Read (satu) | GET | `produk.php?id=1` | - |
| Create | POST | `produk.php` | form-data / JSON: nama, kategori, ukuran, bahan, warna, harga, stok, deskripsi, foto (opsional) |
| Update | PUT | `produk.php?id=1` | JSON; atau POST `?id=1&_method=PUT` bila membawa foto |
| Delete | DELETE | `produk.php?id=1` | - |

Login untuk API: `POST backend/auth.php?aksi=login` dengan JSON `{"email","password"}`.

### Hasil uji (Postman / Bruno)

| Operasi | Screenshot |
|---|---|
| Login | ![Login](docs/api-01-login.png) |
| Create | ![Create](docs/api-02-create.png) |
| Read | ![Read](docs/api-03-read.png) |
| Update | ![Update](docs/api-04-update.png) |
| Delete | ![Delete](docs/api-05-delete.png) |
# utsweb1
