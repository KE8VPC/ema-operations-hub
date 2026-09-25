INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_milestone,is_pinned,created_at,updated_at)
VALUES
('Mapping-1.31.1-alpha',
 'Agency map workspaces and external sources',
 'Completes the accepted organization-owned mapping milestone with field editing, controlled sharing, authorized source references, reviewed imports, provenance, recovery, printing, and verified read-only access.',
 'released','2026-09-25',
 'Organization-owned agency map workspaces\nPoint, line, and polygon field editing with overlap review\nCross-agency view and collaborate sharing\nPrintable workspace maps\nAuthorized live-source references\nReviewed KML and GeoJSON snapshot imports',
 'Imported features retain source provenance while allowing separate operational display names. Removed workspace features can be restored without changing their original sources. The built-in Viewer role receives read-only operational-map access on upgrades and clean installations.',
 'Final hosted acceptance confirmed that Viewer accounts receive view-only workspace rendering and that direct feature-editor, source-management, and import routes return non-disclosing not-found responses.',
 'Workspace sharing does not bypass per-source authorization. Imports are staged and explicitly approved, modification routes remain permission protected, and administrative 2FA reset requirements can be cleared only when the current role policy permits optional enrollment.',
 1,1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE
 title=VALUES(title),
 summary=VALUES(summary),
 status='released',
 release_date=VALUES(release_date),
 additions=VALUES(additions),
 improvements=VALUES(improvements),
 fixes=VALUES(fixes),
 security_notes=VALUES(security_notes),
 is_public=1,
 is_milestone=1,
 is_pinned=0,
 updated_at=NOW();
