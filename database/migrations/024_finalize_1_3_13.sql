UPDATE changelog_releases
SET title='Damage Assessment Completion Release',
    summary='Completes the intended Damage Assessment foundation with recoverable individual-photo lifecycle controls, duplicate evidence detection, bounded device administration, configurable reports, and permission-filtered operational-map visibility.',
    status='released',
    release_date='2026-09-01',
    is_public=1,
    updated_at=NOW()
WHERE version='1.3.13';
