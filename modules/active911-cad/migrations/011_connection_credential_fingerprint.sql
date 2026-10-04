ALTER TABLE cad_provider_connections
  ADD COLUMN credential_fingerprint CHAR(64) NULL AFTER encrypted_refresh_token,
  ADD INDEX cad_connection_credential_fingerprint_idx (credential_fingerprint);