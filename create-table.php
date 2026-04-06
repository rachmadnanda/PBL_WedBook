<?php
// Direct database connection without Laravel bootstrap
$host = '127.0.0.1';
$port = '5432';
$database = 'wedbook';
$user = 'wedbook';
$password = 'wedbook_password';

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$database",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    // Create table
    $sql = "
        CREATE TABLE IF NOT EXISTS invitation_templates (
            id BIGSERIAL PRIMARY KEY,
            event_id BIGINT NOT NULL REFERENCES events(id) ON DELETE CASCADE,
            template_name VARCHAR(255) DEFAULT 'Default',
            message TEXT DEFAULT 'You are cordially invited to our special celebration',
            background_color VARCHAR(7) DEFAULT '#ffffff',
            text_color VARCHAR(7) DEFAULT '#1a1a1a',
            accent_color VARCHAR(7) DEFAULT '#d4b88c',
            custom_fields JSONB,
            include_qr_code BOOLEAN DEFAULT true,
            include_map_link BOOLEAN DEFAULT true,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ";
    
    $pdo->exec($sql);
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_invitation_templates_event_id ON invitation_templates(event_id)");
    
    echo "✅ Table invitation_templates created successfully!\n";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
