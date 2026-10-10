<?php
declare(strict_types=1);
namespace App\Core;

final class Audit
{
    public static function log(string $action, string $entityType = '', ?int $entityId = null, array $details = []): void
    {
        try {
            $stmt = Database::connection()->prepare('INSERT INTO audit_logs (user_id, organization_id, action, entity_type, entity_id, ip_address, user_agent, details, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())');
            $user = Auth::realUser();
            if(AgencyWorkspace::id())$details['agency_workspace']=['organization_id'=>AgencyWorkspace::id(),'support'=>AgencyWorkspace::support()];
            if(AgencyPreview::active())$details['agency_preview']=['user_id'=>(int)Auth::user()['id'],'organization_id'=>(int)Auth::user()['organization_id'],'mode'=>'delegated_edit'];
            $stmt->execute([$user['id'] ?? null, Auth::user()['organization_id'] ?? null, $action, $entityType, $entityId, $_SERVER['REMOTE_ADDR'] ?? null, substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500), json_encode($details, JSON_UNESCAPED_SLASHES)]);
        } catch (\Throwable $e) { ErrorHandler::log($e); }
    }
}
