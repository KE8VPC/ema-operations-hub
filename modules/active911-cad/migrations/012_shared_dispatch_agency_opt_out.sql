ALTER TABLE organizations ADD COLUMN allow_shared_dispatch_incident_creation TINYINT(1) NOT NULL DEFAULT 0 AFTER allows_user_accounts;
