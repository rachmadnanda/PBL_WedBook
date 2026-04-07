# WedBook Scanner System Documentation

## Overview

The Scanner system adalah fitur khusus untuk pengguna dengan role **scanner** yang bertugas untuk melakukan scan QR code undangan tamu di lokasi event.

Sistem ini mendukung 3 tipe user:

- **Super Admin**: Verifikasi dan mengizinkan semua event di sistem
- **Admin/Event Organizer**: Mengelola event mereka sendiri, guests, dan undangan
- **Scanner**: Scan QR code tamu dan melakukan check-in di lokasi event

## User Roles & Permissions

### 1. Super Admin (`role: 'super_admin'`)

- Akses penuh ke semua event di sistem
- Dapat membuat, edit, hapus event milik organizer manapun
- Dapat mengelola semua guest dan data check-in
- Dapat membuat scanner user baru

### 2. Admin/Event Organizer (`role: 'admin'`)

- Membuat dan mengelola event mereka sendiri
- Mengelola guest list untuk event mereka
- Membuat undangan dan template undangan
- Export laporan check-in dan souvenir
- Dapat mengassign scanner ke eventnya

### 3. Scanner (`role: 'scanner'`)

- Scan QR code undangan tamu
- Lihat dan verifikasi data tamu
- Catat check-in dan pemberian souvenir
- Lihat statistik event yang ditugaskan
- Akses terbatas hanya ke satu event yang ditugaskan

## Creating Scanner Users

### Method 1: Using Artisan Command (Recommended)

```bash
php artisan scanner:create
```

Atau dengan parameter langsung:

```bash
php artisan scanner:create \
  --name="Scanner 1" \
  --email="scanner1@example.com" \
  --password="password123" \
  --event=1
```

### Method 2: Manual Creation (Via Database)

```sql
INSERT INTO users (name, email, password, role, created_at, updated_at)
VALUES (
  'Scanner Name',
  'scanner@example.com',
  '$2y$12$...', -- bcrypt hash dari password
  'scanner',
  NOW(),
  NOW()
);

-- Assign to event
INSERT INTO event_scanners (event_id, user_id)
VALUES (1, <user_id>);
```

## Scanner Interface Features

### 1. QR Code Input

- Input QR code melalui scanner hardware atau ketik manual
- Auto-submit saat Enter ditekan
- Clear button untuk reset
- Focus button untuk focus kembali ke input

### 2. Statistics Dashboard

Menampilkan real-time statistics:

- **Total Guests**: Jumlah tamu di event
- **Checked In**: Jumlah tamu yang sudah check-in
- **Souvenir Given**: Jumlah souvenir yang dibagikan
- **Pending**: Jumlah tamu belum check-in

### 3. Event Information

- Event title dan tanggal
- Waktu event
- Lokasi venue

### 4. Recent Scans Log

- Daftar 10 scan terakhir
- Nama tamu
- Kategori tamu (Family, Friends, Colleagues)
- Status check-in
- Waktu scan dengan format "time ago"

## Scan Flow

### Single Scan Operation

Satu kali scan QR code melakukan:

1. ✓ Mark check-in status = true
2. ✓ Record check-in timestamp
3. ✓ Record souvenir received = true
4. ✓ Record souvenir timestamp
5. ✓ Log scan di ScanLog table
6. ✓ Display success message dengan nama tamu

### Error Handling

- **Guest not found**: Jika QR code tidak valid atau tidak ada di event ini
- **Already checked in**: Jika tamu sudah pernah check-in (double check-in prevention)
- **Connection error**: Jika terjadi error koneksi ke server

## Security Features

### Anti-Fraud Measures

1. **Double Check-in Prevention**: Sistem mencegah tamu check-in 2x
2. **Event-Scoped Access**: Scanner hanya bisa scan tamu di event yang ditugaskan
3. **Role-Based Access Control**: Scanner tidak bisa akses halaman admin
4. **Authorization Check**: Setiap scan divalidasi terhadap event assignment

### Data Validation

- QR code harus valid
- Guest harus ada di event yang ditugaskan
- Timestamp otomatis dicatat di server

## Database Tables

### users

```
id, name, email, password, role, created_at, updated_at
```

- `role` = 'admin' | 'scanner' | 'super_admin'

### event_scanners

```
id, event_id, user_id
```

- Links scanner user ke event yang ditugaskan

### scan_logs

```
id, guest_id, scanner_id, scan_type, scanned_at
```

- Record setiap scan yang dilakukan

### guests

```
id, event_id, name, email, qr_code, check_in_status, check_in_at, souvenir_taken, souvenir_taken_at, ...
```

## Routes

```php
// Public
Route::get('/guest/{code}', [GuestController::class, 'showByQr'])->name('guest.show');

// Authenticated & Scanner role
Route::middleware(['auth', 'role:scanner'])->group(function () {
    Route::get('/scanner', [ScannerController::class, 'index'])->name('scanner.index');
    Route::post('/scanner/checkin', [ScannerController::class, 'checkIn']);
    Route::post('/scanner/souvenir', [ScannerController::class, 'souvenir']);
    Route::post('/scanner/scan', [ScannerController::class, 'scan']);
});
```

## APIs

### POST /scanner/checkin

Check-in a guest by scanning QR code.

**Request:**

```json
{
  "qr_code": "abc123def456..."
}
```

**Success Response (200):**

```json
{
  "success": true,
  "message": "Selamat datang, [Guest Name]! Souvenir diberikan.",
  "guest": {
    "id": 1,
    "name": "John Doe",
    "category": "Family",
    "check_in_status": true,
    "souvenir_taken": true
  }
}
```

**Error Response:**

```json
{
  "error": "Guest tidak ditemukan di event ini" // 404
  "error": "Tamu sudah check-in sebelumnya" // 400
}
```

### POST /scanner/souvenir

Alias dari `/scanner/checkin` (backward compatibility).

### POST /scanner/scan

Verify QR code tanpa modifying data.

**Request:**

```json
{
  "qr_code": "abc123def456..."
}
```

**Response:**

```json
{
  "success": true,
  "guest": { ... },
  "check_in_status": true,
  "souvenir_taken": true
}
```

## Navigation

### Scanner User Navigation (Sidebar)

- Dashboard
- QR Scanner
- Settings

### Admin User Navigation (Sidebar)

- Dashboard
- Events
- Guests
- Invitation Templates
- Settings

## Testing

### 1. Create Test Scanner

```bash
php artisan scanner:create \
  --name="Test Scanner" \
  --email="test.scanner@local" \
  --password="password123"
```

### 2. Assign to Event

```bash
php artisan tinker
>>> $scanner = User::where('email', 'test.scanner@local')->first();
>>> $event = Event::first();
>>> EventScanner::create(['event_id' => $event->id, 'user_id' => $scanner->id]);
```

### 3. Test Login

- Go to `/login`
- Use scanner email/password
- Should redirect to `/scanner`
- Try to scan a guest QR code

## Troubleshooting

### Scanner sees "Unauthorized access"

- Verify user role is 'scanner' in users table
- Verify scanner is assigned to event in event_scanners table

### QR code doesn't work

- Verify QR code exists in guests table
- Verify guest belongs to the same event
- Check your QR generation is creating valid codes

### Dashboard shows wrong stats

- Clear browser cache and refresh (Ctrl+F5)
- Check guests table has correct event_id
- Verify timestamps are recorded

## Future Enhancements

- [ ] Multi-event scanner support
- [ ] Offline mode with sync
- [ ] Mobile app
- [ ] Camera QR code detection
- [ ] Advanced filtering & reporting
- [ ] Bulk scanner management UI
