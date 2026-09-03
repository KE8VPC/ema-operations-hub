ALTER TABLE situational_dashboard_sources
 ADD COLUMN check_status VARCHAR(30) NOT NULL DEFAULT 'not_checked' AFTER is_enabled,
 ADD COLUMN check_message VARCHAR(500) NULL AFTER check_status,
 ADD COLUMN last_checked_at DATETIME NULL AFTER check_message,
 ADD COLUMN last_success_at DATETIME NULL AFTER last_checked_at,
 ADD COLUMN last_http_status SMALLINT UNSIGNED NULL AFTER last_success_at,
 ADD COLUMN last_content_type VARCHAR(190) NULL AFTER last_http_status,
 ADD INDEX situational_source_check_idx(check_status,last_checked_at);
