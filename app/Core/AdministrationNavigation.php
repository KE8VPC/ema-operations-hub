<?php
declare(strict_types=1);
namespace App\Core;
final class AdministrationNavigation
{
    public static function groups(array $moduleItems=[]):array
    {
        $admin=Auth::isSystemAdmin();$agency=Auth::can('agency_admin.manage')&&(int)(Auth::user()['organization_id']??0)>0;
        $rows=[
            'My agency'=>[['Choose workspace','workspaces',!\App\Core\SingleAgencyMode::enabled()],['Agency member roles','agency-admin/access',$agency],['Automatic tasks','agency-admin/automation',$agency],['Report branding','agency-admin/report-branding',$agency],['Module availability','agency-admin/modules',$agency],['Agency administration','agency-admin',$agency],['Agency data backups','admin/backups',$agency&&!$admin&&Auth::can('backups.manage_agency')],['Agency themes and branding','agency-admin/appearance',$agency]],
            'System'=>[['Agency workspaces and support','workspaces',$admin&&!\App\Core\SingleAgencyMode::enabled()],['View as agency user','admin/agency-preview',$admin&&!\App\Core\SingleAgencyMode::enabled()],['System health','health',Auth::can('health.view')],['Application updates','admin/application-updates',$admin],['Database updates','admin/updates',$admin],['Modules','admin/modules',Auth::can('modules.manage')],['Scheduled jobs','admin/scheduled-jobs',Auth::can('scheduler.manage')],['Configuration backup','admin/configuration-backup',$admin],['Data backups','admin/backups',$admin],['Audit log','admin/audit',Auth::can('audit.view')]],
            'Core settings'=>[['Site notice','admin/site-notice',$admin],['Login security','admin/security',Auth::can('security.2fa.manage')],['Themes and branding','admin/appearance',$admin],['Footer settings','admin/footer-settings',Auth::can('settings.footer')],['Public home page','admin/public-home',Auth::can('settings.public_home')],['Email delivery','admin/email',Auth::can('email.manage')],['Changelog','admin/changelog',Auth::can('changelog.manage')]],
            'Users and access'=>[['Organizations and agencies','admin/organizations',Auth::can('organizations.manage')],['Organization capabilities','admin/organization-capabilities',Auth::can('organizations.manage')],['Sharing relationships','admin/agency-relationships',!SingleAgencyMode::enabled()&&(Auth::can('agency_relationships.manage')||$agency)],['Users','admin/users',Auth::can('users.manage')||Auth::can('users.manage_organization')],['Invite user','admin/users/invite',Auth::can('users.manage')||Auth::can('users.manage_organization')||Auth::can('users.invite_organization')],['Roles and permissions','admin/roles',Auth::can('roles.manage')]],
        ];
        if(SingleAgencyMode::enabled()){
            $rows['Installation']=[['Installation profile','agency-admin',$agency],['Report branding','agency-admin/report-branding',$agency],['Participating agencies','admin/participating-agencies',$agency],['Automatic tasks','agency-admin/automation',$agency],['Module availability','agency-admin/modules',$agency],['Installation appearance','agency-admin/appearance',$agency&&!$admin],['Data backups','admin/backups',$agency&&!$admin&&Auth::can('backups.manage_agency')]];
            unset($rows['My agency']);
            $rows['Users and access']=array_values(array_filter($rows['Users and access'],static fn(array $row):bool=>!in_array($row[1],['admin/organizations','admin/agency-relationships'],true)));
        }
        $enabled=ModuleRegistry::available();
        foreach([
            ['module_id'=>'operational-map','label'=>'Map settings','url'=>'admin/operational-map','permission'=>'mapping.manage'],
            ['module_id'=>'pager-audio','label'=>'Audio Intake settings','url'=>'admin/pager-audio','permission'=>'pager_audio.manage'],
        ] as $item)if($admin&&isset($enabled[$item['module_id']]))$moduleItems[]=$item;
        if($admin&&isset($enabled['eoc-coordination']))$rows['Module administration'][]=['EOC recovery','admin/eoc-recovery',true];
        if(isset($enabled['eoc-coordination'])&&Auth::can('eoc_status.manage'))$moduleItems[]=['label'=>'Operational status','url'=>'admin/eoc-status','module_id'=>'eoc-coordination','permission'=>'eoc_status.manage'];
        foreach($moduleItems as $item){if(!isset($enabled[$item['module_id']??''])||!empty($item['permission'])&&!Auth::can($item['permission']))continue;$rows['Module administration'][]=[$item['label'],$item['url'],true];}
        $groups=[];$seen=[];
        foreach($rows as $name=>$items){foreach($items as [$label,$url,$allowed]){if(!$allowed||isset($seen[$url]))continue;$groups[$name][]=['label'=>$label,'url'=>$url];$seen[$url]=true;}}
        return $groups;
    }
}
