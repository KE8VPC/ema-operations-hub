INSERT IGNORE INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES(
 '1.3.57',
 'Clean-install profiles and module setup',
 'Clarifies single-agency and multi-agency setup and makes Weather and HazMat capabilities easier to configure.',
 'released',
 '2026-10-19',
 'Added official NWS county choices for agency alert monitoring, with manual UGC entry retained.',
 'Grouped NIOSH and Emergency Response Guidebook under HazMat; single-agency installations now keep Site and Agency Administration in one workspace and use the installed application name in legacy branding.',
 'Blocked extra organization creation in single-agency installs; corrected County and State autofill hints; removed the duplicate County EMA classification and normalized existing records; clarified member identifiers; showed included-module migrations with their parent module.',
 '',
 1,
 0,
 NOW(),
 NOW()
);

UPDATE organizations SET type='Emergency Management' WHERE type='County EMA';
