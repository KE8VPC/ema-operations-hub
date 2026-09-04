UPDATE changelog_releases SET title='Organization Branding Foundation',status='released',release_date='2026-09-03',is_public=1,updated_at=NOW() WHERE version='1.3.15';

INSERT INTO changelog_releases(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES('1.3.16','Weather and Alerts Foundation','Adds a modular, internal-only official NWS alert ingestion and lifecycle foundation.','ready_for_testing',NULL,
'Weather and Alerts 0.1.0-alpha module\nOfficial NWS active-alert polling\nState or territory and optional UGC monitoring scope\nInternal active-alert and history views\nScheduled and pseudo-cron job support',
'Provider health state, update deduplication, alert revision history, manual polling, and module health checks',
'','NWS requests are restricted to api.weather.gov, use bounded timeouts, identify the application, and cannot publish warnings or trigger operational actions in this release.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title),summary=VALUES(summary),status=VALUES(status),additions=VALUES(additions),improvements=VALUES(improvements),security_notes=VALUES(security_notes),updated_at=NOW();
