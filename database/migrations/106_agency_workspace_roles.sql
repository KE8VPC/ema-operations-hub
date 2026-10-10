-- Agency roles are independent of platform administrator access.
CREATE TABLE IF NOT EXISTS agency_user_roles (
 user_id BIGINT UNSIGNED NOT NULL,
 organization_id BIGINT UNSIGNED NOT NULL,
 role_id BIGINT UNSIGNED NOT NULL,
 updated_by BIGINT UNSIGNED NULL,
 updated_at DATETIME NOT NULL,
 PRIMARY KEY(user_id,organization_id,role_id),
 CONSTRAINT agency_roles_membership_fk FOREIGN KEY(user_id,organization_id) REFERENCES user_organizations(user_id,organization_id) ON DELETE CASCADE,
 CONSTRAINT agency_roles_role_fk FOREIGN KEY(role_id) REFERENCES roles(id),
 CONSTRAINT agency_roles_actor_fk FOREIGN KEY(updated_by) REFERENCES users(id) ON DELETE SET NULL
);
-- Preserve existing permissions for every existing membership. Site Administrator
-- remains a platform role and is never copied into an agency assignment.
INSERT IGNORE INTO agency_user_roles(user_id,organization_id,role_id,updated_at)
 SELECT uo.user_id,uo.organization_id,ur.role_id,NOW()
 FROM user_organizations uo JOIN user_roles ur ON ur.user_id=uo.user_id
 JOIN roles r ON r.id=ur.role_id WHERE r.slug<>'system-admin' AND NOT EXISTS(SELECT 1 FROM agency_user_roles existing WHERE existing.user_id=uo.user_id AND existing.organization_id=uo.organization_id);
