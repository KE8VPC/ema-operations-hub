UPDATE changelog_releases
SET status='released',release_date=COALESCE(release_date,'2026-09-20'),is_public=0,is_pinned=0,updated_at=NOW()
WHERE version='Situational Awareness 0.5.1-alpha';

INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Situational Awareness 0.10.1-alpha','Situational Awareness operational dashboards','Completes the accepted multi-profile dashboard, operational metrics, RSS, source, display, and administration milestone.','released','2026-09-20','Multiple dashboard profiles; audited tile deletion; YouTube-compatible external sources; call-volume and road-closure metrics; System Administrator agency rankings; privacy-limited active-user counts; and sanitized RSS or Atom feeds.','Adds stale-notice and automatic-refresh preferences, wallboard profile switching, type-aware Add and Edit Tile forms, compact display options, and independently refreshed internal tiles.','Consolidates accepted hosted corrections for source checks, dashboard configuration, conditional controls, and PHP 8.5 compatibility.','Organization and restricted-record boundaries are enforced on the server. Named cross-agency rankings remain System-Administrator-only; active-user identities remain limited to authorized administrators; RSS retrieval validates public destinations, TLS, response size, redirects, and safe XML parsing.',1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),release_date=VALUES(release_date),additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),is_public=VALUES(is_public),is_pinned=VALUES(is_pinned),updated_at=NOW();

SET @saw_milestone_column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='changelog_releases' AND COLUMN_NAME='is_milestone');
SET @saw_milestone_sql=IF(@saw_milestone_column_exists=1,'UPDATE changelog_releases SET is_milestone=1,updated_at=NOW() WHERE version=''Situational Awareness 0.10.1-alpha''','SELECT 1');
PREPARE saw_milestone_statement FROM @saw_milestone_sql;
EXECUTE saw_milestone_statement;
DEALLOCATE PREPARE saw_milestone_statement;
