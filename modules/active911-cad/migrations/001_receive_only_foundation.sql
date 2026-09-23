CREATE TABLE IF NOT EXISTS cad_provider_profiles (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 provider_key VARCHAR(80) NOT NULL,
 display_name VARCHAR(190) NOT NULL,
 adapter_type VARCHAR(40) NOT NULL DEFAULT 'offline_fixture',
 is_enabled TINYINT(1) NOT NULL DEFAULT 0,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY cad_provider_key_uq(provider_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cad_agency_mappings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 provider_profile_id BIGINT UNSIGNED NOT NULL,
 external_agency_key VARCHAR(190) NOT NULL,
 organization_id BIGINT UNSIGNED NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT cad_map_provider_fk FOREIGN KEY(provider_profile_id) REFERENCES cad_provider_profiles(id) ON DELETE CASCADE,
 CONSTRAINT cad_map_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
 CONSTRAINT cad_map_user_fk FOREIGN KEY(created_by) REFERENCES users(id),
 UNIQUE KEY cad_agency_map_uq(provider_profile_id,external_agency_key),
 INDEX cad_agency_org_idx(organization_id,is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cad_events (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 provider_profile_id BIGINT UNSIGNED NOT NULL,
 provider_event_id VARCHAR(190) NULL,
 cad_number VARCHAR(190) NULL,
 external_agency_key VARCHAR(190) NULL,
 organization_id BIGINT UNSIGNED NULL,
 event_type VARCHAR(190) NULL,
 priority VARCHAR(100) NULL,
 place_name VARCHAR(255) NULL,
 address VARCHAR(500) NULL,
 city VARCHAR(190) NULL,
 map_reference VARCHAR(190) NULL,
 unit_text TEXT NULL,
 details MEDIUMTEXT NULL,
 latitude DECIMAL(10,7) NULL,
 longitude DECIMAL(10,7) NULL,
 dispatched_at DATETIME NULL,
 provider_updated_at DATETIME NULL,
 lifecycle_state ENUM('new','updated','cancelled') NOT NULL DEFAULT 'new',
 review_state ENUM('pending','linked','dismissed','conflict') NOT NULL DEFAULT 'pending',
 parse_status ENUM('parsed','partial','invalid') NOT NULL DEFAULT 'parsed',
 payload_hash CHAR(64) NOT NULL,
 normalized_json MEDIUMTEXT NOT NULL,
 raw_payload MEDIUMTEXT NOT NULL,
 first_seen_at DATETIME NOT NULL,
 last_seen_at DATETIME NOT NULL,
 reviewed_by BIGINT UNSIGNED NULL,
 reviewed_at DATETIME NULL,
 review_note VARCHAR(1000) NULL,
 CONSTRAINT cad_event_provider_fk FOREIGN KEY(provider_profile_id) REFERENCES cad_provider_profiles(id),
 CONSTRAINT cad_event_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
 CONSTRAINT cad_event_reviewer_fk FOREIGN KEY(reviewed_by) REFERENCES users(id),
 UNIQUE KEY cad_event_hash_uq(provider_profile_id,payload_hash),
 INDEX cad_event_external_idx(provider_profile_id,provider_event_id),
 INDEX cad_event_cad_idx(provider_profile_id,cad_number),
 INDEX cad_event_review_idx(review_state,last_seen_at),
 INDEX cad_event_org_idx(organization_id,last_seen_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cad_event_revisions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 cad_event_id BIGINT UNSIGNED NOT NULL,
 payload_hash CHAR(64) NOT NULL,
 normalized_json MEDIUMTEXT NOT NULL,
 raw_payload MEDIUMTEXT NOT NULL,
 observed_at DATETIME NOT NULL,
 CONSTRAINT cad_revision_event_fk FOREIGN KEY(cad_event_id) REFERENCES cad_events(id) ON DELETE CASCADE,
 UNIQUE KEY cad_revision_hash_uq(cad_event_id,payload_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cad_incident_links (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 cad_event_id BIGINT UNSIGNED NOT NULL,
 incident_id BIGINT UNSIGNED NOT NULL,
 link_type ENUM('primary','update','related') NOT NULL DEFAULT 'primary',
 linked_by BIGINT UNSIGNED NOT NULL,
 linked_at DATETIME NOT NULL,
 unlinked_by BIGINT UNSIGNED NULL,
 unlinked_at DATETIME NULL,
 unlink_reason VARCHAR(500) NULL,
 CONSTRAINT cad_link_event_fk FOREIGN KEY(cad_event_id) REFERENCES cad_events(id) ON DELETE CASCADE,
 CONSTRAINT cad_link_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
 CONSTRAINT cad_link_user_fk FOREIGN KEY(linked_by) REFERENCES users(id),
 CONSTRAINT cad_unlink_user_fk FOREIGN KEY(unlinked_by) REFERENCES users(id),
 UNIQUE KEY cad_event_incident_uq(cad_event_id,incident_id),
 INDEX cad_incident_active_idx(incident_id,unlinked_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO cad_provider_profiles(provider_key,display_name,adapter_type,is_enabled,created_at,updated_at)
VALUES('active911','Active911 / CAD','offline_fixture',0,NOW(),NOW())
ON DUPLICATE KEY UPDATE display_name=VALUES(display_name),adapter_type='offline_fixture',is_enabled=0,updated_at=NOW();

INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('active911.mode','offline',NULL,NOW()),
('active911.auto_create','0',NULL,NOW()),
('active911.outbound_enabled','0',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
