CREATE TABLE IF NOT EXISTS gpims_inventory_actions (
    action_key CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL PRIMARY KEY,
    organization_id BIGINT UNSIGNED NOT NULL,
    operator_id BIGINT UNSIGNED NOT NULL,
    item_id BIGINT UNSIGNED NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    operation VARCHAR(16) NOT NULL,
    request_path VARCHAR(100) NOT NULL,
    request_body TEXT NULL,
    connection_identity VARCHAR(255) NOT NULL,
    state VARCHAR(16) NOT NULL DEFAULT 'pending',
    transaction_id BIGINT UNSIGNED NULL,
    result_message VARCHAR(255) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX gpims_action_history (organization_id, created_at, action_key),
    INDEX gpims_pending_item (organization_id, item_id, state, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO permissions(name,slug,description) VALUES
    ('Perform GPIMS inventory actions','gpims.write','Record inventory movements through the configured GPIMS integration.');
INSERT IGNORE INTO role_permissions(role_id,permission_id)
    SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='gpims.write' WHERE r.slug='system-admin';
