UPDATE changelog_releases
SET status='released',
    release_date=COALESCE(release_date,CURDATE()),
    is_public=1,
    is_pinned=0,
    updated_at=NOW()
WHERE status<>'released'
   OR is_public<>1
   OR is_pinned<>0
   OR release_date IS NULL;

INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('1.3.49','Completed changelog normalization','Aligns every existing Core, module, and plugin changelog entry with the accepted hosted release state.','released','2026-09-20','','All existing entries are public, released, unpinned, and assigned a release date when one was missing.','Prevents older accepted entries from remaining in Ready for Testing, Testing, Development, or Planned states after an update or clean installation.','This changes release-note presentation only. It does not activate modules, alter permissions, expose operational records, or bypass migration checksum validation.',1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status='released',release_date=COALESCE(release_date,VALUES(release_date)),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),is_public=1,is_pinned=0,updated_at=NOW();
