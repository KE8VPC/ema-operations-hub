INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('1.3.47','Faster update-status checks','Reduces filesystem work performed by the persistent administrator update badge and dashboard notices.','ready_for_testing',NULL,'Lightweight pending-migration mode for ordinary update-count badges.','Navigation and dashboard notices compare migration names against the shared ledger without recalculating every historical SHA-256 checksum on every page.','Removes repeated full-file hashing from ordinary administrator navigation.','The Modules page, module activation, migration application, and System Health continue to perform full checksum validation. Missing applied files remain an error in both modes.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
