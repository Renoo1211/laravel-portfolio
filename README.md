# Portofolio Reno / Reno's Portfolio

[Bahasa Indonesia](#bahasa-indonesia) | [English](#english)

## Bahasa Indonesia

Website portofolio pribadi Reno, mahasiswa Sistem Informasi dan analis administrasi yang sedang membangun keahlian di bidang data analytics. Isinya profil, keahlian, pengalaman, proyek, sertifikat, dan formulir kontak dalam satu halaman.

### Fitur

- Dua bahasa: Indonesia (`/id`) dan Inggris (`/en`), bisa diganti tanpa memuat ulang halaman
- Kartu ID 3D interaktif, dengan kartu HTML biasa sebagai cadangan jika WebGL tidak tersedia
- Mode gelap dan terang
- Filter proyek berdasarkan kategori
- Penampil gambar sertifikat
- Formulir kontak yang mengirim email, dengan validasi, honeypot anti-spam, dan pembatasan jumlah kiriman
- Unduh CV

### Teknologi

- Backend: PHP dan Laravel 13
- Tampilan: Blade, CSS, dan JavaScript
- Kartu 3D: Three.js, Rapier, dan MeshLine, di-build dengan Vite
- Database lokal: SQLite (sesi, cache, dan antrean)
- Pengujian: PHPUnit
- Hosting: Vercel

### Menjalankan di lokal

Kebutuhan: PHP 8.4.1 atau lebih baru dengan ekstensi SQLite, Composer, serta Node.js 22.12 atau lebih baru.

```sh
git clone https://github.com/Renoo1211/laravel-portfolio.git
cd laravel-portfolio
composer install
npm install
php -r "copy('.env.example', '.env');"
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

Jika `php artisan migrate` menawarkan untuk membuat file database SQLite, jawab `yes`. Setelah itu buka <http://127.0.0.1:8000>.

Secara bawaan (`MAIL_MAILER=log`), pesan dari formulir kontak hanya dicatat di `storage/logs/laravel.log`. Untuk mengirim email sungguhan, isi pengaturan `MAIL_*` di `.env`. Alamat penerima bisa diganti dengan `PORTFOLIO_CONTACT_EMAIL`.

Menjalankan tes (setelah `npm run build`):

```sh
php artisan test
```

### Mengubah konten

| Konten | Lokasi |
| --- | --- |
| Pengalaman, proyek, keahlian, sertifikat, tautan sosial | `config/portfolio.php` |
| Teks antarmuka, hero, dan about | `lang/id/portfolio.php` dan `lang/en/portfolio.php` |
| Struktur halaman | `resources/views/portfolio.blade.php` |
| Kartu 3D | `resources/js/idcard.js` |
| CV | `public/assets/Reno-CV.pdf` |

## English

The personal portfolio website of Reno, an Information Systems student and administration analyst building expertise in data analytics. It presents a profile, skills, experience, projects, certificates, and a contact form on a single page.

### Features

- Two languages: Indonesian (`/id`) and English (`/en`), switchable without a page reload
- Interactive 3D ID card, with a plain HTML card as a fallback when WebGL is unavailable
- Dark and light modes
- Project filter by category
- Certificate image viewer
- Contact form that sends email, with validation, an anti-spam honeypot, and rate limiting
- CV download

### Tech stack

- Backend: PHP and Laravel 13
- Frontend: Blade, CSS, and JavaScript
- 3D card: Three.js, Rapier, and MeshLine, built with Vite
- Local database: SQLite (sessions, cache, and queue)
- Testing: PHPUnit
- Hosting: Vercel

### Running locally

Requirements: PHP 8.4.1 or newer with the SQLite extension, Composer, and Node.js 22.12 or newer.

```sh
git clone https://github.com/Renoo1211/laravel-portfolio.git
cd laravel-portfolio
composer install
npm install
php -r "copy('.env.example', '.env');"
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

If `php artisan migrate` offers to create the SQLite database file, answer `yes`. Then open <http://127.0.0.1:8000>.

By default (`MAIL_MAILER=log`), contact form messages are only written to `storage/logs/laravel.log`. To send real email, fill in the `MAIL_*` settings in `.env`. The recipient address can be changed with `PORTFOLIO_CONTACT_EMAIL`.

Running the tests (after `npm run build`):

```sh
php artisan test
```

### Editing the content

| Content | Location |
| --- | --- |
| Experience, projects, skills, certificates, social links | `config/portfolio.php` |
| Interface, hero, and about text | `lang/id/portfolio.php` and `lang/en/portfolio.php` |
| Page structure | `resources/views/portfolio.blade.php` |
| 3D card | `resources/js/idcard.js` |
| CV | `public/assets/Reno-CV.pdf` |
