# WedBook WhatsApp Service

Service ini menjalankan WhatsApp Web lewat `whatsapp-web.js` dan menerima request dari Laravel.

## Cara menjalankan

```bash
cd whatsapp-service
npm install
npm start
```

Scan QR yang muncul di terminal memakai WhatsApp di HP. Setelah login, buka halaman preview template di Laravel, lalu klik **Kirim ke Semua Tamu**.

## Endpoint

- `GET /health` untuk cek status service.
- `GET /qr` untuk melihat QR base64 terakhir jika diperlukan.
- `POST /send-bulk` dipakai Laravel untuk mengirim pesan.

## Catatan

Gunakan jeda pengiriman agar akun tidak terlihat spam. Default jeda adalah 2,5 detik per pesan dan bisa diubah dengan env `WA_SEND_DELAY_MS`.
