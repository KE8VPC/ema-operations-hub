CREATE TABLE IF NOT EXISTS cad_value_mappings (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 provider_profile_id BIGINT UNSIGNED NOT NULL,
 mapping_kind ENUM('call_type','priority') NOT NULL,
 external_value VARCHAR(190) NOT NULL,
 incident_type_id BIGINT UNSIGNED NULL,
 incident_priority_id BIGINT UNSIGNED NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT cad_value_provider_fk FOREIGN KEY(provider_profile_id) REFERENCES cad_provider_profiles(id) ON DELETE CASCADE,
 CONSTRAINT cad_value_type_fk FOREIGN KEY(incident_type_id) REFERENCES incident_types(id),
 CONSTRAINT cad_value_priority_fk FOREIGN KEY(incident_priority_id) REFERENCES incident_priorities(id),
 CONSTRAINT cad_value_user_fk FOREIGN KEY(created_by) REFERENCES users(id),
 UNIQUE KEY cad_value_mapping_uq(provider_profile_id,mapping_kind,external_value)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cad_event_agency_proposals (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 cad_event_id BIGINT UNSIGNED NOT NULL,
 external_agency_key VARCHAR(190) NOT NULL,
 organization_id BIGINT UNSIGNED NULL,
 proposal_role ENUM('owner','participant') NOT NULL DEFAULT 'participant',
 proposal_state ENUM('pending','accepted','ignored') NOT NULL DEFAULT 'pending',
 reviewed_by BIGINT UNSIGNED NULL,
 reviewed_at DATETIME NULL,
 CONSTRAINT cad_proposal_event_fk FOREIGN KEY(cad_event_id) REFERENCES cad_events(id) ON DELETE CASCADE,
 CONSTRAINT cad_proposal_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
 CONSTRAINT cad_proposal_user_fk FOREIGN KEY(reviewed_by) REFERENCES users(id),
 UNIQUE KEY cad_event_agency_uq(cad_event_id,external_agency_key),
 INDEX cad_proposal_org_idx(organization_id,proposal_state)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cad_event_actions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 cad_event_id BIGINT UNSIGNED NOT NULL,
 incident_id BIGINT UNSIGNED NULL,
 action_type VARCHAR(60) NOT NULL,
 action_note VARCHAR(1000) NULL,
 action_snapshot MEDIUMTEXT NULL,
 acted_by BIGINT UNSIGNED NOT NULL,
 acted_at DATETIME NOT NULL,
 CONSTRAINT cad_action_event_fk FOREIGN KEY(cad_event_id) REFERENCES cad_events(id) ON DELETE CASCADE,
 CONSTRAINT cad_action_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE SET NULL,
 CONSTRAINT cad_action_user_fk FOREIGN KEY(acted_by) REFERENCES users(id),
 INDEX cad_action_event_idx(cad_event_id,acted_at),
 INDEX cad_action_incident_idx(incident_id,acted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
