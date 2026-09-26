INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('pager-audio-1.4.1','Pager Audio stable release','Graduates the hosted-accepted Pager Audio fallback and corroboration integration from beta to stable.','released','2026-09-26','','Stable support boundary for controlled folder import, recorder filename profiles, organization mapping and isolation, authenticated playback, incident linking, retention, and missing-file reconciliation.','','The importer remains disabled until explicitly configured; source files stay outside public storage, direct access remains permission-scoped, and Pager Audio does not supersede authoritative CAD data.',1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
