CREATE TABLE IF NOT EXISTS cad_event_routing_decisions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 cad_event_id BIGINT UNSIGNED NOT NULL,
 connection_id BIGINT UNSIGNED NULL,
 organization_id BIGINT UNSIGNED NULL,
 matched_route_id BIGINT UNSIGNED NULL,
 matched_member_id BIGINT UNSIGNED NULL,
 resolution_type ENUM('explicit_rule','member_default','connection_default','legacy_mapping','unmatched') NOT NULL,
 explanation VARCHAR(500) NOT NULL,
 context_json MEDIUMTEXT NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT cad_decision_event_fk FOREIGN KEY(cad_event_id) REFERENCES cad_events(id) ON DELETE CASCADE,
 CONSTRAINT cad_decision_connection_fk FOREIGN KEY(connection_id) REFERENCES cad_provider_connections(id) ON DELETE SET NULL,
 CONSTRAINT cad_decision_org_fk FOREIGN KEY(organization_id) REFERENCES organizations(id),
 CONSTRAINT cad_decision_route_fk FOREIGN KEY(matched_route_id) REFERENCES cad_connection_routes(id) ON DELETE SET NULL,
 CONSTRAINT cad_decision_member_fk FOREIGN KEY(matched_member_id) REFERENCES cad_connection_members(id) ON DELETE SET NULL,
 INDEX cad_decision_event_idx(cad_event_id,created_at),
 INDEX cad_decision_org_idx(organization_id,created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
