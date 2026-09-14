INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('1.3.42','Remove missing Pager Audio entries','Confirmed, recoverable removal of missing recording entries from the normal list.','ready_for_testing',NULL,'Delete missing entry confirmation and System Administrator Removed entries view with restoration.','Preserve import history and duplicate detection without cluttering current recordings.','','System Administrator and manage permission required; CSRF and server-side confirmation checks. No source files or incidents are deleted.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
