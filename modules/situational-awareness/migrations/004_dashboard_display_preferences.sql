SET @saw_stale_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboards' AND COLUMN_NAME='show_stale_notices');
SET @saw_stale_sql=IF(@saw_stale_exists=0,'ALTER TABLE situational_dashboards ADD COLUMN show_stale_notices TINYINT(1) NOT NULL DEFAULT 1 AFTER grid_rows','SELECT 1');
PREPARE saw_stale_statement FROM @saw_stale_sql;
EXECUTE saw_stale_statement;
DEALLOCATE PREPARE saw_stale_statement;

SET @saw_refresh_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboards' AND COLUMN_NAME='auto_refresh_enabled');
SET @saw_refresh_sql=IF(@saw_refresh_exists=0,'ALTER TABLE situational_dashboards ADD COLUMN auto_refresh_enabled TINYINT(1) NOT NULL DEFAULT 1 AFTER show_stale_notices','SELECT 1');
PREPARE saw_refresh_statement FROM @saw_refresh_sql;
EXECUTE saw_refresh_statement;
DEALLOCATE PREPARE saw_refresh_statement;

INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Situational Awareness 0.5.1-alpha','Dashboard display and refresh preferences','Per-dashboard controls for visible stale notices and automatic tile refresh.','ready_for_testing',NULL,'Hide stale-source notices and disable automatic image, iframe, and incident-summary refresh while preserving a manual Refresh action.','Protect live stream playback and keep uncluttered wallboards without disabling source health monitoring.','','Presentation settings only. Source checks, timestamps, logs, administrator status, source rotation, permissions, CSP, and URL validation remain active.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
