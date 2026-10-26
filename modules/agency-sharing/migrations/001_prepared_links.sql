CREATE TABLE IF NOT EXISTS agency_peer_links (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 owner_organization_id BIGINT UNSIGNED NOT NULL,
 participating_agency_id BIGINT UNSIGNED NOT NULL,
 installation_url VARCHAR(500) NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY uq_prepared_agency_link(participating_agency_id),
 CONSTRAINT fk_prepared_link_owner FOREIGN KEY(owner_organization_id) REFERENCES organizations(id),
 CONSTRAINT fk_prepared_link_participant FOREIGN KEY(participating_agency_id) REFERENCES participating_agencies(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
