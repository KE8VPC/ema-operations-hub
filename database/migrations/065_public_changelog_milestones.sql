ALTER TABLE changelog_releases
ADD COLUMN is_milestone TINYINT(1) NOT NULL DEFAULT 0 AFTER is_public,
ADD INDEX changelog_milestone_idx(is_milestone,is_public,status,release_date);

UPDATE changelog_releases SET is_milestone=0;

UPDATE changelog_releases
SET is_milestone=1,updated_at=NOW()
WHERE version IN (
 '1.2.0','1.2.3','1.2.4','1.3.1','1.3.4','1.3.13','1.3.14',
 '1.3.17','1.3.20','1.3.24','1.3.27','1.3.32','1.3.37',
 'Mapping-1.18.2-alpha'
)
AND status='released'
AND is_public=1;
