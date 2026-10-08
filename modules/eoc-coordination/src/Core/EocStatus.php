<?php
declare(strict_types=1);
namespace Modules\EocCoordination\Core;
use App\Core\{Database};

final class EocStatus
{
    public static function internalForOrganization(int $organizationId): ?array
    {
        if ($organizationId < 1 || !self::available()) return null;
        $stmt=Database::connection()->prepare("SELECT s.*,p.name profile_name,p.slug profile_slug,l.display_code,l.title level_title,l.description level_description,l.activities level_activities,l.color level_color,l.canonical_severity,a.activation_number,a.name activation_name,u.name updated_by_name FROM eoc_status_states s JOIN eoc_status_profiles p ON p.id=s.profile_id JOIN eoc_status_levels l ON l.id=s.level_id LEFT JOIN eoc_activations a ON a.id=s.activation_id LEFT JOIN users u ON u.id=s.updated_by WHERE s.organization_id=?");
        $stmt->execute([$organizationId]);return $stmt->fetch()?:null;
    }

    public static function publicForOrganization(int $organizationId): ?array
    {
        $state=self::internalForOrganization($organizationId);if(!$state||$state['public_mode']==='hidden')return null;
        if($state['public_mode']==='manual'){$label=trim((string)$state['public_label']);$summary=trim((string)$state['public_summary']);$color=(string)$state['public_color'];}
        else{$stmt=Database::connection()->prepare('SELECT public_enabled,public_label,public_summary,public_color FROM eoc_status_levels WHERE id=?');$stmt->execute([$state['level_id']]);$mapping=$stmt->fetch();if(!$mapping||!(int)$mapping['public_enabled'])return null;$label=(string)$mapping['public_label'];$summary=(string)$mapping['public_summary'];$color=(string)$mapping['public_color'];}
        if($label==='')return null;if(!preg_match('/^#[0-9A-Fa-f]{6}$/',$color))$color='#6c757d';
        $state['published_label']=$label;$state['published_summary']=$summary;$state['published_color']=$color;$state['is_stale']=$state['review_at']&&strtotime((string)$state['review_at'])<time();return $state;
    }

    public static function available():bool
    {
        try{return (int)Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('eoc_status_profiles','eoc_status_levels','eoc_status_states','eoc_status_history')")->fetchColumn()===4;}catch(\Throwable){return false;}
    }
}
