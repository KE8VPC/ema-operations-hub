INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Mapping 1.9.0-alpha','County GIS snapshot archive management','System Administrators can permanently remove obsolete county GIS snapshots when retention limits or storage require cleanup.','ready_for_testing',NULL,'Guarded obsolete-snapshot deletion from GIS imports and sync.','Stored feature count and payload size are included in the audit record.','','Active and rollback snapshots are protected. Unfinished imports must be cancelled first. Cleanup is serialized, CSRF-confirmed, permission-checked, and never deletes incidents, stations, assessments, or other operational records.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
