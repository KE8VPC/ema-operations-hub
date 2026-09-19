INSERT INTO changelog_releases
(version,title,summary,status,release_date,additions,improvements,fixes,security_notes,is_public,is_pinned,created_at,updated_at)
VALUES
('1.3.43','Home quick actions and review notices','Permission-aware operational starting points and focused administrative notices on Home.','ready_for_testing',NULL,'Clickable authorized metric cards, Quick Actions, and Needs Attention panels for weather freshness, module updates, scheduled-job failures, GIS snapshot review, and Pager Audio agency review.','Home links adapt to enabled modules and the signed-in account.','','Links and notices are built server-side from existing permissions. Operational record counts retain existing agency and restricted-record scoping. No action runs from Home and no private record content is published.',0,0,NOW(),NOW())
ON DUPLICATE KEY UPDATE version=version;
