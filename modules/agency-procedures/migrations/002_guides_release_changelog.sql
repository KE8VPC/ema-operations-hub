INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('procedures-0.1.1-alpha','Guides, Help and Agency Procedures','Accepted Guides navigation with independent Help and Procedures modules, agency-scoped procedure management, and agency branding on printable procedures.','released','2026-09-09','Guides menu with Help and Procedures; local procedure drafting, publishing, archiving, search and print.','Agency logos and configured headers on printable procedures.','','Agency membership checks, separate view/manage/print permissions, CSRF protection and concurrent-edit checks.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
