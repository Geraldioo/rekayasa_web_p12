# Tugas Pertemuan 13 - Keamanan Laravel

Asumsi: ditambahkan ke project CRUD Mahasiswa (Pertemuan 12). Model `Mahasiswa`, tabel `mahasiswas`,
kolom `nim, nama, email, jurusan`. Sesuaikan nama kolom jika berbeda.

## Langkah pasang
1. Salin semua file di folder ini ke project (`routes/web.php` dan `MahasiswaController.php`
   gabungkan manual kalau project kamu sudah punya isi lain).
2. Pastikan `app/Models/User.php` punya `'role'` di `$fillable`:
   `protected $fillable = ['name', 'email', 'password', 'role'];`
3. Daftarkan middleware di `bootstrap/app.php` (Laravel 11/12):
   ```php
   ->withMiddleware(function (Middleware $middleware) {
       $middleware->alias(['role' => \App\Http\Middleware\CheckRole::class]);
   })
   ```
   (Laravel 10: tambahkan `'role' => \App\Http\Middleware\CheckRole::class` di `$middlewareAliases` pada `app/Http/Kernel.php`)
4. Jalankan:
   ```
   php artisan migrate
   php artisan db:seed --class=UserSeeder
   php artisan serve
   ```
5. Akun: `admin@unpam.test / admin12345` (admin), `user@unpam.test / user12345` (user biasa).

## View AJAX (sudah disiapkan)
File `resources/views/mahasiswa/index.blade.php` sudah berisi: meta CSRF + `$.ajaxSetup` (header `X-CSRF-TOKEN`),
fungsi `esc()` anti XSS, tombol tambah/edit/hapus hanya untuk admin, dan penanganan error 422/403/419.
Jika kamu ingin mempertahankan tampilan lama, jangan timpa file itu, tapi salin 3 bagian tersebut ke view-mu.
URL AJAX memakai route web `/mahasiswa...` (bukan `/api/...`) agar kena session login + CSRF.

## Checklist screenshot laporan
1. SQL Injection: /keamanan-demo, cari `' OR '1'='1` (tampil SQL + binding) + kode controller
2. Validasi: form kosong / NIM huruf / email salah -> pesan error + kode `validate()`
3. XSS: kirim `<script>alert('XSS')</script>` -> tampil sebagai teks + kode Blade `{{ }}`, `strip_tags`, `esc()`
4. CSRF: kode `@csrf` + `X-CSRF-TOKEN`; uji Postman POST tanpa token -> 419 Page Expired
5. Auth: halaman login, password ter-hash di tabel users (phpMyAdmin), login `user` lalu tambah data -> 403
