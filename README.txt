CARA PASANG (Laravel 11/12)
1. composer create-project laravel/laravel project_mahasiswa_bryan-G
2. Buat database MySQL: db_mahasiswa_bryan-G, lalu atur .env (DB_CONNECTION=mysql, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
3. php artisan install:api        (mengaktifkan routes/api.php)
4. Salin isi zip ini ke folder project (timpa routes/web.php)
5. php artisan migrate
6. php artisan serve  -> buka http://127.0.0.1:8000

PENGUJIAN POSTMAN (Header: Accept: application/json)
GET    /api/mahasiswa
POST   /api/mahasiswa      body JSON: {"nim":"251011700913","nama":"Bryan Gerladio","prodi":"Sistem Informasi","angkatan":2025,"ipk":3.75}
PUT    /api/mahasiswa/1    body JSON sama
DELETE /api/mahasiswa/1
