INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('agency-document-library-0.5.0-alpha','MOU and agreement lifecycle management','Completed hosted acceptance for revision-aware, organization-scoped MOU and agreement lifecycle metadata.','released','2026-09-26','Focused Agreements workspace with parties, execution and lifecycle dates, renewal tracking, signatories, external references, and local status.','Agreement metadata follows controlled document revisions so approved-reader information remains stable while replacement drafts are prepared.','','Existing organization membership, document visibility, draft-only editing, CSRF protection, date validation, audit logging, and non-disclosing direct-access controls remain enforced.',1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
