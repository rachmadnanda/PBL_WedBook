-- Create invitation_templates table
CREATE TABLE IF NOT EXISTS invitation_templates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id BIGINT UNSIGNED NOT NULL,
    template_name VARCHAR(255) DEFAULT 'Default',
    message LONGTEXT,
    background_color VARCHAR(7) DEFAULT '#ffffff',
    text_color VARCHAR(7) DEFAULT '#1a1a1a',
    accent_color VARCHAR(7) DEFAULT '#d4b88c',
    custom_fields JSON NULL,
    include_qr_code BOOLEAN DEFAULT true,
    include_map_link BOOLEAN DEFAULT true,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    INDEX idx_event_id (event_id)
);

-- Create test event if not exists
INSERT INTO events (user_id, title, slug, event_date, event_time, venue_name, venue_address, google_maps_link, status, created_at, updated_at)
VALUES (
    (SELECT id FROM users WHERE email = 'kelompok1@gmail.com' LIMIT 1),
    'Wedding Celebration - Rina & Budi',
    'wedding-celebration-rina-budi-' || SUBSTR(MD5(CURRENT_TIMESTAMP), 1, 5),
    DATE_ADD(CURDATE(), INTERVAL 30 DAY),
    DATE_ADD(CURRENT_TIMESTAMP, INTERVAL 30 DAY),
    'Ayana Resort & Spa, Bali',
    'Jl. Karang Mas Sejahtera, Bali 80363',
    'https://maps.google.com/?q=Ayana+Resort+Bali',
    'published',
    NOW(),
    NOW()
)
ON DUPLICATE KEY UPDATE updated_at = NOW();

-- Insert sample guests
INSERT INTO guests (event_id, name, phone, email, category, qr_code, notes, created_at, updated_at)
SELECT 
    e.id,
    guests_data.*,
    UUID(),
    'Welcome to our special day!',
    NOW(),
    NOW()
FROM (
    SELECT 'Siti Nurhaliza', '081234567890', 'siti@email.com', 'Family' UNION ALL
    SELECT 'Ahmad Wijaya', '081245678901', 'ahmad@email.com', 'Friends' UNION ALL
    SELECT 'Dewi Lestari', '081256789012', 'dewi@email.com', 'Family' UNION ALL
    SELECT 'Budi Santoso', '081267890123', 'budi@email.com', 'Colleagues' UNION ALL
    SELECT 'Rini Handayani', '081278901234', 'rini@email.com', 'Friends' UNION ALL
    SELECT 'Hendra Gunawan', '081289012345', 'hendra@email.com', 'Family' UNION ALL
    SELECT 'Maya Kusuma', '081290123456', 'maya@email.com', 'Friends' UNION ALL
    SELECT 'Edi Suryanto', '081201234567', 'edi@email.com', 'Colleagues'
) guests_data
JOIN events e ON e.title = 'Wedding Celebration - Rina & Budi'
WHERE NOT EXISTS (SELECT 1 FROM guests WHERE guests.email = guests_data.email)
LIMIT 8;
