ALTER TABLE users ADD COLUMN email_verified_at DATETIME NULL AFTER email;
UPDATE users SET email_verified_at=COALESCE(email_verified_at,NOW());

CREATE TABLE email_tokens (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 purpose VARCHAR(30) NOT NULL,
 selector CHAR(32) NOT NULL,
 token_hash CHAR(64) NOT NULL,
 expires_at DATETIME NOT NULL,
 used_at DATETIME NULL,
 created_by BIGINT UNSIGNED NULL,
 requested_ip VARCHAR(45) NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT email_tokens_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
 CONSTRAINT email_tokens_creator_fk FOREIGN KEY(created_by) REFERENCES users(id) ON DELETE SET NULL,
 UNIQUE KEY email_tokens_selector_uq(selector),
 INDEX email_tokens_lookup_idx(purpose,selector,expires_at,used_at),
 INDEX email_tokens_user_idx(user_id,purpose,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE email_queue (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NULL,
 recipient_email VARCHAR(190) NOT NULL,
 recipient_name VARCHAR(190) NULL,
 subject VARCHAR(255) NOT NULL,
 text_body MEDIUMTEXT NOT NULL,
 html_body MEDIUMTEXT NULL,
 category VARCHAR(50) NOT NULL DEFAULT 'system',
 status VARCHAR(20) NOT NULL DEFAULT 'queued',
 attempts SMALLINT UNSIGNED NOT NULL DEFAULT 0,
 available_at DATETIME NOT NULL,
 locked_at DATETIME NULL,
 sent_at DATETIME NULL,
 last_error VARCHAR(1000) NULL,
 dedupe_key VARCHAR(190) NULL,
 created_at DATETIME NOT NULL,
 updated_at DATETIME NOT NULL,
 CONSTRAINT email_queue_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL,
 UNIQUE KEY email_queue_dedupe_uq(dedupe_key),
 INDEX email_queue_delivery_idx(status,available_at,locked_at),
 INDEX email_queue_user_idx(user_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE email_notification_preferences (
 user_id BIGINT UNSIGNED NOT NULL,
 category VARCHAR(50) NOT NULL,
 is_enabled TINYINT(1) NOT NULL DEFAULT 1,
 updated_at DATETIME NOT NULL,
 PRIMARY KEY(user_id,category),
 CONSTRAINT email_preferences_user_fk FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO permissions(name,slug,description) VALUES
('Manage email delivery','email.manage','Configure SMTP delivery, inspect queue health, and send a test message'),
('Invite organization users','users.invite_organization','Invite Operator and Viewer accounts within delegated organizations');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
 SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='email.manage' WHERE r.slug='system-admin';
INSERT IGNORE INTO role_permissions(role_id,permission_id)
 SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='users.invite_organization' WHERE r.slug IN('system-admin','agency-admin');

INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
 VALUES('email_queue_delivery','Outbound email queue',60,0,0,NULL,NOW())
 ON DUPLICATE KEY UPDATE display_name=VALUES(display_name),updated_at=NOW();

INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
('email.enabled','0',NULL,NOW()),
('email.smtp_host','',NULL,NOW()),
('email.smtp_port','587',NULL,NOW()),
('email.smtp_encryption','starttls',NULL,NOW()),
('email.smtp_username','',NULL,NOW()),
('email.smtp_password_encrypted','',NULL,NOW()),
('email.from_email','',NULL,NOW()),
('email.from_name','EMA Operations Hub',NULL,NOW()),
('email.reply_to','',NULL,NOW()),
('email.last_test_at','',NULL,NOW()),
('email.last_test_status','not_tested',NULL,NOW()),
('email.last_test_fingerprint','',NULL,NOW()),
('email.last_test_message','No SMTP test has been completed.',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_key=VALUES(setting_key);
