-- ============================================================
-- WedBook Database Schema
-- PostgreSQL Database Creation Script
-- ============================================================

-- 1. Create ENUM Types
CREATE TYPE role_type AS ENUM ('admin', 'scanner');
CREATE TYPE attendance_status_type AS ENUM ('hadir', 'tidak_hadir', 'ragu');
CREATE TYPE scan_type_enum AS ENUM ('check-in', 'souvenir');

-- ============================================================
-- 2. Tabel Users (Admin & Scanner)
-- ============================================================
CREATE TABLE users (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role role_type NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- 3. Tabel Events (Detail Acara)
-- ============================================================
CREATE TABLE events (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT REFERENCES users(id) ON DELETE CASCADE, -- Owner/Admin
    groom_name VARCHAR(255) NOT NULL,
    bride_name VARCHAR(255) NOT NULL,
    event_date DATE NOT NULL,
    location_name VARCHAR(255) NOT NULL,
    location_maps_url TEXT,
    theme VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- 4. Tabel Guests (Data Tamu)
-- ============================================================
CREATE TABLE guests (
    id BIGSERIAL PRIMARY KEY,
    event_id BIGINT REFERENCES events(id) ON DELETE CASCADE,
    name VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    category VARCHAR(50), -- Contoh: VIP, Keluarga, Teman Kantor
    qr_token VARCHAR(255) UNIQUE NOT NULL, -- Token unik untuk QR Code
    checkin_status BOOLEAN DEFAULT FALSE,
    souvenir_status BOOLEAN DEFAULT FALSE,
    checkin_time TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- 5. Tabel RSVPs (Konfirmasi Kehadiran)
-- ============================================================
CREATE TABLE rsvps (
    id BIGSERIAL PRIMARY KEY,
    guest_id BIGINT REFERENCES guests(id) ON DELETE CASCADE,
    attendance_status attendance_status_type NOT NULL,
    total_person INT DEFAULT 1,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- 6. Tabel Scan Logs (Audit Log Real-time)
-- ============================================================
CREATE TABLE scan_logs (
    id BIGSERIAL PRIMARY KEY,
    guest_id BIGINT REFERENCES guests(id) ON DELETE CASCADE,
    scanner_id BIGINT REFERENCES users(id), -- Panitia yang melakukan scan
    scan_type scan_type_enum NOT NULL,
    scanned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================================
-- 7. Tabel Event Scanners (Penugasan Panitia)
-- ============================================================
CREATE TABLE event_scanners (
    id BIGSERIAL PRIMARY KEY,
    event_id BIGINT REFERENCES events(id) ON DELETE CASCADE,
    user_id BIGINT REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================================
-- Indexing untuk mempercepat scanning QR (Kebutuhan Response Time)
-- ============================================================
CREATE INDEX idx_guest_qr_token ON guests(qr_token);
CREATE INDEX idx_events_user_id ON events(user_id);
CREATE INDEX idx_guests_event_id ON guests(event_id);
CREATE INDEX idx_rsvps_guest_id ON rsvps(guest_id);
CREATE INDEX idx_scan_logs_guest_id ON scan_logs(guest_id);
CREATE INDEX idx_scan_logs_scanner_id ON scan_logs(scanner_id);
CREATE INDEX idx_event_scanners_event_id ON event_scanners(event_id);
CREATE INDEX idx_event_scanners_user_id ON event_scanners(user_id);

-- ============================================================
-- End of Schema
-- ============================================================
