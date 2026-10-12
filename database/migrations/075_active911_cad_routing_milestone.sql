INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_milestone,is_pinned,created_at,updated_at)
VALUES
('Active911/CAD 0.4.0-alpha',
 'Shared-account routing and review provenance',
 'Completes hosted acceptance of the fictional offline multi-agency routing milestone without connecting to or transmitting through a live dispatch provider.',
 'released','2026-09-25',
 'Disabled organization-owned and multi-agency connection records\nShared-account agencies, pagegroups, sub-teams, and units\nExact agency, pagegroup, unit, and CAD-code routing\nReviewed fallback routing\nPer-connection observations and cross-feed event consolidation',
 'Every fictional import records its selected organization, resolution type, matched rule or catalog member, and a plain-language reason. Administrator Help now documents subgroup hierarchy, routing priority, fallback behavior, fictional testing, and the protected review workflow.',
 'Hosted acceptance confirmed routing to the selected test agency, team pagegroup routing, unmatched fallback routing to a separate test agency, and duplicate provider-event consolidation without creating an additional review event.',
 'All connections remain disabled with credential state none. The milestone performs no provider request, mailbox poll, scheduled import, outbound alert, automatic incident creation, or access grant.',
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
