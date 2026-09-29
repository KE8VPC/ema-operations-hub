ALTER TABLE cad_provider_adapter_states
 ADD COLUMN encrypted_access_token MEDIUMTEXT NULL AFTER polling_enabled,
 ADD COLUMN access_token_expires_at DATETIME NULL AFTER encrypted_access_token;