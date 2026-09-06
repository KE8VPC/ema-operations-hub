CREATE TABLE IF NOT EXISTS eoc_operational_objectives (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 activation_id BIGINT UNSIGNED NOT NULL,
 operational_period_id BIGINT UNSIGNED NULL,
 objective_number INT UNSIGNED NOT NULL,
 title VARCHAR(190) NOT NULL,
 description TEXT NULL,
 priority ENUM('high','medium','low') NOT NULL DEFAULT 'medium',
 status ENUM('planned','in_progress','completed','deferred','cancelled') NOT NULL DEFAULT 'planned',
 assigned_to VARCHAR(190) NULL,
 target_at DATETIME NULL,
 completed_at DATETIME NULL,
 completion_notes TEXT NULL,
 sensitivity ENUM('internal','restricted') NOT NULL DEFAULT 'internal',
 created_by BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT eoc_objective_activation_fk FOREIGN KEY(activation_id) REFERENCES eoc_activations(id) ON DELETE CASCADE,
 CONSTRAINT eoc_objective_period_fk FOREIGN KEY(operational_period_id) REFERENCES operational_periods(id) ON DELETE SET NULL,
 CONSTRAINT eoc_objective_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
 CONSTRAINT eoc_objective_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT,
 UNIQUE KEY eoc_objective_number_uq(activation_id,objective_number),
 INDEX eoc_objective_period_status_idx(operational_period_id,status),
 INDEX eoc_objective_activation_status_idx(activation_id,status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.29','Structured EOC Operational Objectives','Adds activation- and operational-period-scoped objective tracking with reviewed SITREP briefing context.','ready_for_testing',NULL,'Numbered EOC objectives with title, description, priority, status, owner, target time, completion evidence, sensitivity, and operational-period scope\nRead-only applicable objectives in linked SITREP briefing context','Separates structured objectives from legacy narrative fields while preserving deliberate report authoring and printable snapshot boundaries','','Organization-scoped EOC management, restricted-objective filtering, CSRF validation, server-side validation, and creation/update audit events.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
