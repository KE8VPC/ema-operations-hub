INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_milestone,is_pinned,created_at,updated_at)
VALUES
('1.3.56','Agency workspaces, monitoring and HazMat tools',
 'Consolidated development milestone for agency-controlled monitoring, saved reporting evidence, HazMat references, shared search and a clearer Document Library. Local checks passed; remaining hosted and provider acceptance is tracked separately.',
 'released','2026-10-15',
 'Agency workspaces, agency-specific module availability and configuration, administrative assistance and automation controls.
Weather workspace with alerts, river gauges, CoCoRaHS, wind observations and forecasts, and fixed evidence for reporting.
Optional utility outage monitoring with partial-coverage labels, manual observations and saved reporting snapshots.
HazMat references, a live external CAMEO UN/NA report viewer and access to reviewed map-file exchange tools.
Core search for accessible incidents, approved documents and policies, EOC activations and enabled reference indexes.',
 'Compact sidebar navigation and a navigation search field, with larger mobile targets.
Separate HazMat and Document Library navigation. Named Forms/templates, Plans, Policies and procedures, and Checklists pages show existing documents with search and pagination.
About and provider credits refreshed. Approved report evidence remains separate from changing live sources.',
 'NWS point requests normalize coordinate precision before discovery and forecasts; connection failures provide clearer messages.
Agency Weather settings appear under Module administration rather than duplicating the monitoring menu.
HazMat text encoding corrected; procedure labels no longer include SOP.',
 'Search and document sections retain server-side role, agency, sharing and restricted-record checks. Document readers search approved revisions rather than unpublished edits.
The CAMEO viewer loads an explicitly requested four-digit UN/NA report; it is not an offline backup or automatically saved report evidence.
Full security audit, remaining hosted acceptance, native MARPLOT DBZ import and independent plume modeling remain future work. This milestone does not establish NERIS, HIPAA or other certification.',
 1,1,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE
 title=VALUES(title),summary=VALUES(summary),status='released',release_date=VALUES(release_date),
 additions=VALUES(additions),improvements=VALUES(improvements),fixes=VALUES(fixes),security_notes=VALUES(security_notes),
 is_public=1,is_milestone=1,is_pinned=0,updated_at=NOW();
