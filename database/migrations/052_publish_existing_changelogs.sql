-- One-time publication decision requested by the project owner.
-- Preserve historical dates, text, pinning and attribution. No test results change.
INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('1.3.39','Historical changelog publication','Publish existing changelog entries consistently on upgrades and fresh installations.','released','2026-09-12','','Existing entries are marked Released and Public. Future entries retain their own publication settings.','Preserve the approved publication status of historical module entries during fresh installation.','Publication status does not certify deferred acceptance checks.',1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;

UPDATE changelog_releases
SET status='released',is_public=1,updated_at=NOW()
WHERE status<>'released' OR is_public<>1;
