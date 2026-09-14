INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('1.3.41','Receiver filename decoder profiles','Configure and preview recorder filename formats before importing new recordings.','ready_for_testing',NULL,'System Administrator filename profiles, Tone Sentry preset and custom token templates.','Receiver filters and recording timezones per profile; original filenames retained.','Ambiguous profiles, agency mappings and repeated daylight-saving hours cannot auto-create incidents.','Admin-only profile changes with CSRF protection. TwoToneDetect remains enabled by default; Tone Sentry requires explicit enablement.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
