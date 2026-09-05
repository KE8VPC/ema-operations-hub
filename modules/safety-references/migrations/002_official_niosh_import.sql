SET @safety_source_retrieved_exists=(SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='safety_references' AND COLUMN_NAME='source_retrieved_at');
SET @safety_source_retrieved_sql=IF(@safety_source_retrieved_exists=0,'ALTER TABLE safety_references ADD COLUMN source_retrieved_at DATETIME NULL AFTER published_on, ADD COLUMN source_index_url VARCHAR(1000) NULL AFTER source_retrieved_at, ADD COLUMN import_hash CHAR(64) NULL AFTER source_index_url, ADD COLUMN imported_by BIGINT UNSIGNED NULL AFTER import_hash, ADD INDEX safety_reference_retrieved_idx(source_retrieved_at), ADD CONSTRAINT safety_reference_imported_by_fk FOREIGN KEY(imported_by) REFERENCES users(id) ON DELETE SET NULL','SELECT 1');
PREPARE safety_source_retrieved_statement FROM @safety_source_retrieved_sql;
EXECUTE safety_source_retrieved_statement;
DEALLOCATE PREPARE safety_source_retrieved_statement;

INSERT INTO safety_reference_catalogs(catalog_key,name,publisher,official_url,description,is_enabled,created_at,updated_at)
VALUES('niosh-npg','NIOSH Pocket Guide to Chemical Hazards','CDC / National Institute for Occupational Safety and Health','https://www.cdc.gov/niosh/npg/','Official chemical-record metadata imported from CDC/NIOSH indexes. Records link to the current CDC source and require local verification before operational reliance.',1,NOW(),NOW())
ON DUPLICATE KEY UPDATE name=VALUES(name),publisher=VALUES(publisher),official_url=VALUES(official_url),description=VALUES(description),is_enabled=1,updated_at=NOW();

UPDATE safety_reference_catalogs SET description='Official NMAM method metadata imported from CDC/NIOSH indexes. Method selection and sampling protocols require qualified industrial-hygiene review.',updated_at=NOW() WHERE catalog_key='niosh-nmam';
