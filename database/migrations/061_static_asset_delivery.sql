INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('1.3.48','Static asset delivery optimization','Adds safe browser caching, compression hints, and release-aware cache keys for shared local assets.','ready_for_testing',NULL,'Optional Apache compression and expiration rules; versioned application and navigation stylesheet URLs; early Bootstrap CDN connection hint.','Repeat page views can reuse local CSS and JavaScript for seven days and common image assets for thirty days. New releases automatically use a new Core-version cache key.','','Rules apply only when the corresponding Apache modules are available. Application routes, authenticated HTML, configuration, storage, SQL, logs, and other protected files are not made cacheable.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
