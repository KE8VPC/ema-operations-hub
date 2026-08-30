CREATE TABLE IF NOT EXISTS pager_mp3_rules (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, filename_key VARCHAR(190) NOT NULL UNIQUE, display_name VARCHAR(190) NOT NULL,
  organization_id BIGINT UNSIGNED NOT NULL, page_action VARCHAR(40) NOT NULL DEFAULT 'review', response_category VARCHAR(60) NOT NULL DEFAULT 'Primary Response',
  default_type_id BIGINT UNSIGNED NULL, default_status_id BIGINT UNSIGNED NULL, default_priority_id BIGINT UNSIGNED NULL,
  immediate_window_minutes INT UNSIGNED NOT NULL DEFAULT 15, extended_window_minutes INT UNSIGNED NOT NULL DEFAULT 720,
  active_incident_no_cutoff TINYINT(1) NOT NULL DEFAULT 1, is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_by BIGINT UNSIGNED NOT NULL, updated_by BIGINT UNSIGNED NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL,
  CONSTRAINT pager_rule_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
  CONSTRAINT pager_rule_type_fk FOREIGN KEY(default_type_id) REFERENCES incident_types(id) ON DELETE SET NULL,
  CONSTRAINT pager_rule_status_fk FOREIGN KEY(default_status_id) REFERENCES incident_statuses(id) ON DELETE SET NULL,
  CONSTRAINT pager_rule_priority_fk FOREIGN KEY(default_priority_id) REFERENCES incident_priorities(id) ON DELETE SET NULL,
  CONSTRAINT pager_rule_creator_fk FOREIGN KEY(created_by) REFERENCES users(id),
  CONSTRAINT pager_rule_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id), INDEX pager_rule_org_idx(organization_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS pager_ignore_schedules (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(190) NOT NULL, applies_to_all TINYINT(1) NOT NULL DEFAULT 0,
  day_of_week TINYINT UNSIGNED NOT NULL, start_time TIME NOT NULL, end_time TIME NOT NULL, timezone VARCHAR(80) NOT NULL DEFAULT 'America/New_York',
  schedule_action VARCHAR(30) NOT NULL DEFAULT 'ignore', notes VARCHAR(500) NULL, is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_by BIGINT UNSIGNED NOT NULL, updated_by BIGINT UNSIGNED NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME NOT NULL,
  CONSTRAINT pager_schedule_creator_fk FOREIGN KEY(created_by) REFERENCES users(id),
  CONSTRAINT pager_schedule_updater_fk FOREIGN KEY(updated_by) REFERENCES users(id), INDEX pager_schedule_day_idx(day_of_week,start_time,end_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS pager_ignore_schedule_rules (
  schedule_id BIGINT UNSIGNED NOT NULL, pager_rule_id BIGINT UNSIGNED NOT NULL, PRIMARY KEY(schedule_id,pager_rule_id),
  CONSTRAINT pisr_schedule_fk FOREIGN KEY(schedule_id) REFERENCES pager_ignore_schedules(id) ON DELETE CASCADE,
  CONSTRAINT pisr_rule_fk FOREIGN KEY(pager_rule_id) REFERENCES pager_mp3_rules(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO permissions(name,slug,description) VALUES ('Manage pager MP3 rules','pager_config.manage','Configure pager filename actions and recurring test schedules');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='pager_config.manage' WHERE r.slug='system-admin';
