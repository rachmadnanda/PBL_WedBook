#!/usr/bin/env php
<?php

require __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\DB;

$app = app();

echo "Creating invitation_templates table...\n";

try {
    DB::statement("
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
    ");
    
    DB::statement("CREATE INDEX IF NOT EXISTS idx_invitation_templates_event_id ON invitation_templates(event_id)");
    
    echo "✅ Table created successfully!\n";
    exit(0);
    
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'already exists') !== false) {
        echo "✅ Table already exists.\n";
        exit(0);
    }
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
