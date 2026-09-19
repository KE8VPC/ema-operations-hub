INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('Weather 0.3.1-alpha','Weather alerts on staff Home','Permission-aware current NWS alert summary on the authenticated Home dashboard.','ready_for_testing',NULL,'Up to three highest-priority active alerts with severity, area, expiration, full-list link, and total active count.','Distinct no-alert, stale, unavailable, restricted, and disabled states.','','Uses the existing weather_alerts.view permission and stored local alert data. It does not poll NWS from the dashboard, auto-create incidents, activate the EOC, or change public publication.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
