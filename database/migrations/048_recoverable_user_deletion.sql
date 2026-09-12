CREATE TABLE IF NOT EXISTS deleted_users (
 user_id BIGINT UNSIGNED PRIMARY KEY,
 deleted_by BIGINT UNSIGNED NOT NULL,
 deleted_at DATETIME NOT NULL,
 reason VARCHAR(500) NOT NULL,
 CONSTRAINT deleted_users_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
CREATE TABLE IF NOT EXISTS user_lifecycle_events (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 actor_id BIGINT UNSIGNED NOT NULL,
 action VARCHAR(20) NOT NULL,
 reason VARCHAR(500) NOT NULL,
 created_at DATETIME NOT NULL,
 INDEX user_lifecycle_user_idx(user_id,created_at),
 CONSTRAINT user_lifecycle_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.35','Recoverable user deletion','System Administrator user deletion and inactive restoration with historical attribution retained.','in_development',NULL,'User lifecycle management and durable lifecycle history','Includes deferred 1.3.34 operational print permissions','','CSRF, current-account protection, last-active-admin checks, session and membership revocation. Hosted acceptance pending.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
