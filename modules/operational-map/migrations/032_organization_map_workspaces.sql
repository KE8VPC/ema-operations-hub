CREATE TABLE IF NOT EXISTS operational_map_workspaces (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  workspace_uuid CHAR(36) NOT NULL,
  owner_organization_id BIGINT UNSIGNED NOT NULL,
  name VARCHAR(190) NOT NULL,
  description VARCHAR(2000) NULL,
  default_latitude DECIMAL(10,7) NULL,
  default_longitude DECIMAL(10,7) NULL,
  default_zoom DECIMAL(5,2) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_by BIGINT UNSIGNED NOT NULL,
  updated_by BIGINT UNSIGNED NOT NULL,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  CONSTRAINT map_workspace_owner_fk FOREIGN KEY(owner_organization_id) REFERENCES organizations(id),
  CONSTRAINT map_workspace_created_by_fk FOREIGN KEY(created_by) REFERENCES users(id),
  CONSTRAINT map_workspace_updated_by_fk FOREIGN KEY(updated_by) REFERENCES users(id),
  UNIQUE KEY map_workspace_uuid_uq(workspace_uuid),
  INDEX map_workspace_owner_active_idx(owner_organization_id,is_active,name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS operational_map_workspace_shares (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  workspace_id BIGINT UNSIGNED NOT NULL,
  organization_id BIGINT UNSIGNED NOT NULL,
  access_level VARCHAR(20) NOT NULL DEFAULT 'view',
  reason VARCHAR(500) NULL,
  expires_at DATETIME NULL,
  shared_by BIGINT UNSIGNED NOT NULL,
  shared_at DATETIME NOT NULL,
  updated_by BIGINT UNSIGNED NOT NULL,
  updated_at DATETIME NOT NULL,
  revoked_by BIGINT UNSIGNED NULL,
  revoked_at DATETIME NULL,
  revoked_reason VARCHAR(500) NULL,
  CONSTRAINT map_workspace_share_workspace_fk FOREIGN KEY(workspace_id) REFERENCES operational_map_workspaces(id) ON DELETE CASCADE,
  CONSTRAINT map_workspace_share_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
  CONSTRAINT map_workspace_share_by_fk FOREIGN KEY(shared_by) REFERENCES users(id),
  CONSTRAINT map_workspace_share_updated_fk FOREIGN KEY(updated_by) REFERENCES users(id),
  CONSTRAINT map_workspace_share_revoked_fk FOREIGN KEY(revoked_by) REFERENCES users(id),
  UNIQUE KEY map_workspace_share_org_uq(workspace_id,organization_id),
  INDEX map_workspace_share_access_idx(organization_id,revoked_at,expires_at,access_level)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS operational_map_workspace_events (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  workspace_id BIGINT UNSIGNED NOT NULL,
  event_type VARCHAR(80) NOT NULL,
  actor_user_id BIGINT UNSIGNED NOT NULL,
  subject_organization_id BIGINT UNSIGNED NULL,
  details_json LONGTEXT NULL,
  created_at DATETIME NOT NULL,
  CONSTRAINT map_workspace_event_workspace_fk FOREIGN KEY(workspace_id) REFERENCES operational_map_workspaces(id) ON DELETE CASCADE,
  CONSTRAINT map_workspace_event_actor_fk FOREIGN KEY(actor_user_id) REFERENCES users(id),
  CONSTRAINT map_workspace_event_org_fk FOREIGN KEY(subject_organization_id) REFERENCES organizations(id),
  INDEX map_workspace_event_history_idx(workspace_id,created_at,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Create agency map workspaces','mapping.workspaces.create','Create organization-owned map workspaces for authorized agencies'),
('Share agency map workspaces','mapping.workspaces.share','Grant, change, revoke, and expire organization access to owned map workspaces'),
('Collaborate in shared map workspaces','mapping.workspaces.collaborate','Contribute to map workspaces explicitly shared for collaboration');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r CROSS JOIN permissions p
WHERE r.slug='system-admin' AND p.slug IN('mapping.workspaces.create','mapping.workspaces.share','mapping.workspaces.collaborate');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug IN('mapping.workspaces.create','mapping.workspaces.share','mapping.workspaces.collaborate')
WHERE r.slug='agency-admin';

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='mapping.workspaces.collaborate'
WHERE r.slug='operator';
