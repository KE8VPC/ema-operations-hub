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
            if($configured>0){$q=Database::connection()->prepare('SELECT id FROM organizations WHERE id=?');$q->execute([$configured]);if($q->fetchColumn())return $configured;}
            return (int)Database::connection()->query('SELECT id FROM organizations ORDER BY id LIMIT 1')->fetchColumn();
        }catch(\Throwable){return 0;}
    }
    public static function canCreateAgency():bool
    {
        if(!self::enabled())return true;
        try{return (int)Database::connection()->query('SELECT COUNT(*) FROM organizations')->fetchColumn()===0;}catch(\Throwable){return false;}
    }
}
