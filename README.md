# PBL_WedBook

Website project untuk kebutuhan PBL (Project Based Learning).

## Nama Kelompok

Kelompok **PBL WedBook**

## Anggota Kelompok

1. Achmad Daud Roichan - 244107020005
2. Muhammad Reza Firdaus - 244107020104
3. Nur Alfiyanti - 244107020055
4. Rachmad Febriananda - 244107020095

## Pedoman Memulai Project Web

Panduan ini untuk menjalankan project Laravel di local environment.

### 1. Persiapan

Pastikan sudah terpasang:

- PHP 8.2+ (disarankan lewat Laragon)
- Composer
- Node.js dan npm
- MySQL/MariaDB (jika menggunakan database lokal)

### 2. Masuk ke Folder Project Laravel

Project Laravel ada di folder:

`src/wedbook`

Contoh:

```powershell
cd src/wedbook
```

### 3. Install Dependency

```powershell
composer install
npm install
```

### 4. Konfigurasi Environment

Salin file environment lalu generate app key:

```powershell
copy .env.example .env
php artisan key:generate
```

Lalu atur konfigurasi database di file `.env`:

- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

### 5. Migrasi Database

```powershell
php artisan migrate
```

Jika ingin mengisi data awal (opsional):

```powershell
php artisan db:seed
```

### 6. Jalankan Aplikasi

Jalankan backend Laravel:

```powershell
php artisan serve
```

Jalankan Vite (frontend assets):

```powershell
npm run dev
```

Setelah itu buka browser ke URL yang tampil pada terminal (umumnya `http://127.0.0.1:8000`).

## Catatan

- Jika menggunakan Laragon, project juga bisa diakses via virtual host Laragon.
- Jalankan `php artisan config:clear` jika ada perubahan `.env` yang belum terbaca.
- Untuk update dependency di masa depan, gunakan `composer update` dan `npm update` seperlunya.