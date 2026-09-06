CREATE TABLE IF NOT EXISTS eoc_resource_requests (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 activation_id BIGINT UNSIGNED NOT NULL,
 operational_period_id BIGINT UNSIGNED NULL,
 request_number INT UNSIGNED NOT NULL,
 requesting_organization_id BIGINT UNSIGNED NOT NULL,
 supplying_organization_id BIGINT UNSIGNED NULL,
 resource_name VARCHAR(190) NOT NULL,
 description TEXT NULL,
 quantity DECIMAL(12,2) NOT NULL,
 quantity_unit VARCHAR(50) NULL,
 priority ENUM('immediate','high','routine','low') NOT NULL DEFAULT 'routine',
 status ENUM('requested','approved','assigned','en_route','on_scene','fulfilled','released','denied','cancelled') NOT NULL DEFAULT 'requested',
 requested_by VARCHAR(190) NULL,
 assigned_resource VARCHAR(255) NULL,
 needed_at DATETIME NULL,
 fulfilled_at DATETIME NULL,
 notes TEXT NULL,
 sensitivity ENUM('internal','restricted') NOT NULL DEFAULT 'internal',
 created_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT eoc_resource_activation_fk FOREIGN KEY(activation_id) REFERENCES eoc_activations(id) ON DELETE CASCADE,
 CONSTRAINT eoc_resource_period_fk FOREIGN KEY(operational_period_id) REFERENCES operational_periods(id) ON DELETE SET NULL,
 CONSTRAINT eoc_resource_requester_fk FOREIGN KEY(requesting_organization_id) REFERENCES organizations(id) ON DELETE RESTRICT,
 CONSTRAINT eoc_resource_supplier_fk FOREIGN KEY(supplying_organization_id) REFERENCES organizations(id) ON DELETE RESTRICT,
 CONSTRAINT eoc_resource_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
 CONSTRAINT eoc_resource_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT,
 UNIQUE KEY eoc_resource_request_number_uq(activation_id,request_number),
 INDEX eoc_resource_period_status_idx(operational_period_id,status),
 INDEX eoc_resource_activation_status_idx(activation_id,status),
 INDEX eoc_resource_requesting_org_idx(requesting_organization_id),
 INDEX eoc_resource_supplying_org_idx(supplying_organization_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.30','EOC Resource Status and Requests','Adds structured resource-request coordination with organization, assignment, lifecycle, and operational-period context.','ready_for_testing',NULL,'Numbered resource requests with quantity, unit, priority, status, requester, supplier, assigned resource, needed time, fulfillment time, notes, sensitivity, and operational-period scope\nRead-only applicable resource status in linked SITREP briefing context','Establishes a provider-neutral coordination foundation for later inventory, apparatus, mutual-aid, cost-recovery, and authorized external resource workflows','','Organization-scoped EOC management, active-organization validation, restricted-request filtering, CSRF validation, server-side validation, and creation/update audit events.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
