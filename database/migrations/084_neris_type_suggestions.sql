-- Agency-owned suggestions only; no existing incident is classified or changed.
CREATE TABLE IF NOT EXISTS neris_type_suggestions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  organization_id BIGINT UNSIGNED NOT NULL,
  local_type_id BIGINT UNSIGNED NOT NULL,
  type_code VARCHAR(100) NOT NULL,
  catalog_version VARCHAR(40) NOT NULL,
  updated_by BIGINT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  UNIQUE KEY neris_suggestion_agency_type_uq(organization_id,local_type_id),
  CONSTRAINT neris_suggestion_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
  CONSTRAINT neris_suggestion_type_fk FOREIGN KEY(local_type_id) REFERENCES incident_types(id) ON DELETE CASCADE,
  CONSTRAINT neris_suggestion_user_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
