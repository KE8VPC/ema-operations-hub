INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('1.3.44','Condensed Home dashboard','A calmer desktop dashboard with compact weather status in the right column.','ready_for_testing',NULL,'Compact Weather Alerts status card beside Latest Activity.','Removed duplicate Quick Actions and the full-width weather section while retaining clickable metrics and Needs Attention.','','Weather permission and freshness behavior are unchanged. Navigation remains the source for operational actions, and no access or workflow behavior changed.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
