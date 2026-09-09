CREATE TABLE IF NOT EXISTS eoc_operational_handoffs (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 activation_id BIGINT UNSIGNED NOT NULL,
 operational_period_id BIGINT UNSIGNED NULL,
 outgoing_supervisor VARCHAR(190) NOT NULL,
 incoming_supervisor VARCHAR(190) NULL,
 handoff_at DATETIME NOT NULL,
 status ENUM('draft','acknowledged','superseded') NOT NULL DEFAULT 'draft',
 current_situation TEXT NULL,
 priorities TEXT NULL,
 safety_concerns TEXT NULL,
 unmet_needs TEXT NULL,
 outstanding_resources TEXT NULL,
 staffing_changes TEXT NULL,
 facility_equipment_issues TEXT NULL,
 follow_up_actions TEXT NULL,
 follow_up_owner VARCHAR(190) NULL,
 follow_up_due_at DATETIME NULL,
 acknowledgement_notes TEXT NULL,
 acknowledged_by BIGINT UNSIGNED NULL,
 acknowledged_at DATETIME NULL,
 sensitivity ENUM('internal','restricted') NOT NULL DEFAULT 'internal',
 created_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 updated_by BIGINT UNSIGNED NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT eoc_handoff_activation_fk FOREIGN KEY(activation_id) REFERENCES eoc_activations(id) ON DELETE CASCADE,
 CONSTRAINT eoc_handoff_period_fk FOREIGN KEY(operational_period_id) REFERENCES operational_periods(id) ON DELETE SET NULL,
 CONSTRAINT eoc_handoff_ack_user_fk FOREIGN KEY(acknowledged_by) REFERENCES users(id) ON DELETE SET NULL,
 CONSTRAINT eoc_handoff_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE RESTRICT,
 CONSTRAINT eoc_handoff_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE RESTRICT,
 INDEX eoc_handoff_activation_idx(activation_id,status,handoff_at),
 INDEX eoc_handoff_period_idx(operational_period_id,status),
 INDEX eoc_handoff_sensitivity_idx(sensitivity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.33','EOC Operational-Period Handoff','Adds structured outgoing and incoming operational-period handoff records with acknowledgement and follow-up context.','in_development',NULL,'Activation and operational-period handoff records\nCurrent situation, priorities, safety concerns, unmet needs, resources, staffing, facilities, and follow-up actions\nIncoming-supervisor acknowledgement and immutable status history','Builds on EOC staffing, resources, objectives, and activity records','','Organization-scoped access, restricted sensitivity, server-side validation, and audit events.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
