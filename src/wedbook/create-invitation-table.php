<?php
require_once __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\DB;

$app = app();

try {
    // Check if table exists
    $tableExists = DB::connection()->getDoctrineSchemaManager()->tablesExist(['invitation_templates']);
    
    if (!$tableExists) {
        // Create table
        DB::statement("
            CREATE TABLE IF NOT EXISTS invitation_templates (
                id BIGSERIAL PRIMARY KEY,
                event_id BIGINT NOT NULL REFERENCES events(id) ON DELETE CASCADE,
                template_name VARCHAR(255) DEFAULT 'Default',
                message TEXT DEFAULT 'You are cordially invited to our special celebration',
                background_color VARCHAR(7) DEFAULT '#ffffff',
                text_color VARCHAR(7) DEFAULT '#1a1a1a',
                accent_color VARCHAR(7) DEFAULT '#d4b88c',
                custom_fields JSON,
                include_qr_code BOOLEAN DEFAULT true,
                include_map_link BOOLEAN DEFAULT true,
                created_at TIMESTAMP,
                updated_at TIMESTAMP,
                INDEX idx_event_id (event_id)
            )
        ");
        
        echo "✅ Table 'invitation_templates' created successfully!\n";
    } else {
        echo "✅ Table 'invitation_templates' already exists.\n";
    }
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}
