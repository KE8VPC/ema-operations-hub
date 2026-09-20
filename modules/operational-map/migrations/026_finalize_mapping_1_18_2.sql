UPDATE changelog_releases
SET status='released',release_date=COALESCE(release_date,'2026-09-19'),is_public=1,is_pinned=0,updated_at=NOW()
WHERE version IN (
 'Mapping-1.15.0-alpha','Mapping-1.15.1-alpha','Mapping-1.15.2-alpha',
 'Mapping-1.16.0-alpha','Mapping-1.16.1-alpha',
 'Mapping-1.17.0-alpha','Mapping-1.17.1-alpha',
 'Mapping-1.18.0-alpha','Mapping-1.18.1-alpha','Mapping-1.18.2-alpha'
);
