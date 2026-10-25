<?php
declare(strict_types=1);
namespace App\Core;

/** Shared installation-profile rules for a single-agency deployment. */
final class SingleAgencyMode
{
    public static function enabled():bool
    {
        try{return Settings::get('installation.mode','')==='single_agency';}catch(\Throwable){return false;}
    }
    public static function organizationId():int
    {
        if(!self::enabled())return 0;
        // Older single-agency installs may already contain stray agency rows.
        // Keep the original agency as the sole selectable workspace; the mode
        // guards prevent those additional rows from being administered here.
        try{
            $configured=(int)Settings::get(SiteDefaultAgency::KEY,'0');
            if($configured>0){$q=Database::connection()->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$configured]);return $q->fetchColumn()?$configured:0;}
            return (int)Database::connection()->query('SELECT id FROM organizations WHERE is_active=1 ORDER BY id LIMIT 1')->fetchColumn();
        }catch(\Throwable){return 0;}
    }
    public static function canCreateAgency():bool
    {
        if(!self::enabled())return true;
        try{return (int)Database::connection()->query('SELECT COUNT(*) FROM organizations')->fetchColumn()===0;}catch(\Throwable){return false;}
    }

    /** Installation boundary, independent of the current user's role. */
    public static function allowsOrganization(int $organizationId):bool
    {
        return !self::enabled() || ($organizationId > 0 && $organizationId === self::organizationId());
    }

    public static function requireOrganization(int $organizationId):void
    {
        if (!self::allowsOrganization($organizationId)) {
            throw new HttpException(404, 'Agency not found in this installation.');
        }
    }

    public static function allowsUser(int $userId):bool
    {
        if (!self::enabled()) return true;
        $organizationId = self::organizationId();
        if ($organizationId < 1 || $userId < 1) return false;
        $q = Database::connection()->prepare('SELECT 1 FROM users u WHERE u.id=? AND (u.organization_id=? OR EXISTS(SELECT 1 FROM user_organizations m WHERE m.user_id=u.id AND m.organization_id=? AND m.is_active=1))');
        $q->execute([$userId, $organizationId, $organizationId]);
        return (bool) $q->fetchColumn();
    }

    /** Scope administrative lists in SQL rather than loading unrelated accounts. */
    public static function userCondition(string $alias='u'):string
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/D', $alias)) throw new \InvalidArgumentException('Invalid user alias.');
        if (!self::enabled()) return '1=1';
        $id = self::organizationId();
        if ($id < 1) return '1=0';
        return "($alias.organization_id=$id OR EXISTS(SELECT 1 FROM user_organizations solo_member WHERE solo_member.user_id=$alias.id AND solo_member.organization_id=$id AND solo_member.is_active=1))";
    }

    public static function requireUser(int $userId):void
    {
        if (!self::allowsUser($userId)) throw new HttpException(404, 'User not found in this installation.');
    }

    /** Return only the configured agency in solo mode; otherwise return the requested organization list. */
    public static function organizations(string $columns='id,name',bool $includeInactive=false):array
    {
        $allowed=['id','name','type','is_active'];$fields=array_values(array_unique(array_map('trim',explode(',',$columns))));
        if(!$fields||array_diff($fields,$allowed))throw new \InvalidArgumentException('Unsupported organization list columns.');
        $pdo=Database::connection();$active=$includeInactive?'':' WHERE is_active=1';
        if(self::enabled()){$id=self::organizationId();if($id<1)return[];$query=$pdo->prepare('SELECT '.implode(',',$fields).' FROM organizations WHERE id=?'.($includeInactive?'':' AND is_active=1').' ORDER BY name');$query->execute([$id]);return$query->fetchAll();}
        return$pdo->query('SELECT '.implode(',',$fields).' FROM organizations'.$active.' ORDER BY name')->fetchAll();
    }
}
