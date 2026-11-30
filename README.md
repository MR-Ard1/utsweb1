# PiguraKu — UTS Pemrograman Web 1

Website katalog toko pigura berbasis PHP native dan MySQL, dilengkapi dashboard pengelolaan produk serta REST API.

- **Nama / NPM:** Muhamad Ridwan Ardiansyah / 25552011323
- **Kelas:** TIF RP 24 CID B
- **Dosen:** Nova Agustina, S.T., M.Kom.

## Fitur

- Katalog pigura dengan filter kategori dan halaman detail produk.
- Registrasi dan login akun.
- Dashboard admin/staff untuk melihat, menambah, mengubah, dan menghapus produk.
- REST API untuk autentikasi dan CRUD produk.
- Upload foto produk melalui API.

## Teknologi

- PHP native
- MySQL/MariaDB dengan PDO
- JavaScript
- Bootstrap 5

## Struktur proyek

```text
resource/
├── backend/
│   ├── auth.php
│   ├── produk.php
│   ├── config/koneksi.php
│   ├── database/piguraku.sql
│   └── uploads/
└── view/
    ├── index.php
    ├── detail.php
    ├── login.php
    ├── register.php
    ├── dashboard.php
    ├── data/
    ├── includes/
    └── asset/
docs/
├── postman/      screenshot pengujian API
└── previewWeb/   screenshot tampilan website
```

## Cara menjalankan

1. Letakkan atau clone proyek ke folder `htdocs` XAMPP.
2. Nyalakan Apache dan MySQL.
3. Buat database `piguraku`, lalu impor `resource/backend/database/piguraku.sql` melalui phpMyAdmin.
4. Sesuaikan host, username, dan password database di `resource/backend/config/koneksi.php` bila konfigurasi lokal berbeda.
5. Buka website di [http://localhost/pemweb-uts-piguraku/resource/view/index.php](http://localhost/pemweb-uts-piguraku/resource/view/index.php).

Akun admin untuk pengujian:

- **Email:** `admin@piguraku.id`
- **Password:** `admin123`

Akun baru juga dapat dibuat melalui halaman registrasi.

## Preview website

### Beranda

![Halaman beranda PiguraKu](docs/previewWeb/index.png)

### Login dan registrasi

| Login | Registrasi |
|---|---|
| ![Halaman login](docs/previewWeb/login.png) | ![Halaman registrasi](docs/previewWeb/register.png) |

### Dashboard dan pengelolaan produk

| Dashboard | Tambah produk |
|---|---|
| ![Dashboard produk](docs/previewWeb/dashboard.png) | ![Form tambah produk](docs/previewWeb/tambah_produk.png) |

| Edit produk | Konfirmasi edit |
|---|---|
| ![Form edit produk](docs/previewWeb/edit.png) | ![Konfirmasi edit produk](docs/previewWeb/konfirm_edit.png) |

## REST API

Base URL lokal:

```text
http://localhost/pemweb-uts-piguraku/resource/backend
```

Semua endpoint API mengembalikan JSON.

### Autentikasi

| Aksi | Method | Endpoint | Body |
|---|---|---|---|
| Login | POST | `auth.php?aksi=login` | JSON: `email`, `password` |
| Registrasi | POST | `auth.php?aksi=daftar` | JSON: `nama`, `email`, `password`, `konfirmasi` |
| Logout (keluar dari akun) | POST | `auth.php?aksi=keluar` | Mengakhiri sesi login |

### Produk

| Operasi | Method | Endpoint | Keterangan |
|---|---|---|---|
| Lihat semua produk | GET | `produk.php` | Tidak perlu login |
| Lihat satu produk | GET | `produk.php?id=7` | Tidak perlu login |
| Tambah produk | POST | `produk.php` | Form-data atau JSON |
| Ubah produk | PUT | `produk.php?id=7` | JSON |
| Ubah produk dengan foto | POST | `produk.php?id=7&_method=PUT` | Form-data |
| Hapus produk | DELETE | `produk.php?id=7` | Menghapus produk dengan ID 7 |

Data produk terdiri dari `nama`, `kategori`, `ukuran`, `bahan`, `warna`, `harga`, `stok`, `deskripsi`, dan `foto` (opsional). Contoh pengujian produk menggunakan ID `7`; pengujian DELETE akan menghapus produk tersebut dari database. Tambah, ubah, dan hapus memerlukan sesi login dengan role **admin** atau **staff**. Saat pengujian di Postman, gunakan cookie sesi yang diperoleh setelah login. Foto harus berformat JPG, PNG, atau WEBP, maksimal 2 MB.

### Screenshot pengujian Postman

| Pengujian | Screenshot |
|---|---|
| Login admin | ![Login admin](docs/postman/login_admin.png) |
| Login customer | ![Login customer](docs/postman/login_cust.png) |
| Logout | ![Logout](docs/postman/logout.png) |
| Akses tanpa login | ![Uji akses tanpa login](docs/postman/no_login.png) |
| Registrasi | ![Uji registrasi](docs/postman/register.png) |
| GET data produk | ![GET data produk](docs/postman/get_dataProduk.png) |
| Tambah data | ![Tambah data produk](docs/postman/tambah_data.png) |
| Edit data | ![Edit data produk](docs/postman/edit_data.png) |
| Hapus data | ![Hapus data produk](docs/postman/delete_data.png) |
