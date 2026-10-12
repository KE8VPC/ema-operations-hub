CREATE TABLE IF NOT EXISTS cad_unit_agency_rules (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 connection_id BIGINT UNSIGNED NOT NULL,
 match_kind ENUM('exact','range') NOT NULL,
 unit_value VARCHAR(100) NOT NULL DEFAULT '',
 range_start INT UNSIGNED NULL,
 range_end INT UNSIGNED NULL,
 organization_id BIGINT UNSIGNED NULL,
 outside_agency_name VARCHAR(190) NOT NULL DEFAULT '',
 created_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT cad_unit_rule_connection_fk FOREIGN KEY(connection_id) REFERENCES cad_provider_connections(id) ON DELETE CASCADE,
 CONSTRAINT cad_unit_rule_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
 CONSTRAINT cad_unit_rule_user_fk FOREIGN KEY(created_by) REFERENCES users(id),
 INDEX cad_unit_rule_connection_idx(connection_id),
 INDEX cad_unit_rule_org_idx(organization_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
