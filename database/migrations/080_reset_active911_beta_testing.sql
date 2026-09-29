-- One-time beta-testing reset. This permanently clears Active911/CAD
-- connection configuration and imported CAD intake data. It intentionally
-- does not delete local incidents that may have been created separately.

DELETE FROM scheduled_job_runs WHERE job_key='active911_alert_poll';

UPDATE scheduled_jobs
SET interval_seconds=300,
    is_enabled=0,
    allow_pseudo_cron=0,
    next_run_at=NULL,
    last_started_at=NULL,
    last_completed_at=NULL,
    last_success_at=NULL,
    last_result=NULL,
    consecutive_failures=0,
    lease_token=NULL,
    lease_expires_at=NULL,
    updated_at=NOW()
WHERE job_key='active911_alert_poll';

DELETE FROM cad_incident_links;
DELETE FROM cad_event_actions;
DELETE FROM cad_event_agency_proposals;
DELETE FROM cad_event_routing_decisions;
DELETE FROM cad_event_sources;
DELETE FROM cad_event_revisions;
DELETE FROM cad_duplicate_proposals;
DELETE FROM cad_events;

DELETE FROM cad_provider_adapter_previews;
DELETE FROM cad_provider_adapter_states;
DELETE FROM cad_connection_members;
DELETE FROM cad_connection_routes;
DELETE FROM cad_provider_connections;
DELETE FROM cad_agency_mappings;
DELETE FROM cad_value_mappings;

INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES
 ('active911.mode','offline',NULL,NOW()),
 ('active911.auto_create','0',NULL,NOW()),
 ('active911.outbound_enabled','0',NULL,NOW())
ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value),updated_by=NULL,updated_at=NOW();

UPDATE cad_provider_profiles
SET adapter_type='offline_fixture',is_enabled=0,updated_at=NOW()
WHERE provider_key='active911';

DELETE FROM audit_logs
WHERE action LIKE 'active911.%' OR action='agency_active911.connection_saved';
