# Portal Biodata Mahasiswa – Politeknik Prasetiya Mandiri

Aplikasi Laravel untuk modul **autentikasi** dan **manajemen biodata mahasiswa D3**.
Projek berjalan di **PHP 8.1** dan dijalankan dengan **`php artisan serve`**.

## Alamat aplikasi

```text
http://127.0.0.1:8000
```

## Akun demo

| Keterangan | Email / NIM | Kata sandi |
|---|---|---|
| Admin | `admin@ppm.ac.id` | `password` |
| Login lewat NIM | `2210512001` | `password` |
| Login lewat NIM | `2210512014` | `password` |
| Login lewat NIM | `2210512027` | `password` |

Login dapat menggunakan **email** atau **NIM**.

## Menjalankan

1. Buka Laragon, pastikan **MySQL** sudah berjalan (Apache tidak wajib).
2. Jalankan salah satu cara berikut:
   - **Cara mudah:** klik dua kali `serve.bat` di folder projek.
   - **Lewat Terminal Laragon:**
     ```bash
     cd C:\laragon\www\ppm-biodata
     php artisan serve
     ```
3. Buka `http://127.0.0.1:8000`.
4. Hentikan server dengan `Ctrl+C` di terminal.

> `serve.bat` memakai PHP 8.1 secara langsung. Jika port 8000 sedang dipakai,
> jalankan `php artisan serve --port=8001`.

## Konfigurasi lokal

| Komponen | Nilai |
|---|---|
| PHP | 8.1.10 |
| Laravel | 10.50.5 |
| Database | MySQL 8, nama database `ppm_biodata` |
| URL aplikasi | `http://127.0.0.1:8000` |

## Perintah yang berguna

Jalankan dari folder projek dengan PHP 8.1:

```bash
php artisan migrate:fresh --seed   # reset database + data contoh
php artisan storage:link           # aktifkan akses foto (sudah dilakukan)
php artisan optimize:clear         # bersihkan cache
php artisan test                   # jalankan pengujian
```

## Fitur

- Login dengan email atau NIM, proteksi CSRF, dan rate limiting.
- Logout yang menghapus session dan regenerasi token.
- Middleware `auth` melindungi seluruh halaman biodata.
- CRUD biodata: daftar, tambah, detail, edit, hapus.
- Form lengkap: NIM, nama, program studi (TI/SI/MI), jenis kelamin, tanggal lahir, nomor HP, alamat, dan foto.
- Validasi server-side, pesan error di bawah input, serta isian lama tetap tersimpan.
- Upload foto ke disk `public`, foto lama otomatis dihapus saat diganti atau dihapus.
- Pencarian nama/NIM dan konfirmasi sebelum menghapus data.
- Tampilan sederhana, responsif, tanpa dependensi font atau build tool.

## Struktur penting

```text
app/
├── Http/Controllers/
│   ├── AuthController.php
│   └── BiodataController.php
├── Http/Requests/BiodataRequest.php
└── Models/
    ├── Biodata.php
    └── User.php
database/
├── migrations/2026_12_05_000000_create_biodatas_table.php
├── seeders/DatabaseSeeder.php
└── ppm_biodata.sql
public/
└── css/app.css
resources/views/
├── auth/login.blade.php
├── biodata/{index,create,show,edit}.blade.php
├── biodata/_form.blade.php
└── layouts/app.blade.php
routes/web.php
serve.bat
```

## Alternatif: Laragon virtual host

Virtual host `http://ppm-biodata.localhost` juga tersedia jika ingin
menjalankan lewat Apache Laragon (Start All). Tidak perlu `artisan serve` untuk
cara ini.
