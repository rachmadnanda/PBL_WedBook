-- Run this SQL in pgAdmin or your PostgreSQL client to create the invitation_templates table
-- Database: wedbook

CREATE TABLE IF NOT EXISTS invitation_templates (
    id BIGSERIAL PRIMARY KEY,
    event_id BIGINT NOT NULL REFERENCES events(id) ON DELETE CASCADE,
    template_name CHARACTER VARYING(255) DEFAULT 'Default'::character varying,
    message TEXT DEFAULT 'You are cordially invited to our special celebration'::text,
    background_color CHARACTER VARYING(7) DEFAULT '#ffffff'::character varying,
    text_color CHARACTER VARYING(7) DEFAULT '#1a1a1a'::character varying,
    accent_color CHARACTER VARYING(7) DEFAULT '#d4b88c'::character varying,
    custom_fields JSONB,
    include_qr_code BOOLEAN DEFAULT true,
    include_map_link BOOLEAN DEFAULT true,
    created_at TIMESTAMP WITHOUT TIME ZONE,
    updated_at TIMESTAMP WITHOUT TIME ZONE
);

-- Create index on event_id for faster queries
CREATE INDEX IF NOT EXISTS invitation_templates_event_id_index ON invitation_templates(event_id);

-- Verify table was created
SELECT * FROM information_schema.tables WHERE table_name = 'invitation_templates';
