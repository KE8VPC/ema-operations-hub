UPDATE changelog_releases
SET status='released',release_date='2026-09-20',is_public=1,is_pinned=0,updated_at=NOW()
WHERE version IN ('Mapping-1.18.3-alpha','Mapping-1.18.4-alpha','Mapping-1.18.5-alpha');
