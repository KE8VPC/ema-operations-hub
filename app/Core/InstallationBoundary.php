<?php
declare(strict_types=1);
namespace App\Core;

/** Retired tenancy endpoints cannot be revived by a setting or a saved form. */
final class InstallationBoundary
{
    public static function retiredPermission(string $permission):bool
    {
        return str_starts_with($permission,'epcr.') || in_array($permission,['incidents.share','agency_relationships.manage','mapping.workspaces.share'],true);
    }
    public static function retired(string $path):bool
    {
        foreach(['/epcr','/workspaces','/admin/agency-preview','/admin/agency-relationships','/admin/organizations/transfer','/admin/organizations/delete','/admin/incidents/reassign','/operational-map/workspaces/sharing'] as $prefix){
            if($path===$prefix||str_starts_with($path,$prefix.'/'))return true;
        }
        return in_array($path,['/admin/situational-awareness/dashboard/shares','/incidents/share/revoke','/cad-intake/add-routed-participant'],true);
    }

    public static function guard(string $path):void
    {
        if(!self::retired($path))return;
        Auth::requireLogin();
        if($path==='/epcr'||str_starts_with($path,'/epcr/'))throw new HttpException(410,'This feature has been removed. Existing records have been retained.');
        if($path==='/workspaces'&&!Request::isPost())Url::redirect('dashboard');
        throw new HttpException(410,'This installation supports one agency. Local workspace switching, impersonation and cross-agency access grants have been retired.');
    }
}
