ALTER TABLE cad_connection_routes
  ADD COLUMN default_incident_type_id BIGINT UNSIGNED NULL AFTER priority,
  ADD CONSTRAINT cad_route_default_type_fk FOREIGN KEY (default_incident_type_id) REFERENCES incident_types(id) ON DELETE SET NULL;