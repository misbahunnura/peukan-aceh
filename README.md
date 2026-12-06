<p align="center">
  <img src="docs/banner.svg" alt="Peukan Pidie - Kelompok 4 DEVORA" width="100%">
</p>

<p align="center">
  <a href="https://peukanpidie.free.je"><b>🌐 peukanpidie.free.je</b></a>
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white" alt="Tailwind CSS 4">
  <img src="https://img.shields.io/badge/Vite-7-646CFF?logo=vite&logoColor=white" alt="Vite 7">
  <img src="https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white" alt="MySQL">
</p>

## Tentang Proyek

**Peukan Pidie** adalah website pasar daring yang mempertemukan lapak UMKM di Kabupaten Pidie dengan pembeli. Pengunjung bisa menjelajahi hasil bumi, kopi, camilan tradisional, dan kuliner khas Pidie, lalu memesan langsung dari lapak yang diinginkan.

> *Peukan* berarti "pasar" dalam bahasa Aceh.

## Tim — Kelompok 4 · DEVORA

| No | Nama |
|----|------|
| 1 | Hayatun Nufus |
| 2 | [Misbahun Nura](https://github.com/misbahunnura) |

## Fitur

**Pengunjung dan pembeli**
- Beranda dengan kategori dan produk unggulan
- Katalog produk dengan pencarian dan filter kategori
- Halaman detail produk dan halaman profil lapak (lengkap dengan cerita lapak)
- Keranjang belanja
- Daftar dan masuk akun
- Favorit produk
- Ulasan dan rating produk
- Checkout, riwayat pesanan, dan pembatalan pesanan
- Profil: ubah data akun dan kata sandi

**Admin** (`/admin`)
- Dasbor ringkasan
- Kelola produk, lapak, dan kategori (termasuk unggah gambar)
- Kelola pesanan dan ubah status pesanan
- Atur tampilan beranda

## Teknologi

| Bagian | Yang dipakai |
|--------|--------------|
| Backend | Laravel 12, PHP 8.2+ |
| Frontend | Blade, Tailwind CSS 4, Vite 7 |
| Database | MySQL |

## Rancangan Database (ERD)

Diagram ERD dengan notasi Chen: persegi untuk entitas, oval untuk atribut, belah ketupat untuk relasi.

<p align="center">
  <img src="docs/erd-chen-peukan-pidie.png" alt="ERD Peukan Pidie" width="100%">
</p>

File yang bisa diedit di [draw.io](https://app.diagrams.net): [`docs/erd-chen-peukan-pidie.drawio`](docs/erd-chen-peukan-pidie.drawio)

## Cara Menjalankan di Komputer

Syarat: PHP 8.2+, Composer, Node.js, dan MySQL (bisa lewat XAMPP).

```bash
# 1. Unduh proyek
git clone https://github.com/misbahunnura/peukan-aceh.git
cd peukan-aceh

# 2. Pasang dependensi
composer install
npm install

# 3. Siapkan file .env
cp .env.example .env        # di Windows CMD: copy .env.example .env
php artisan key:generate
```

Buat database kosong bernama `peukan_aceh` di phpMyAdmin. Lalu buka `.env` dan isi akun admin yang kamu inginkan:

```env
ADMIN_EMAIL=emailmu@contoh.com
ADMIN_PASSWORD=sandi-yang-kuat
```

Lanjutkan:

```bash
# 4. Buat tabel dan isi data contoh
php artisan migrate --seed
php artisan storage:link

# 5. Build tampilan lalu jalankan
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Halaman admin ada di `/admin` setelah masuk dengan akun admin tadi.

> ⚠️ Jangan upload file `.env` ke GitHub. File itu sudah masuk `.gitignore`.

## Struktur Singkat

```
app/Http/Controllers/   Controller halaman publik dan admin
app/Models/             Model Eloquent (User, Product, Stall, Order, dst.)
database/migrations/    Struktur tabel
database/seeders/       Data contoh dan akun admin
resources/views/        Tampilan Blade
routes/web.php          Daftar rute
docs/                   Banner dan ERD
```

---

<p align="center">Dibuat oleh <b>Kelompok 4 · DEVORA</b></p>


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

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
