# Skema Database WedBook

Dokumen ini menjelaskan skema database PostgreSQL untuk aplikasi WedBook, yaitu sistem manajemen acara pernikahan, tamu, RSVP, pemindaian QR, dan template undangan.

## 1. Sumber Skema

Skema inti mengacu pada [001_create_wedbook_tables.sql](../database/migrations/001_create_wedbook_tables.sql).

Tabel `invitation_templates` dibuat oleh SQL tambahan berikut:

- [SETUP_INSTRUCTIONS.sql](../SETUP_INSTRUCTIONS.sql)
- [create_invitation_templates.sql](../src/wedbook/database/create_invitation_templates.sql)

Dengan demikian, database aplikasi terdiri dari tujuh tabel inti dan satu tabel ekstensi template undangan.

> Catatan: beberapa file seeder lama menggunakan struktur kolom berbeda, misalnya `events.title`, `events.slug`, `guests.email`, dan `guests.qr_code`. Kolom tersebut tidak terdapat pada migration PostgreSQL utama. Dokumentasi ini mengikuti definisi PostgreSQL pada file SQL sumber di atas.

## 2. Gambaran Umum

| Tabel | Fungsi |
|---|---|
| `users` | Menyimpan akun admin dan scanner/panitia. |
| `events` | Menyimpan informasi acara dan pemilik acara. |
| `guests` | Menyimpan data tamu dan status check-in/suvenir. |
| `rsvps` | Menyimpan konfirmasi kehadiran tamu. |
| `scan_logs` | Menyimpan riwayat pemindaian QR oleh panitia. |
| `event_scanners` | Menyimpan penugasan scanner ke acara. |
| `invitation_templates` | Menyimpan konfigurasi tampilan dan isi undangan digital. |

## 3. Diagram Relasi

```mermaid
erDiagram
    USERS ||--o{ EVENTS : memiliki
    USERS ||--o{ SCAN_LOGS : melakukan
    USERS ||--o{ EVENT_SCANNERS : ditugaskan
    EVENTS ||--o{ GUESTS : memiliki
    EVENTS ||--o{ EVENT_SCANNERS : memiliki
    EVENTS ||--o{ INVITATION_TEMPLATES : menggunakan
    GUESTS ||--o{ RSVPS : mengirim
    GUESTS ||--o{ SCAN_LOGS : dipindai

    USERS {
        BIGSERIAL id PK
        VARCHAR name
        VARCHAR email UK
        VARCHAR password
        role_type role
    }
    EVENTS {
        BIGSERIAL id PK
        BIGINT user_id FK
        VARCHAR groom_name
        VARCHAR bride_name
        DATE event_date
        VARCHAR location_name
    }
    GUESTS {
        BIGSERIAL id PK
        BIGINT event_id FK
        VARCHAR name
        VARCHAR qr_token UK
        BOOLEAN checkin_status
        BOOLEAN souvenir_status
    }
    RSVPS {
        BIGSERIAL id PK
        BIGINT guest_id FK
        attendance_status_type attendance_status
        INT total_person
    }
    SCAN_LOGS {
        BIGSERIAL id PK
        BIGINT guest_id FK
        BIGINT scanner_id FK
        scan_type_enum scan_type
        TIMESTAMP scanned_at
    }
    EVENT_SCANNERS {
        BIGSERIAL id PK
        BIGINT event_id FK
        BIGINT user_id FK
    }
    INVITATION_TEMPLATES {
        BIGSERIAL id PK
        BIGINT event_id FK
        VARCHAR template_name
        JSONB custom_fields
    }
```

Keterangan kardinalitas:

- Satu `user` dapat memiliki banyak `events`.
- Satu `event` dapat memiliki banyak `guests`, `event_scanners`, dan `invitation_templates`.
- Satu `guest` dapat memiliki banyak data `rsvps` dan `scan_logs`.
- Satu `user` dapat melakukan banyak pemindaian yang dicatat pada `scan_logs`.
- `event_scanners` berfungsi sebagai tabel penghubung antara `users` dan `events`.

## 4. Tipe ENUM

| Nama ENUM | Nilai | Kegunaan |
|---|---|---|
| `role_type` | `admin`, `scanner` | Menentukan peran akun pengguna. |
| `attendance_status_type` | `hadir`, `tidak_hadir`, `ragu` | Menentukan status RSVP tamu. |
| `scan_type_enum` | `check-in`, `souvenir` | Menentukan jenis pemindaian QR. |

## 5. Aturan Relasi dan Penghapusan

| Relasi | Aturan saat parent dihapus |
|---|---|
| `events.user_id -> users.id` | Event ikut dihapus (`ON DELETE CASCADE`). |
| `guests.event_id -> events.id` | Tamu ikut dihapus (`ON DELETE CASCADE`). |
| `rsvps.guest_id -> guests.id` | RSVP ikut dihapus (`ON DELETE CASCADE`). |
| `scan_logs.guest_id -> guests.id` | Log scan ikut dihapus (`ON DELETE CASCADE`). |
| `scan_logs.scanner_id -> users.id` | Tidak ada aturan khusus; PostgreSQL menggunakan perilaku default. |
| `event_scanners.event_id -> events.id` | Penugasan ikut dihapus (`ON DELETE CASCADE`). |
| `event_scanners.user_id -> users.id` | Penugasan ikut dihapus (`ON DELETE CASCADE`). |
| `invitation_templates.event_id -> events.id` | Template ikut dihapus (`ON DELETE CASCADE`). |

Pada SQL utama, beberapa foreign key tidak diberi `NOT NULL`, sehingga secara database nilai relasinya masih dapat bernilai `NULL`: `events.user_id`, `guests.event_id`, `rsvps.guest_id`, `scan_logs.guest_id`, `scan_logs.scanner_id`, `event_scanners.event_id`, dan `event_scanners.user_id`.

## 6. Indeks

SQL utama membuat indeks berikut untuk mempercepat pencarian QR, relasi, dan proses scanner:

| Indeks | Kolom | Tujuan |
|---|---|---|
| `idx_guest_qr_token` | `guests.qr_token` | Pencarian tamu berdasarkan token QR. |
| `idx_events_user_id` | `events.user_id` | Pencarian acara milik user. |
| `idx_guests_event_id` | `guests.event_id` | Pencarian tamu dalam acara. |
| `idx_rsvps_guest_id` | `rsvps.guest_id` | Pencarian RSVP milik tamu. |
| `idx_scan_logs_guest_id` | `scan_logs.guest_id` | Riwayat scan suatu tamu. |
| `idx_scan_logs_scanner_id` | `scan_logs.scanner_id` | Riwayat scan berdasarkan scanner. |
| `idx_event_scanners_event_id` | `event_scanners.event_id` | Daftar scanner suatu acara. |
| `idx_event_scanners_user_id` | `event_scanners.user_id` | Daftar acara suatu scanner. |
| `invitation_templates_event_id_index` | `invitation_templates.event_id` | Pencarian template berdasarkan acara. |

`users.id`, `events.id`, `guests.id`, `rsvps.id`, `scan_logs.id`, `event_scanners.id`, dan `invitation_templates.id` otomatis terindeks karena merupakan primary key. `users.email` dan `guests.qr_token` juga otomatis terindeks karena memiliki constraint `UNIQUE`.

# 7. Kamus Data

## 7.1 Tabel `users`

Menyimpan akun pengguna sistem, baik admin maupun scanner.

| Kolom | Tipe | Null | Kunci/aturan | Deskripsi |
|---|---|---:|---|---|
| `id` | `BIGSERIAL` | Tidak | PK | Identitas unik pengguna. |
| `name` | `VARCHAR(255)` | Tidak | - | Nama pengguna. |
| `email` | `VARCHAR(255)` | Tidak | UNIQUE | Email untuk login dan identifikasi akun. |
| `password` | `VARCHAR(255)` | Tidak | - | Password yang disimpan dalam bentuk hash oleh aplikasi. |
| `role` | `role_type` | Tidak | ENUM | Peran pengguna: `admin` atau `scanner`. |
| `created_at` | `TIMESTAMP` | Ya | Default waktu saat ini | Waktu pembuatan akun. |
| `updated_at` | `TIMESTAMP` | Ya | Default waktu saat ini | Waktu perubahan terakhir akun. |

## 7.2 Tabel `events`

Menyimpan detail acara yang dibuat oleh admin.

| Kolom | Tipe | Null | Kunci/aturan | Deskripsi |
|---|---|---:|---|---|
| `id` | `BIGSERIAL` | Tidak | PK | Identitas unik acara. |
| `user_id` | `BIGINT` | Ya | FK ke `users.id`, CASCADE | Pemilik atau admin acara. |
| `groom_name` | `VARCHAR(255)` | Tidak | - | Nama mempelai pria. |
| `bride_name` | `VARCHAR(255)` | Tidak | - | Nama mempelai wanita. |
| `event_date` | `DATE` | Tidak | - | Tanggal acara. |
| `location_name` | `VARCHAR(255)` | Tidak | - | Nama lokasi acara. |
| `location_maps_url` | `TEXT` | Ya | - | URL lokasi pada peta. |
| `theme` | `VARCHAR(100)` | Ya | - | Tema visual acara. |
| `created_at` | `TIMESTAMP` | Ya | Default waktu saat ini | Waktu pembuatan acara. |
| `updated_at` | `TIMESTAMP` | Ya | Default waktu saat ini | Waktu perubahan terakhir acara. |

## 7.3 Tabel `guests`

Menyimpan identitas tamu dan status layanan pada acara.

| Kolom | Tipe | Null | Kunci/aturan | Deskripsi |
|---|---|---:|---|---|
| `id` | `BIGSERIAL` | Tidak | PK | Identitas unik tamu. |
| `event_id` | `BIGINT` | Ya | FK ke `events.id`, CASCADE | Acara yang dihadiri tamu. |
| `name` | `VARCHAR(255)` | Tidak | - | Nama tamu. |
| `phone` | `VARCHAR(20)` | Ya | - | Nomor telepon tamu. |
| `category` | `VARCHAR(50)` | Ya | - | Kategori tamu, misalnya VIP, keluarga, atau teman kantor. |
| `qr_token` | `VARCHAR(255)` | Tidak | UNIQUE | Token unik yang direpresentasikan sebagai QR Code. |
| `checkin_status` | `BOOLEAN` | Ya | Default `FALSE` | Status apakah tamu sudah check-in. |
| `souvenir_status` | `BOOLEAN` | Ya | Default `FALSE` | Status apakah suvenir sudah diterima. |
| `checkin_time` | `TIMESTAMP` | Ya | - | Waktu tamu melakukan check-in. |
| `created_at` | `TIMESTAMP` | Ya | Default waktu saat ini | Waktu pembuatan data tamu. |
| `updated_at` | `TIMESTAMP` | Ya | Default waktu saat ini | Waktu perubahan terakhir data tamu. |

## 7.4 Tabel `rsvps`

Menyimpan konfirmasi kehadiran dan pesan dari tamu.

| Kolom | Tipe | Null | Kunci/aturan | Deskripsi |
|---|---|---:|---|---|
| `id` | `BIGSERIAL` | Tidak | PK | Identitas unik RSVP. |
| `guest_id` | `BIGINT` | Ya | FK ke `guests.id`, CASCADE | Tamu yang mengirim RSVP. |
| `attendance_status` | `attendance_status_type` | Tidak | ENUM | Status kehadiran: hadir, tidak hadir, atau ragu. |
| `total_person` | `INT` | Ya | Default `1` | Jumlah orang yang akan hadir. |
| `message` | `TEXT` | Ya | - | Pesan atau ucapan dari tamu. |
| `created_at` | `TIMESTAMP` | Ya | Default waktu saat ini | Waktu RSVP dibuat. |
| `updated_at` | `TIMESTAMP` | Ya | Default waktu saat ini | Waktu RSVP diubah. |

## 7.5 Tabel `scan_logs`

Menyimpan audit trail setiap pemindaian QR.

| Kolom | Tipe | Null | Kunci/aturan | Deskripsi |
|---|---|---:|---|---|
| `id` | `BIGSERIAL` | Tidak | PK | Identitas unik log scan. |
| `guest_id` | `BIGINT` | Ya | FK ke `guests.id`, CASCADE | Tamu yang QR-nya dipindai. |
| `scanner_id` | `BIGINT` | Ya | FK ke `users.id` | User/panitia yang melakukan scan. |
| `scan_type` | `scan_type_enum` | Tidak | ENUM | Jenis scan: `check-in` atau `souvenir`. |
| `scanned_at` | `TIMESTAMP` | Ya | Default waktu saat ini | Waktu pemindaian dilakukan. |

## 7.6 Tabel `event_scanners`

Tabel penghubung untuk menetapkan user scanner ke acara tertentu.

| Kolom | Tipe | Null | Kunci/aturan | Deskripsi |
|---|---|---:|---|---|
| `id` | `BIGSERIAL` | Tidak | PK | Identitas unik penugasan. |
| `event_id` | `BIGINT` | Ya | FK ke `events.id`, CASCADE | Acara tempat scanner ditugaskan. |
| `user_id` | `BIGINT` | Ya | FK ke `users.id`, CASCADE | User yang ditugaskan sebagai scanner. |

> SQL PostgreSQL utama belum memberi `UNIQUE (event_id, user_id)`. Artinya, kombinasi acara dan scanner yang sama secara teknis masih dapat tersimpan lebih dari satu kali.

## 7.7 Tabel `invitation_templates`

Menyimpan pengaturan tampilan dan isi undangan digital untuk suatu acara.

| Kolom | Tipe | Null | Kunci/aturan | Deskripsi |
|---|---|---:|---|---|
| `id` | `BIGSERIAL` | Tidak | PK | Identitas unik template. |
| `event_id` | `BIGINT` | Tidak | FK ke `events.id`, CASCADE | Acara yang menggunakan template. |
| `template_name` | `VARCHAR(255)` | Ya | Default `Default` | Nama template. |
| `message` | `TEXT` | Ya | Default pesan undangan | Isi pesan undangan. |
| `background_color` | `VARCHAR(7)` | Ya | Default `#ffffff` | Warna latar belakang dalam format hex. |
| `text_color` | `VARCHAR(7)` | Ya | Default `#1a1a1a` | Warna teks dalam format hex. |
| `accent_color` | `VARCHAR(7)` | Ya | Default `#d4b88c` | Warna aksen dalam format hex. |
| `custom_fields` | `JSONB` | Ya | - | Data konfigurasi tambahan berbentuk JSON. |
| `include_qr_code` | `BOOLEAN` | Ya | Default `TRUE` | Menentukan apakah QR Code ditampilkan. |
| `include_map_link` | `BOOLEAN` | Ya | Default `TRUE` | Menentukan apakah tautan peta ditampilkan. |
| `created_at` | `TIMESTAMP` | Ya | - | Waktu pembuatan template. |
| `updated_at` | `TIMESTAMP` | Ya | - | Waktu perubahan terakhir template. |

## 8. Catatan Implementasi

1. `qr_token` adalah identitas QR yang harus unik untuk setiap tamu.
2. `scan_logs` menyimpan histori aktivitas, sedangkan `guests.checkin_status` dan `guests.souvenir_status` menyimpan status terkini yang cepat dibaca aplikasi.
3. Penghapusan event akan menghapus data tamu, RSVP, log scan, penugasan scanner, dan template yang terkait karena penggunaan `ON DELETE CASCADE`.
4. Migration Laravel menambahkan kolom `template_image`, `qr_position`, dan `guest_name_position` pada `invitation_templates`. Kolom tersebut belum ada pada SQL PostgreSQL terpisah, sehingga perlu disamakan apabila SQL terpisah digunakan sebagai sumber instalasi database.
5. Migration Laravel untuk `rsvps` hanya mendefinisikan `hadir` dan `tidak_hadir`, sedangkan SQL PostgreSQL utama juga mendefinisikan `ragu`. Nilai ENUM perlu diselaraskan jika kedua jalur migration masih digunakan.
