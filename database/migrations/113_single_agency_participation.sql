-- Additive only. Legacy tenant records, identifiers and shares are retained.
INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at)
VALUES('installation.mode','single_agency',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_value='single_agency',updated_at=NOW();

INSERT IGNORE INTO app_settings(setting_key,setting_value,updated_by,updated_at)
SELECT 'installation.agency_id',CAST(o.id AS CHAR),NULL,NOW()
FROM organizations o
JOIN app_settings s ON s.setting_key='administration.default_agency_id' AND CAST(s.setting_value AS UNSIGNED)=o.id
WHERE o.is_active=1 AND s.setting_value REGEXP '^[0-9]+$';

INSERT IGNORE INTO app_settings(setting_key,setting_value,updated_by,updated_at)
SELECT 'installation.agency_id',CAST(MIN(id) AS CHAR),NULL,NOW()
FROM organizations WHERE is_active=1 HAVING COUNT(*)=1;

CREATE TABLE IF NOT EXISTS participating_agencies (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 owner_organization_id BIGINT UNSIGNED NOT NULL,
 name VARCHAR(190) NOT NULL,
 abbreviation VARCHAR(40) NULL,
 notes TEXT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 KEY idx_participating_agency_owner(owner_organization_id,is_active),
 CONSTRAINT fk_participating_agency_owner FOREIGN KEY(owner_organization_id) REFERENCES organizations(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS incident_participating_agencies (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 incident_id BIGINT UNSIGNED NOT NULL,
 participating_agency_id BIGINT UNSIGNED NOT NULL,
 agency_name VARCHAR(190) NOT NULL,
 role_name VARCHAR(120) NULL,
 participation_type VARCHAR(30) NOT NULL DEFAULT 'participating',
 participation_status VARCHAR(30) NOT NULL DEFAULT 'assigned',
 dispatched_at DATETIME NULL,
 arrived_at DATETIME NULL,
 released_at DATETIME NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 UNIQUE KEY uq_incident_participating_agency(incident_id,participating_agency_id),
 CONSTRAINT fk_incident_participation_incident FOREIGN KEY(incident_id) REFERENCES incidents(id) ON DELETE CASCADE,
 CONSTRAINT fk_incident_participation_agency FOREIGN KEY(participating_agency_id) REFERENCES participating_agencies(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
