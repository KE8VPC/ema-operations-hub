CREATE TABLE IF NOT EXISTS cad_keyword_rules (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 organization_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(190) NOT NULL,
 match_phrases_json TEXT NOT NULL,
 exclude_phrases_json TEXT NOT NULL,
 search_field ENUM('details','call_type','both') NOT NULL DEFAULT 'details',
 incident_type_id BIGINT UNSIGNED NOT NULL,
 action_mode ENUM('suggestion','automatic') NOT NULL DEFAULT 'suggestion',
 priority INT UNSIGNED NOT NULL DEFAULT 100,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 updated_by BIGINT UNSIGNED NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT cad_keyword_owner_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
 CONSTRAINT cad_keyword_type_fk FOREIGN KEY(incident_type_id) REFERENCES incident_types(id),
 CONSTRAINT cad_keyword_user_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE SET NULL,
 INDEX cad_keyword_order_idx(organization_id,is_active,priority,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cad_keyword_classification_decisions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 cad_event_id BIGINT UNSIGNED NULL,
 incident_id BIGINT UNSIGNED NOT NULL,
 organization_id BIGINT UNSIGNED NOT NULL,
 matched_rule_id BIGINT UNSIGNED NULL,
 rule_name VARCHAR(190) NULL,
 matched_phrase VARCHAR(190) NULL,
 action_mode VARCHAR(20) NULL,
 selected_type_id BIGINT UNSIGNED NOT NULL,
 selected_type_name VARCHAR(190) NOT NULL,
 selection_source ENUM('keyword','route') NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT cad_keyword_decision_event_fk FOREIGN KEY(cad_event_id) REFERENCES cad_events(id) ON DELETE SET NULL,
 CONSTRAINT cad_keyword_decision_incident_fk FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
 CONSTRAINT cad_keyword_decision_owner_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
 INDEX cad_keyword_decision_event_idx(cad_event_id,id),
 INDEX cad_keyword_decision_incident_idx(incident_id,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
