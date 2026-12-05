# Draf Jawaban Bagian A — UTS Pemrograman Web & Web Design

---

## I. UTS PEMROGRAMAN WEB (BAGIAN A: 30%)

### Soal 1 — Konsep Request Lifecycle, Routing & Blade (Skor: 10)

Ketika mahasiswa mengakses URL `/biodata/create` melalui browser (metode `GET`), alur permintaan (*request lifecycle*) di Laravel berjalan sebagai berikut:

1. **Entry Point (`public/index.php`)**:
   Semua HTTP request masuk ke `public/index.php`, yang memuat autoloader Composer (`vendor/autoload.php`) dan menginisialisasi instance aplikasi Laravel (`bootstrap/app.php`).
2. **HTTP Kernel & Middleware**:
   Request diteruskan ke HTTP Kernel yang menjalankan middleware global dan middleware grup `web` (seperti manajemen session, dekripsi cookie, dan proteksi CSRF). Karena rute `/biodata/create` dilindungi middleware `auth`, Laravel memeriksa apakah pengguna sudah login. Jika belum, request diarahkan (*redirect*) ke `/login`.
3. **Peran Route (`routes/web.php`)**:
   Router mencocokkan URL `GET /biodata/create` dengan definisi `Route::resource('biodata', BiodataController::class)`. Route menentukan bahwa request ini harus ditangani oleh method `create()` pada `BiodataController`.
4. **Peran Controller (`app/Http/Controllers/BiodataController.php`)**:
   Method `create()` menyiapkan data awal yang dibutuhkan form (misalnya instance kosong `new Biodata()`) lalu memanggil helper `view('biodata.create', ...)` untuk mengembalikan respons HTML.
5. **Peran Blade Template (`resources/views/biodata/create.blade.php`)**:
   Blade engine mengompilasi template `.blade.php` (mewarisi layout utama `layouts/app.blade.php`, menyisipkan partial `_form.blade.php`, mengevaluasi directive seperti `@csrf`, `@error`, dan `old()`) menjadi PHP murni, merendernya menjadi HTML, lalu mengirimkannya kembali sebagai HTTP Response `200 OK` untuk ditampilkan di browser.

---

### Soal 2 — Keamanan Form Login & Hashing Password (Skor: 10)

1. **Penyebab utama error `419 PAGE EXPIRED`**:
   Laravel menerapkan proteksi **CSRF (Cross-Site Request Forgery)** pada setiap request selain `GET`/`HEAD` (seperti `POST`, `PUT`, `DELETE`) melalui middleware `VerifyCsrfToken`. Error `419 PAGE EXPIRED` terjadi karena form login tidak mengirimkan token CSRF yang valid (atau session telah kedaluwarsa), sehingga token pada request tidak cocok dengan token di session server.
2. **Directive Blade yang wajib ditambahkan di dalam `<form>`**:
   ```blade
   @csrf
   ```
   (Directive ini menghasilkan `<input type="hidden" name="_token" value="...">`.)
3. **Alasan password tidak boleh disimpan dalam plain text & Facade/Helper Laravel**:
   - **Alasan keamanan**: Jika database bocor (*data breach*) atau diakses pihak tidak berwenang, seluruh password pengguna akan langsung terbaca dan dapat disalahgunakan (termasuk *credential stuffing* ke layanan lain jika pengguna memakai password yang sama). Oleh karena itu, password harus di-*hash* satu arah (*one-way cryptographic hash* seperti Bcrypt/Argon2).
   - **Facade / Helper di Laravel**:
     - **Hashing**: `Hash::make($password)` (dari `Illuminate\Support\Facades\Hash`) atau helper `bcrypt($password)`.
     - **Verifikasi**: `Hash::check($plainPassword, $hashedPassword)` (atau otomatis dilakukan oleh `Auth::attempt()`).

---

### Soal 3 — Identifikasi & Perbaikan Kode Controller (Skor: 10)

**Identifikasi Masalah & Risiko Keamanan:**
1. **Risiko Mass Assignment melalui `$request->all()`**:
   Memanggil `Biodata::create($request->all())` sangat berbahaya karena seluruh input dari request (termasuk field yang tidak divalidasi seperti `user_id` atau kolom sensitif lain) ikut dikirim ke model. Seharusnya gunakan `$request->validated()` dan set `user_id` secara eksplisit dari `Auth::id()`.
2. **Konfigurasi `$fillable` pada Model `Biodata`**:
   `Biodata::create(...)` akan gagal melempar `MassAssignmentException` jika properti `protected $fillable` pada model `Biodata` belum mendefinisikan kolom yang diizinkan.
3. **Validasi `unique` gagal saat proses `update()`**:
   Aturan `'unique:biodatas,nim'` pada contoh kode akan menolak pembaruan data jika NIM mahasiswa tidak diubah (karena NIM tersebut dianggap sudah ada di database). Saat update, rule unique harus mengecualikan ID record yang sedang diedit menggunakan `Rule::unique('biodatas', 'nim')->ignore($biodata)`.
4. **Ketidaksesuaian field dengan spesifikasi tabel `biodatas` & upload foto**:
   Kode contoh memvalidasi `email` (yang tidak ada di tabel `biodatas`) dan belum memvalidasi/menangani field wajib lain (`program_studi`, `jenis_kelamin`, `tanggal_lahir`, `alamat`, serta file `foto` dengan `mimes:jpg,jpeg,png|max:2048` dan penyimpanan ke disk `public`).

**Perbaikan Kode:**

Pada **Model `Biodata`** (`app/Models/Biodata.php`):
```php
protected $fillable = [
    'user_id', 'nim', 'nama_lengkap', 'program_studi',
    'jenis_kelamin', 'tanggal_lahir', 'no_hp', 'alamat', 'foto',
];
```

Pada **Controller `BiodataController`** (menggunakan `Rule::unique()->ignore()` dan `$request->validated()`):
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'nim'           => ['required', 'string', 'max:20', Rule::unique('biodatas', 'nim')],
        'nama_lengkap'  => ['required', 'string', 'max:100'],
        'program_studi' => ['required', Rule::in(['TI', 'SI', 'MI'])],
        'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
        'tanggal_lahir' => ['required', 'date', 'before:today'],
        'no_hp'         => ['required', 'regex:/^[0-9]+$/', 'min:9', 'max:15'],
        'alamat'        => ['required', 'string'],
        'foto'          => ['nullable', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
    ]);

    unset($validated['foto']);
    $validated['user_id'] = Auth::id();

    if ($request->hasFile('foto')) {
        $validated['foto'] = $request->file('foto')->store('foto-biodata', 'public');
    }

    Biodata::create($validated);

    return redirect()->route('biodata.index')->with('success', 'Data berhasil disimpan');
}

// Untuk operasi update(), gunakan ignore($biodata):
// 'nim' => ['required', 'string', 'max:20', Rule::unique('biodatas', 'nim')->ignore($biodata)]
```

---

## II. UTS WEB DESIGN (BAGIAN A: 30%)

### Soal 1 — Layout Grid, Auto Layout & Responsivitas Web (Skor: 10)

1. **Fungsi Layout Grid (Columns, Gutter, Margin)**:
   - **Columns**: Membagi area kerja menjadi kolom vertikal (misalnya 12 kolom untuk Desktop `1440px` dan 4 kolom untuk Mobile `390px`) sebagai panduan penempatan dan proporsi lebar elemen agar sejajar rapi.
   - **Gutter**: Mengatur jarak antar kolom secara konsisten sehingga antar kartu, form, atau panel memiliki ruang napas (*whitespace*) yang seragam.
   - **Margin**: Memberi batas aman di sisi kiri dan kanan frame agar konten tidak menempel ke tepi layar (misalnya `64px–80px` pada Desktop, `16px–20px` pada Mobile).
2. **Fungsi Auto Layout**:
   Auto Layout mengatur susunan elemen secara dinamis (horizontal/vertikal) lengkap dengan *padding*, *gap* (jarak antar item), dan *resizing* (`Hug`, `Fixed`, `Fill container`).
3. **Menjaga konsistensi saat konten/ukuran layar berubah**:
   Saat panjang teks nama mahasiswa berubah atau tampilan berpindah dari Desktop (`1440px`, misalnya form 2 kolom) ke Mobile (`390px`, berubah menjadi 1 kolom bertumpuk), kombinasi Layout Grid dan Auto Layout memastikan jarak antar komponen tetap seragam, tombol/input otomatis menyesuaikan lebar (`Fill container`), dan tidak ada elemen yang tumpang tindih.

---

### Soal 2 — Desain Sistem, Kontras Warna & State Komponen (Skor: 10)

1. **Pentingnya kontras warna**:
   Kontras warna yang cukup antara teks, label input, tombol, dan latar belakang (mengacu standar aksesibilitas WCAG minimal rasio `4.5:1` untuk teks normal) memastikan antarmuka mudah dibaca oleh semua pengguna—termasuk pengguna dengan gangguan penglihatan atau di layar dengan tingkat kecerahan rendah. Warna kontras rendah atau terlalu gelap menyulitkan pemindaian (*scanning*) informasi dan meningkatkan kesalahan input.
2. **Minimal 3 state interaktif pada Component (Input Field / Button)**:
   - **Default**: Tampilan normal saat komponen siap digunakan (misalnya border abu-abu netral `1px` pada input, warna primer solid pada tombol).
   - **Focus**: Muncul saat pengguna mengklik/menavigasi ke input menggunakan keyboard; ditandai dengan perubahan warna border ke warna aksen/primer serta *focus ring* di sekeliling input agar posisi kursor jelas.
   - **Error**: Muncul saat validasi gagal; ditandai dengan border berwarna merah, latar belakang kemerahan tipis (opsional), dan teks pesan error di bawah input.
   - *(Tambahan opsional: **Hover** dengan warna sedikit lebih gelap saat kursor diarahkan, dan **Disabled** dengan opasitas rendah/abu-abu pudar menandakan elemen tidak aktif.)*
3. **Manfaat Color Styles & Text Styles dibandingkan pengaturan manual**:
   - **Konsistensi visual**: Seluruh halaman memakai palet warna dan skala tipografi yang seragam.
   - **Efisiensi pemeliharaan**: Mengubah satu nilai pada Style (misalnya mengganti warna primer atau ukuran font body) otomatis memperbarui seluruh komponen/halaman yang memakainya tanpa perlu edit satu per satu.
   - **Kolaborasi & *handoff* developer**: Penamaan semantik (seperti `Primary/600`, `Error/500`, `Heading/H2`, `Text/Label`) memudahkan developer menerjemahkan desain menjadi variabel CSS/token desain.

---

### Soal 3 — Evaluasi Desain Form Biodata (Skor: 10)

**Identifikasi Kelemahan UX:**
1. **Tidak ada pengelompokan (*visual chunking*) dalam 10 field sekaligus**:
   Menempatkan 10 field dalam satu kolom panjang tanpa sekat atau grid membuat beban kognitif (*cognitive load*) tinggi, form terasa melelahkan, dan sulit dipindai.
2. **Menggunakan placeholder abu-abu terang sebagai pengganti label**:
   Begitu pengguna mengetik, placeholder menghilang sehingga pengguna lupa konteks field tersebut (apalagi saat memeriksa ulang isian). Selain itu, warna abu-abu terang memiliki kontras rendah dan buruk untuk aksesibilitas/*screen reader*.
3. **Tidak menampilkan pesan validasi saat field wajib dikosongkan**:
   Pengguna tidak tahu field mana yang bermasalah atau format apa yang diharapkan (misalnya format No. HP harus angka atau ukuran maksimal foto), sehingga menimbulkan kebingungan dan frustrasi.

**Perbaikan Desain yang Harus Dilakukan:**
1. **Kelompokkan field & gunakan layout yang proporsional**:
   Bagi field ke dalam kelompok logis (misalnya *Identitas Mahasiswa*: NIM, Nama Lengkap, Program Studi, Jenis Kelamin, Tanggal Lahir; dan *Kontak & Berkas*: Nomor HP, Alamat, Foto Profil) dengan tata letak 2 kolom di Desktop dan 1 kolom di Mobile.
2. **Gunakan Label permanen yang jelas di atas setiap input**:
   Sediakan label dengan kontras warna tinggi di atas tiap field (tandai field wajib jika perlu), sementara placeholder hanya dipakai sebagai contoh format singkat (misalnya `08xxxxxxxxxx`).
3. **Tambahkan state error & pesan validasi inline**:
   Tampilkan border merah dan pesan error spesifik tepat di bawah field yang gagal validasi, serta sertakan teks bantuan (*helper text*) seperti `"JPG, JPEG, atau PNG, maksimal 2 MB"` pada area unggah foto.
