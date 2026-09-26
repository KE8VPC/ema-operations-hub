INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_milestone,is_pinned,created_at,updated_at)
VALUES
('1.3.55','SITREP operational context',
 'Accepted incident-linked situation-report briefing with current damage assessments, local closures and mapped weather, kept separate from saved and approved report content.',
 'released','2026-09-26',
 'Incident-scoped damage and active local closure summaries with source timestamps and bounded lists. Mapped weather matching and authorized operational-map navigation.',
 'Explicit current-source versus reporting-period labels, independent optional-module and permission fallback, and deliberate incorporation into saved report revisions. Hosted administrator, Viewer, module disable/restore, and desktop/mobile workflows accepted.',
 'SITREP list, detail and print incident references honor incident access, restricted-record rules and voided state. Inaccessible incident labels and links are omitted from read-only presentation.',
 'Live context is not automatically included in saved or printable reports. Stored links, narrative fields and revision history are preserved. Broader provider-fixture and access permutations remain documented separately; no live provider settings or permissions are changed.',
 1,1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE
 title=VALUES(title),summary=VALUES(summary),status='released',release_date=VALUES(release_date),
 additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),
 is_public=1,is_milestone=1,is_pinned=0,updated_at=NOW();
