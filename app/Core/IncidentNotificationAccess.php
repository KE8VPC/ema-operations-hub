<?php
declare(strict_types=1);
namespace App\Core;

/** Recheck incident mail under the recipient's rights, never the dispatcher's session. */
final class IncidentNotificationAccess
{
    public static function applies(string $category):bool
    {
        return in_array($category,['incident_created','incident_shared'],true);
    }

    public static function allows(?int $userId,string $email,string $category,?string $key):bool
    {
        if(!self::applies($category))return true;
        if(!$userId||!isset(ModuleRegistry::enabled()['incidents']))return false;
        $pattern=$category==='incident_created'?'/^incident-created-([1-9][0-9]*)-([1-9][0-9]*)$/D':'/^incident-shared-([1-9][0-9]*)-([1-9][0-9]*)-([1-9][0-9]*)$/D';
        if(!preg_match($pattern,$key??'',$parts)||(string)$userId!==$parts[count($parts)-1])return false;
        $pdo=Database::connection();
        $q=$pdo->prepare("SELECT u.email,EXISTS(SELECT 1 FROM user_roles ur JOIN roles r ON r.id=ur.role_id WHERE ur.user_id=u.id AND r.slug='system-admin') is_admin FROM users u WHERE u.id=? AND u.is_active=1 AND u.email_verified_at IS NOT NULL");
        $q->execute([$userId]);$user=$q->fetch();
        if(!$user||strcasecmp(trim((string)$user['email']),trim($email))!==0)return false;
        $q=$pdo->prepare('SELECT id,organization_id,is_restricted FROM incidents WHERE id=? AND voided_at IS NULL');
        $q->execute([$parts[1]]);$incident=$q->fetch();if(!$incident)return false;
        if(!SingleAgencyMode::allowsOrganization((int)$incident['organization_id']))return false;
        if(!empty($user['is_admin']))return true;
        $agency=$category==='incident_shared'?(int)$parts[2]:(int)$incident['organization_id'];
        if(!IncidentAvailability::forAgency($agency))return false;
        if(!SingleAgencyMode::allowsOrganization($agency))return false;
        $membershipRestricted=SingleAgencyMode::enabled()?'1=1':'m.can_view_restricted=1';
        $permission=AgencyWorkspace::permissionSql('m.user_id','m.organization_id','incidents.view');
        $restricted=AgencyWorkspace::permissionSql('m.user_id','m.organization_id','incidents.view_restricted');
        $q=$pdo->prepare("SELECT 1 FROM user_organizations m JOIN organizations o ON o.id=m.organization_id AND o.is_active=1 WHERE m.user_id=? AND m.organization_id=? AND m.is_active=1 AND m.can_view_incidents=1 AND $permission AND (?=0 OR (m.organization_id=? AND  $membershipRestricted AND $restricted)) AND (m.organization_id=? OR EXISTS(SELECT 1 FROM incident_shares s WHERE s.incident_id=? AND s.organization_id=m.organization_id AND s.revoked_at IS NULL AND (s.expires_at IS NULL OR s.expires_at>NOW())))");
        $q->execute([$userId,$agency,(int)$incident['is_restricted'],(int)$incident['organization_id'],(int)$incident['organization_id'],(int)$incident['id']]);
        return (bool)$q->fetchColumn();
    }
}
