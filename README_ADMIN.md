# Patch Login + Admin — Peukan Aceh

## Cara pasang
1. **Backup dulu** folder proyek (atau commit kalau pakai git).
2. Ekstrak zip ini **ke folder utama proyek** (yang ada file `artisan`), pilih *Replace* kalau ditanya.
3. (Opsional, disarankan) tambahkan di `.env` sebelum langkah 4:
   ```
   ADMIN_EMAIL=emailmu@contoh.com
   ADMIN_PASSWORD=sandi-yang-kuat
   ```
   Kalau dilewati, akunnya: `admin@peukan.test` / `admin12345` (GANTI sebelum dipublikasikan).
4. Jalankan di terminal, di folder proyek:
   ```
   php artisan migrate
   php artisan db:seed --class=AdminSeeder
   php artisan storage:link
   php artisan optimize:clear
   ```
   Jangan jalankan `php artisan db:seed` biasa di database yang sudah terisi (seeder produk tidak aman diulang).
5. Buka `/masuk`, login, lalu masuk ke `/admin`.

## File baru
- `app/Http/Controllers/Auth/LoginController.php`
- `app/Http/Controllers/Admin/` (Dashboard, Product, Stall, Category, Concerns/AdminHelpers)
- `app/Http/Middleware/EnsureUserIsAdmin.php`
- `database/migrations/2026_12_06_000001_add_is_admin_to_users_table.php`
- `database/seeders/AdminSeeder.php`
- `resources/views/auth/login.blade.php`
- `resources/views/layouts/admin.blade.php`
- `resources/views/admin/**` (dashboard, produk, lapak, kategori)

## File lama yang diubah (kecil)
- `routes/web.php` — route login/logout dan grup `/admin`
- `bootstrap/app.php` — alias middleware `admin`, arah redirect setelah login
- `app/Models/User.php` — cast `is_admin`
- `app/Models/Product.php` — accessor `image_url`
- `database/seeders/DatabaseSeeder.php` — memanggil `AdminSeeder`
- `resources/views/layouts/app.blade.php` — menu Masuk / Admin / Keluar di header
- `resources/views/components/product-card.blade.php` dan `products/show.blade.php` — pakai gambar upload kalau ada, kalau tidak tetap gambar Pexels bawaan
