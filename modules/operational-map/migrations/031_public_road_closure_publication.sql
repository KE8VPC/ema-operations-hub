CREATE TABLE IF NOT EXISTS operational_map_public_closures (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  feature_id BIGINT UNSIGNED NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'published',
  public_title VARCHAR(190) NOT NULL,
  public_description VARCHAR(1000) NULL,
  road_name VARCHAR(190) NOT NULL,
  closure_limits VARCHAR(500) NULL,
  direction VARCHAR(50) NULL,
  reason_category VARCHAR(50) NOT NULL,
  detour_text VARCHAR(1000) NULL,
  effective_at DATETIME NOT NULL,
  expected_reopen_at DATETIME NULL,
  expires_at DATETIME NULL,
  last_verified_at DATETIME NOT NULL,
  geometry_json LONGTEXT NOT NULL,
  published_by BIGINT UNSIGNED NOT NULL,
  published_at DATETIME NOT NULL,
  updated_by BIGINT UNSIGNED NOT NULL,
  updated_at DATETIME NOT NULL,
  withdrawn_by BIGINT UNSIGNED NULL,
  withdrawn_at DATETIME NULL,
  CONSTRAINT public_closure_feature_fk FOREIGN KEY(feature_id) REFERENCES operational_map_features(id) ON DELETE CASCADE,
  CONSTRAINT public_closure_published_by_fk FOREIGN KEY(published_by) REFERENCES users(id),
  CONSTRAINT public_closure_updated_by_fk FOREIGN KEY(updated_by) REFERENCES users(id),
  CONSTRAINT public_closure_withdrawn_by_fk FOREIGN KEY(withdrawn_by) REFERENCES users(id),
  UNIQUE KEY public_closure_feature_uq(feature_id),
  INDEX public_closure_status_time_idx(status,expires_at,last_verified_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Publish public road closures','mapping.public_closures.manage','Review, publish, update, and withdraw public-safe road closure notices');

INSERT IGNORE INTO role_permissions(role_id,permission_id)
SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='mapping.public_closures.manage' WHERE r.slug='system-admin';
