-- Add simple, explicit description matches; preserve all existing rules.
ALTER TABLE cad_connection_routes MODIFY match_kind ENUM('agency','pagegroup','unit','cad_code','fallback','dispatch_label','details') NOT NULL;
