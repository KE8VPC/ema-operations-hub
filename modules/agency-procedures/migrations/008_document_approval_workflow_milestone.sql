INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('agency-document-library-0.4.0-alpha','Controlled document approval workflow','Completed hosted acceptance for organization-scoped draft, review, approval, replacement-revision, attachment, acknowledgment, and supersession workflows.','released','2026-09-26','Separate draft, review, approval, replacement, and supersession actions with append-only workflow history.','Readers retain the last approved snapshot and its attachments while a newer revision is prepared and reviewed.','','Independent manage and approve permissions, organization-scoped reader and management access, locked submitted revisions, required workflow reasons, and non-disclosing direct-access denials.',1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
