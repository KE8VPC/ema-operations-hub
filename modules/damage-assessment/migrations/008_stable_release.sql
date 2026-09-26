INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('damage-assessment-2.2.2','Damage Assessment stable release','Graduates the hosted-accepted Damage Assessment and Field Operations capability from beta to stable.','released','2026-09-26','','Stable support boundary for organization-scoped online and offline field capture, protected photos, GPS and EXIF provenance, review, recoverable deletion and restoration, printing, and CSV export.','','Existing permissions, organization and incident access controls, protected media delivery, audit history, device authorization, and conflict handling remain enforced.',1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
