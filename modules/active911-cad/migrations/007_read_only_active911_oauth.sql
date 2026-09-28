ALTER TABLE cad_provider_connections
 MODIFY adapter_mode ENUM('offline_fixture','oauth_placeholder','active911_oauth') NOT NULL DEFAULT 'offline_fixture';

ALTER TABLE cad_provider_adapter_states
 MODIFY last_status ENUM('not_checked','offline_ready','disabled','configuration_error','provider_unavailable','authentication_failed','rate_limited','success','completed_with_errors') NOT NULL DEFAULT 'not_checked';

INSERT INTO scheduled_jobs(job_key,display_name,interval_seconds,is_enabled,allow_pseudo_cron,next_run_at,updated_at)
VALUES('active911_alert_poll','Active911 read-only alert poll',300,0,0,NULL,NOW())
ON DUPLICATE KEY UPDATE display_name=VALUES(display_name),updated_at=NOW();
