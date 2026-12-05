# EnyaShoeCare

Website company profile dan panel administrator untuk usaha laundry dan perawatan sepatu. Pengunjung dapat melihat layanan, artikel, profil perusahaan, dan dokumentasi galeri yang dipublikasikan. Administrator mengelola konten melalui dashboard Laravel.

## Fitur

- Halaman publik Home, Services, Service Detail, About, Contact, artikel, dan galeri before-after.
- Autentikasi administrator berbasis session Laravel, password hash, pembatasan percobaan login, dan middleware admin.
- Dashboard dengan ringkasan jumlah layanan, artikel, galeri, profil, dan status layanan.
- CRUD layanan dengan pencarian, filter, pagination, validasi, serta upload dan penggantian foto.
- CRUD artikel dengan slug unik, draft/published, tanggal publikasi, dan thumbnail.
- CRUD profil perusahaan dengan satu profil aktif, data kontak dinamis, dan fallback jika profil tidak tersedia.
- CRUD galeri before-after dengan status publikasi dan unggahan foto.
- Preview/cetak dan download PDF daftar layanan.
- Seeder katalog dan konten awal yang aman dijalankan berulang.

## Teknologi

- PHP 8.3 dan Laravel 13.
- Blade, CSS, JavaScript, Vite 8, dan Tailwind CSS 4.
- SQLite (konfigurasi template) atau database Laravel lain yang didukung.
- DomPDF (`barryvdh/laravel-dompdf` 3.1.2).
- PHPUnit 12.

## Persyaratan

- PHP 8.3+ dengan ekstensi PDO SQLite, fileinfo, dan GD.
- Composer 2.
- Node.js dan npm.
- SQLite 3 CLI hanya jika menggunakan file SQL untuk import.

## Instalasi lokal

```powershell
composer install
npm install
Copy-Item .env.example .env
php artisan key:generate
```

Pastikan `.env` lokal menggunakan SQLite (jangan menimpa atau membagikan `.env` milik pengguna):

```dotenv
DB_CONNECTION=sqlite
SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
```

File database default adalah `database/database.sqlite`. Buat file tersebut jika belum ada, lalu jalankan migration dan data awal:

```powershell
New-Item -ItemType File -Force database\database.sqlite
php artisan migrate --seed
php artisan storage:link
```

Seeder membuat layanan awal, enam artikel panduan, enam galeri ilustrasi before-after berlabel jelas, serta profil perusahaan memakai informasi publik yang sudah ada pada source project. Seeder tidak membuat akun admin, password, atau credential.

### Membuat akun administrator

Jalankan command berikut. Password diminta secara tersembunyi dan dikonfirmasi; jangan menaruh password pada command line atau repository.

```powershell
php artisan admin:create --name="Nama Administrator" --email="admin@example.com"
```

Buka `/admin/login` untuk masuk. Akun dengan `is_admin` nonaktif tidak dapat login.

### Menjalankan aplikasi

Terminal pertama:

```powershell
php artisan serve
```

Terminal kedua:

```powershell
npm run dev
```

Unggahan gambar disimpan pada `storage/app/public/managed/`. Jalankan `php artisan storage:link` agar dapat diakses melalui web. Aset layanan bawaan tetap dibaca dari `public/images/services/`.

## Import database SQL

File [database/enya_shoecare.sql](database/enya_shoecare.sql) berisi skema SQLite dan data konten contoh; tidak berisi akun pengguna atau password. Untuk database baru:

```powershell
New-Item -ItemType File -Force database\database.sqlite
sqlite3 database\database.sqlite ".read database/enya_shoecare.sql"
```

SQL ini khusus SQLite. Jangan mengimpor ke MySQL/PostgreSQL. File juga mencatat migration yang sudah diterapkan; setelah import, `php artisan migrate` hanya menjalankan migration baru yang belum tercatat. Untuk database yang telah berisi data penting, lakukan backup dahulu dan gunakan migration biasa, bukan import dump ini.

## Dashboard administrator

Sidebar dashboard menyediakan Dashboard, Kelola Layanan, Kelola Artikel, Profil Perusahaan, Kelola Galeri, Laporan PDF, Lihat Website, dan Logout. Draft artikel/galeri hanya terlihat di panel admin. Hanya profil perusahaan aktif yang digunakan di halaman publik.

## Pengujian dan pemeriksaan

Test menggunakan SQLite in-memory dan tidak memerlukan database lokal:

```powershell
php artisan test
php artisan route:list
vendor\bin\pint --dirty --format agent
npm run build
```

## Bonus: kesiapan Wasmer Edge

Deployment belum disiapkan atau dijalankan. Dokumentasi resmi Wasmer menjelaskan mode WebAssembly WCGI/WASIX, bukan runtime PHP/Laravel umum; kompatibilitas PHP 8.3 beserta PDO dan ekstensi aplikasi ini belum terverifikasi. Database terkelola Wasmer hanya mencantumkan MySQL/PostgreSQL, sedangkan volume saat ini tidak direkomendasikan sebagai database karena semantik read-write-many. Sebelum deploy, perlu membuktikan runtime PHP yang kompatibel, memindahkan SQLite ke database terkelola, dan memilih penyimpanan upload yang persisten. Tidak ada konfigurasi atau deployment publik yang dibuat.

Referensi: [deployment modes](https://docs.wasmer.io/edge/learn/deployment-modes), [managed databases](https://docs.wasmer.io/edge/learn/databases), dan [persistent volumes](https://docs.wasmer.io/edge/learn/volumes).

## Keamanan repository

- Jangan commit `.env`, kredensial pribadi, password admin, API key, `vendor/`, atau `node_modules/`.
- Buat akun administrator melalui `php artisan admin:create` setelah migration.
- Sebelum rilis, periksa hasil `composer audit` dan perbarui dependency yang terdampak advisory setelah meninjau kompatibilitasnya.

## Pengembang

**mhdrflii-hub** · [GitHub](https://github.com/mhdrflii-hub/EnyaShoeCare)
