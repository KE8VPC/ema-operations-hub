INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Weather 0.3.2-alpha','Readable public weather-alert details','Public-home weather alerts now expand in place to show the NWS description and safety instructions without opening raw API data.','ready_for_testing',NULL,'An accessible Show details disclosure and a human-readable Weather.gov active-alerts link.','Visitors can review useful alert content without leaving the public home screen.','Replaced the raw per-alert JSON link on the public home screen.','NWS text is escaped before display; the original source URL remains stored for provenance but is not exposed by this public control.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
