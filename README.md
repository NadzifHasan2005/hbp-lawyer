<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).








# 📋 Panduan Pengembangan — HBP Lawyer Profile Web

> Panduan ini menjelaskan langkah-langkah menambahkan konten (gambar, judul, deskripsi)
> ke website HBP melalui halaman admin, dikelompokkan berdasarkan fitur.

---

## 🗂️ Daftar Isi

- [� Grup 0 — Daftar Link Akses](#-grup-0--daftar-link-akses)
- [�🖼️ Grup A — Menambahkan Layanan (Services)](#-grup-a--menambahkan-layanan-services)
- [🏢 Grup B — Menambahkan Klien (Clients)](#-grup-b--menambahkan-klien-clients)
- [⚙️ Grup C — Persiapan Awal (Wajib Sekali)](#-grup-c--persiapan-awal-wajib-sekali)
- [🔍 Grup D — Troubleshooting Gambar Tidak Muncul](#-grup-d--troubleshooting-gambar-tidak-muncul)

---

## 🔗 Grup 0 — Daftar Link Akses

> Base URL: **`http://localhost:8000`**
> Pastikan server sudah berjalan sebelum mengakses link di bawah.

### 🌐 Halaman Publik (Pengunjung)

| Halaman | URL | Keterangan |
|---|---|---|
| 🏠 Beranda | [http://localhost:8000/home](http://localhost:8000/home) | Halaman utama website |
| ⚖️ Layanan | [http://localhost:8000/services](http://localhost:8000/services) | Daftar semua layanan hukum |
| 📖 Tentang | [http://localhost:8000/about](http://localhost:8000/about) | Profil kantor HBP |
| 👥 Tim | [http://localhost:8000/team](http://localhost:8000/team) | Daftar lawyer & konsultan |
| 🤝 Klien | [http://localhost:8000/client](http://localhost:8000/client) | Daftar klien HBP |
| 📞 Kontak | [http://localhost:8000/contact](http://localhost:8000/contact) | Informasi kontak |

---

### 🔐 Halaman Admin (Pengelola Konten)

#### Manajemen Layanan

| Aksi | URL |
|---|---|
| 📋 Daftar semua layanan | [http://localhost:8000/admin/services](http://localhost:8000/admin/services) |
| ➕ Tambah layanan baru | [http://localhost:8000/admin/services/create](http://localhost:8000/admin/services/create) |

#### Manajemen Klien

| Aksi | URL |
|---|---|
| 📋 Daftar semua klien | [http://localhost:8000/admin/clients](http://localhost:8000/admin/clients) |
| ➕ Tambah klien baru | [http://localhost:8000/admin/clients/create](http://localhost:8000/admin/clients/create) |

> 💡 **Edit & Hapus** dilakukan dari halaman daftar — klik tombol `Edit` atau `Hapus` di baris yang diinginkan.

---

> Lakukan ini **satu kali** sebelum menggunakan fitur upload gambar.

### Langkah C.1 — Jalankan Migration

Pastikan tabel database sudah dibuat:

```bash
php artisan migrate --no-interaction
```

✅ Berhasil jika muncul pesan `Nothing to migrate` atau daftar tabel yang dibuat.

---

### Langkah C.2 — Buat Storage Symlink

Agar gambar yang diupload bisa diakses dari browser:

```bash
php artisan storage:link --no-interaction
```

✅ Berhasil jika muncul folder `public/storage/` di project.

---

### Langkah C.3 — Jalankan Development Server

```bash
composer run dev
```

Atau jalankan XAMPP dan pastikan Apache aktif, lalu akses:

```
http://localhost:8000/home
```

---

## 🖼️ Grup A — Menambahkan Layanan (Services)

> Layanan akan tampil di section **"Apa yang Kami Tawarkan"** pada halaman Home.
> Maksimal **2 layanan** ditampilkan di Home — sisanya bisa dilihat di halaman `/services`.

### Langkah A.1 — Buka Halaman Admin Layanan

```
http://localhost:8000/admin/services
```

---

### Langkah A.2 — Tambah Layanan Baru

1. Klik tombol **`+ Tambah Layanan`**
2. Isi form berikut:

   | Field | Keterangan | Contoh |
   |---|---|---|
   | **Judul** | Nama layanan hukum | `Litigation` |
   | **Deskripsi** | Penjelasan singkat layanan | `Commercial Litigation, PKPU & Pailit...` |
   | **Gambar** | File JPG/PNG/WEBP, maks 2MB | *(pilih dari komputer)* |
   | **Tampilkan** | Centang agar muncul di website | ✅ dicentang |

3. Klik **`Simpan`**

---

### Langkah A.3 — Edit atau Hapus Layanan

- Klik **`Edit`** di baris layanan yang ingin diubah
- Untuk ganti gambar: pilih file baru — gambar lama otomatis terganti
- Untuk hapus gambar tanpa ganti: kosongkan input file
- Klik **`Hapus`** untuk menghapus layanan beserta gambarnya

---

### Langkah A.4 — Cek Tampilan di Home

Buka browser dan akses:

```
http://localhost:8000/home
```

> 💡 Hanya **2 layanan terbaru** yang muncul di Home.
> Untuk melihat semua layanan, klik tombol **"Baca Selengkapnya →"**

---

## 🏢 Grup B — Menambahkan Klien (Clients)

> Logo/gambar klien akan tampil di section **"Klien Kami"** pada halaman Home.

### Langkah B.1 — Buka Halaman Admin Klien

```
http://localhost:8000/admin/clients
```

---

### Langkah B.2 — Tambah Klien Baru

1. Klik tombol **`+ Tambah Klien`**
2. Isi form berikut:

   | Field | Keterangan | Contoh |
   |---|---|---|
   | **Nama Klien** | Nama perusahaan/klien | `PT. Maju Bersama` |
   | **Berkedudukan** | Lokasi/domisili klien | `Jakarta Selatan` |
   | **Deskripsi** | Keterangan singkat | `Perusahaan manufaktur sejak 2005` |
   | **Logo/Gambar** | File logo, JPG/PNG, maks 2MB | *(pilih dari komputer)* |
   | **Tampilkan** | Centang agar muncul di website | ✅ dicentang |

3. Klik **`Simpan`**

---

### Langkah B.3 — Edit atau Hapus Klien

- Klik **`Edit`** untuk mengubah data atau mengganti logo
- Klik **`Hapus`** untuk menghapus klien (logo ikut terhapus dari storage)

---

### Langkah B.4 — Cek Tampilan di Home

```
http://localhost:8000/home
```

> 💡 Scroll ke bawah ke section **"Klien Kami"** untuk melihat hasilnya.

---

## 🔍 Grup D — Troubleshooting Gambar Tidak Muncul

### ❌ Gambar sudah diupload tapi tidak tampil di browser

**Penyebab paling umum:** storage symlink belum dibuat.

```bash
php artisan storage:link --no-interaction
```

Lalu refresh browser.

---

### ❌ Gambar tidak tersimpan sama sekali

Cek apakah file ada di folder ini setelah upload:

```
storage/app/public/services/    ← untuk layanan
storage/app/public/clients/     ← untuk klien
```

Jika folder kosong, kemungkinan form tidak punya `enctype="multipart/form-data"`.
Cek file `resources/views/admin/services/create.blade.php` — pastikan tag `<form>` memiliki:

```html
<form ... enctype="multipart/form-data">
```

---

### ❌ Error saat akses halaman admin

Pastikan route admin sudah terdaftar di `routes/web.php`:

```php
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('services', \App\Http\Controllers\Admin\ServiceController::class);
    Route::resource('clients', \App\Http\Controllers\Admin\ClientController::class);
});
```

---

### ❌ Gambar lama masih tampil setelah diedit

Hard refresh browser: **`Ctrl + Shift + R`** (Windows) atau **`Cmd + Shift + R`** (Mac).

---

## 📁 Struktur File Penting

```
app/
├── Http/Controllers/Admin/
│   ├── ServiceController.php   ← logic CRUD layanan
│   └── ClientController.php    ← logic CRUD klien
├── Models/
│   ├── Service.php
│   └── Client.php

resources/views/
├── admin/
│   ├── services/
│   │   ├── index.blade.php     ← daftar layanan
│   │   ├── create.blade.php    ← form tambah
│   │   └── edit.blade.php      ← form edit
│   └── clients/
│       ├── index.blade.php
│       ├── create.blade.php
│       └── edit.blade.php
├── home.blade.php              ← halaman utama publik
└── components/layout.blade.php ← navbar & footer

storage/app/public/
├── services/                   ← gambar layanan tersimpan di sini
└── clients/                    ← logo klien tersimpan di sini
```

---

> Dibuat untuk proyek **HBP Lawyer Profile Web** · Laravel 12 · Juli 2026

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
