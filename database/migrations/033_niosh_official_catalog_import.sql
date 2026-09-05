INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.19','NIOSH Official Catalog Import','Adds administrator-initiated import of authoritative CDC/NIOSH Pocket Guide and NMAM catalog metadata.','ready_for_testing',NULL,
'NIOSH Pocket Guide chemical metadata import by index letter\nNIOSH NMAM 5th Edition method-index import\nOfficial source URL, retrieval timestamp, source-index URL, and import fingerprint provenance',
'Imports merge Pocket Guide synonyms by official chemical record, preserve verification and incident-link history, and can be safely rerun to refresh metadata',
'','Only hard-coded HTTPS CDC sources are requested. Imports are manual, audited, transactional, size-bounded, and leave new records in Verification needed status pending human review.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
