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

> Login terlebih dahulu sebelum mengakses halaman admin.

| Aksi | URL |
|---|---|
| 🔑 Login Admin | [http://localhost:8000/admin/login](http://localhost:8000/admin/login) |
| 🏠 Dashboard | [http://localhost:8000/admin](http://localhost:8000/admin) |

**Kredensial login default:**
```
Email    : admin@hbp.com
Password : admin123
```

> ⚠️ Segera ganti password setelah pertama kali login.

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
