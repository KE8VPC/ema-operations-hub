CREATE TABLE IF NOT EXISTS river_gauge_alert_recipients (
 rule_id BIGINT UNSIGNED NOT NULL,
 email VARCHAR(190) NOT NULL,
 PRIMARY KEY(rule_id,email),
 CONSTRAINT river_recipient_rule FOREIGN KEY(rule_id) REFERENCES river_gauge_alert_rules(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
