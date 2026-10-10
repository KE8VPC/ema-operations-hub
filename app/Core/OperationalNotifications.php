<?php
declare(strict_types=1);
namespace App\Core;

final class OperationalNotifications
{
    public static function incidentCreated(int $incidentId, int $organizationId, string $incidentNumber, string $incidentName, bool $restricted, int $createdBy=0): void
    {
        try {
            $restrictedPermission = $restricted ? " AND EXISTS(SELECT 1 FROM user_roles rur JOIN role_permissions rrp ON rrp.role_id=rur.role_id JOIN permissions rp ON rp.id=rrp.permission_id AND rp.slug='incidents.view_restricted' WHERE rur.user_id=u.id)" : '';
            $sql = "SELECT DISTINCT u.id,u.name,u.email FROM users u WHERE u.is_active=1 AND u.email_verified_at IS NOT NULL AND EXISTS(SELECT 1 FROM user_roles ur JOIN role_permissions rpr ON rpr.role_id=ur.role_id JOIN permissions p ON p.id=rpr.permission_id AND p.slug='incidents.view' WHERE ur.user_id=u.id) AND (EXISTS(SELECT 1 FROM user_organizations uo WHERE uo.user_id=u.id AND uo.organization_id=? AND uo.is_active=1 AND uo.can_view_incidents=1) OR EXISTS(SELECT 1 FROM user_roles sur JOIN roles sr ON sr.id=sur.role_id WHERE sur.user_id=u.id AND sr.slug='system-admin')){$restrictedPermission}";
            $sql=str_replace("EXISTS(SELECT 1 FROM user_roles ur JOIN role_permissions rpr ON rpr.role_id=ur.role_id JOIN permissions p ON p.id=rpr.permission_id AND p.slug='incidents.view' WHERE ur.user_id=u.id)",AgencyWorkspace::permissionSql('u.id',(string)$organizationId,'incidents.view'),$sql);
            $sql=str_replace("EXISTS(SELECT 1 FROM user_roles rur JOIN role_permissions rrp ON rrp.role_id=rur.role_id JOIN permissions rp ON rp.id=rrp.permission_id AND rp.slug='incidents.view_restricted' WHERE rur.user_id=u.id)",AgencyWorkspace::permissionSql('u.id',(string)$organizationId,'incidents.view_restricted'),$sql);
            $stmt = Database::connection()->prepare($sql);
            $stmt->execute([$organizationId]);
            $url = Url::to('incidents/view?id=' . $incidentId);
            foreach ($stmt->fetchAll() as $recipient) {
                $text = "A new incident is available for your agency.\n\nIncident: {$incidentNumber}\nName: {$incidentName}\n\n{$url}";
                $html = '<p>A new incident is available for your agency.</p><p>Incident: <strong>' . htmlspecialchars($incidentNumber, ENT_QUOTES, 'UTF-8') . '</strong><br>Name: ' . htmlspecialchars($incidentName, ENT_QUOTES, 'UTF-8') . '</p><p><a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">Open incident</a></p>';
                EmailManager::queue((int) $recipient['id'], (string) $recipient['email'], (string) $recipient['name'], 'New incident created: ' . $incidentNumber, $text, $html, 'incident_created', 'incident-created-' . $incidentId . '-' . (int) $recipient['id'], ['incident_number'=>$incidentNumber,'incident_name'=>$incidentName,'url'=>$url,'link_label'=>'Open incident']);
            }
        } catch (\Throwable $e) {
            ErrorHandler::log($e, 'incident-created-email');
        }
    }

    public static function incidentSharedToOrganization(int $incidentId, int $organizationId, int $sharedBy=0): void
    {
        try {
            $incidentQuery = Database::connection()->prepare('SELECT incident_number,name,is_restricted FROM incidents WHERE id=? AND voided_at IS NULL');
            $incidentQuery->execute([$incidentId]);
            $incident = $incidentQuery->fetch();
            if (!$incident) return;
            $restrictedPermission = !empty($incident['is_restricted']) ? " AND EXISTS(SELECT 1 FROM user_roles rur JOIN role_permissions rrp ON rrp.role_id=rur.role_id JOIN permissions rp ON rp.id=rrp.permission_id AND rp.slug='incidents.view_restricted' WHERE rur.user_id=u.id)" : '';
            $sql = "SELECT DISTINCT u.id,u.name,u.email FROM users u WHERE u.is_active=1 AND u.email_verified_at IS NOT NULL AND EXISTS(SELECT 1 FROM user_roles ur JOIN role_permissions rpr ON rpr.role_id=ur.role_id JOIN permissions p ON p.id=rpr.permission_id AND p.slug='incidents.view' WHERE ur.user_id=u.id) AND (EXISTS(SELECT 1 FROM user_organizations uo WHERE uo.user_id=u.id AND uo.organization_id=? AND uo.is_active=1 AND uo.can_view_incidents=1) OR EXISTS(SELECT 1 FROM user_roles sur JOIN roles sr ON sr.id=sur.role_id WHERE sur.user_id=u.id AND sr.slug='system-admin')){$restrictedPermission}";
            $sql=str_replace("EXISTS(SELECT 1 FROM user_roles ur JOIN role_permissions rpr ON rpr.role_id=ur.role_id JOIN permissions p ON p.id=rpr.permission_id AND p.slug='incidents.view' WHERE ur.user_id=u.id)",AgencyWorkspace::permissionSql('u.id',(string)$organizationId,'incidents.view'),$sql);
            $sql=str_replace("EXISTS(SELECT 1 FROM user_roles rur JOIN role_permissions rrp ON rrp.role_id=rur.role_id JOIN permissions rp ON rp.id=rrp.permission_id AND rp.slug='incidents.view_restricted' WHERE rur.user_id=u.id)",AgencyWorkspace::permissionSql('u.id',(string)$organizationId,'incidents.view_restricted'),$sql);
            $stmt = Database::connection()->prepare($sql);
            $stmt->execute([$organizationId]);
            $url = Url::to('incidents/view?id=' . $incidentId);
            foreach ($stmt->fetchAll() as $recipient) {
                $text = "An incident was shared with your agency.\n\nIncident: {$incident['incident_number']}\nName: {$incident['name']}\n\n{$url}";
                $html = '<p>An incident was shared with your agency.</p><p>Incident: <strong>' . htmlspecialchars((string) $incident['incident_number'], ENT_QUOTES, 'UTF-8') . '</strong><br>Name: ' . htmlspecialchars((string) $incident['name'], ENT_QUOTES, 'UTF-8') . '</p><p><a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">Open incident</a></p>';
                EmailManager::queue((int) $recipient['id'], (string) $recipient['email'], (string) $recipient['name'], 'Incident shared with your agency: ' . $incident['incident_number'], $text, $html, 'incident_shared', 'incident-shared-' . $incidentId . '-' . $organizationId . '-' . (int) $recipient['id'], ['incident_number'=>$incident['incident_number'],'incident_name'=>$incident['name'],'url'=>$url,'link_label'=>'Open incident']);
            }
        } catch (\Throwable $e) {
            ErrorHandler::log($e, 'incident-shared-email');
        }
    }

}
