CREATE TABLE IF NOT EXISTS cad_connection_route_participants (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 route_id BIGINT UNSIGNED NOT NULL,
 organization_id BIGINT UNSIGNED NOT NULL,
 created_by BIGINT UNSIGNED NOT NULL,
 created_at DATETIME NOT NULL,
 CONSTRAINT cad_route_participant_route_fk FOREIGN KEY (route_id) REFERENCES cad_connection_routes(id) ON DELETE CASCADE,
 CONSTRAINT cad_route_participant_org_fk FOREIGN KEY (organization_id) REFERENCES organizations(id),
 CONSTRAINT cad_route_participant_user_fk FOREIGN KEY (created_by) REFERENCES users(id),
 UNIQUE KEY cad_route_participant_uq(route_id,organization_id),
 INDEX cad_route_participant_org_idx(organization_id,route_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;