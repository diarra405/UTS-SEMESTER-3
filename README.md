# Portal Biodata Mahasiswa – Politeknik Prasetiya Mandiri (Laravel)

Modul Autentikasi (Login/Logout) + Manajemen Biodata Mahasiswa D3.
Berisi file-file yang perlu ditambahkan ke proyek Laravel 10/11/12 baru.

## Cara pasang
```bash
composer create-project laravel/laravel ppm-biodata
cd ppm-biodata
# salin isi folder zip ini ke dalam proyek (timpa routes/web.php dan DatabaseSeeder.php)
php artisan migrate --seed
php artisan storage:link          # wajib, agar foto profil bisa tampil
php artisan serve
```
Buka http://127.0.0.1:8000/login

Akun demo: `admin@ppm.ac.id` / `password`. Kolom login juga menerima NIM: NIM yang tercatat di tabel `biodatas` dipetakan ke akun pemilik datanya (di seeder semuanya milik akun admin di atas), misalnya `2210512001` / `password`.

## Peta spesifikasi soal → file
| Spesifikasi | Lokasi |
|---|---|
| GET/POST /login, POST /logout | `routes/web.php`, `AuthController` |
| Form login: Email/NIM, Password, @csrf, area notifikasi | `resources/views/auth/login.blade.php` |
| Auth::attempt() + `session()->regenerate()` + redirect /biodata | `AuthController@login` |
| Login gagal: pesan error + `old('email')` | `AuthController@login`, view login |
| Logout: `invalidate()` + `regenerateToken()` + redirect /login | `AuthController@logout` |
| Migration tabel `biodatas` | `database/migrations/2026_12_05_000000_create_biodatas_table.php` |
| Model | `app/Models/Biodata.php` |
| Middleware `auth` pada /biodata | `routes/web.php` (grup `auth`) |
| Form lengkap (text, select, radio, date, textarea, file) | `resources/views/biodata/_form.blade.php` |
| Validasi server-side + pesan di bawah input + `old()` | `app/Http/Requests/BiodataRequest.php`, `_form.blade.php` |
| Upload foto `store('foto-biodata','public')` | `BiodataController@store/update` |
| CRUD + dialog konfirmasi hapus | `BiodataController`, `biodata/index.blade.php` |
