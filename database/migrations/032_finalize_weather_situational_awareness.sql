UPDATE changelog_releases
SET title='Weather Situational Awareness',
    status='released',
    release_date='2026-09-04',
    is_public=1,
    updated_at=NOW()
WHERE version='1.3.18';
