-- Makes the Active911 refresh-token fingerprint safeguard available through
-- the normal System Updates page as well as the module updater. Each step is
-- safe when module migration 011 has already applied the same schema change.
SET @column_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='cad_provider_connections' AND COLUMN_NAME='credential_fingerprint');
SET @migration_sql=IF(@column_exists=0,"ALTER TABLE cad_provider_connections ADD COLUMN credential_fingerprint CHAR(64) NULL AFTER encrypted_refresh_token",'SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;

SET @index_exists=(SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='cad_provider_connections' AND INDEX_NAME='cad_connection_credential_fingerprint_idx');
SET @migration_sql=IF(@index_exists=0,"ALTER TABLE cad_provider_connections ADD INDEX cad_connection_credential_fingerprint_idx (credential_fingerprint)",'SELECT 1');
PREPARE migration_stmt FROM @migration_sql;
EXECUTE migration_stmt;
DEALLOCATE PREPARE migration_stmt;