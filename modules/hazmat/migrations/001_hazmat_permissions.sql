INSERT IGNORE INTO permissions(name,slug,description) VALUES ('View HazMat tools','hazmat.view','Open chemical references and reviewed map-file exchange tools');
INSERT IGNORE INTO role_permissions(role_id,permission_id) SELECT r.id,p.id FROM roles r JOIN permissions p ON p.slug='hazmat.view' WHERE r.slug IN ('system-admin','agency-admin');
