INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('1.3.40','Simplified changelog ordering','Remove changelog pinning and display releases in descending version order.','ready_for_testing',NULL,'','Changelog forms and lists no longer offer or display pins.','Old pin flags no longer override version ordering.','Publication permissions and Released/Public safeguards remain unchanged.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
