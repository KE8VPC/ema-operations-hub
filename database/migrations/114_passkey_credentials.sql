CREATE TABLE IF NOT EXISTS passkey_users (
  user_id BIGINT UNSIGNED PRIMARY KEY,
  user_handle VARBINARY(32) NOT NULL UNIQUE,
  created_at_utc DATETIME NOT NULL,
  CONSTRAINT passkey_user_owner_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS passkey_credentials (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id BIGINT UNSIGNED NOT NULL,
  credential_id VARBINARY(1024) NOT NULL UNIQUE,
  public_key TEXT NOT NULL,
  rp_id VARCHAR(253) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  label VARCHAR(120) NOT NULL,
  sign_count BIGINT UNSIGNED NOT NULL DEFAULT 0,
  backup_eligible TINYINT(1) NOT NULL DEFAULT 0,
  backed_up TINYINT(1) NOT NULL DEFAULT 0,
  created_at_utc DATETIME NOT NULL,
  last_used_at_utc DATETIME NULL,
  revoked_at_utc DATETIME NULL,
  CONSTRAINT passkey_credential_owner_fk FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX passkey_owner_active_idx (user_id, revoked_at_utc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS passkey_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip_hash VARBINARY(32) NOT NULL,
  action_kind VARCHAR(20) NOT NULL,
  created_at_utc DATETIME NOT NULL,
  INDEX passkey_attempt_budget_idx (ip_hash, action_kind, created_at_utc)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
