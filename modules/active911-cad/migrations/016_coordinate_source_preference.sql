ALTER TABLE cad_provider_connections ADD COLUMN coordinate_source ENUM('provider','details') NOT NULL DEFAULT 'provider';
