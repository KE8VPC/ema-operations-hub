<?php
use App\Core\Auth;
use App\Core\Appearance;
use App\Core\Config;
use App\Core\Csrf;
use App\Core\Migrations;
use App\Core\ModuleMigrator;
use App\Core\ModuleRegistry;
use App\Core\Request;
use App\Core\SafeHtml;
use App\Core\Session;
use App\Core\Settings;
use App\Core\Url;
use App\Core\View;

$user=Auth::user();
$appearance=Appearance::current();
$currentPath=Request::path();
$footerCopyright=str_replace('{year}',date('Y'),(string)Settings::get('footer.copyright','© {year}'));
$allModuleNavigation=ModuleRegistry::navigation();
$moduleSettingsNavigation=array_values(array_filter($allModuleNavigation,static fn(array $item):bool=>str_starts_with('/'.trim((string)($item['url']??''),'/'),'/admin/')&&(empty($item['permission'])||Auth::can($item['permission']))));
$moduleNavigation=array_values(array_filter($allModuleNavigation,static fn(array $item):bool=>!str_starts_with('/'.trim((string)($item['url']??''),'/'),'/admin/')));
$enabledNavigationModules=array_column($allModuleNavigation,'module_id');
foreach([
 ['module_id'=>'operational-map','label'=>'Map settings','url'=>'admin/operational-map','permission'=>'mapping.manage'],
 ['module_id'=>'pager-audio','label'=>'Pager Audio settings','url'=>'admin/pager-audio','permission'=>'pager_audio.manage'],
] as $settingsItem){if(in_array($settingsItem['module_id'],$enabledNavigationModules,true)&&Auth::can($settingsItem['permission']))$moduleSettingsNavigation[]=$settingsItem;}
$helpNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>($item['module_id']??'')==='help-center'&&(empty($item['permission'])||Auth::can($item['permission']))));
$nioshNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>($item['module_id']??'')==='safety-references'&&(empty($item['permission'])||Auth::can($item['permission']))));
$weatherNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>($item['module_id']??'')==='weather-alerts'&&(empty($item['permission'])||Auth::can($item['permission']))));
$damageNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>($item['module_id']??'')==='damage-assessment'&&(empty($item['permission'])||Auth::can($item['permission']))));
$incidentToolNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>in_array(($item['module_id']??''),['active911-cad','pager-audio'],true)&&(empty($item['permission'])||Auth::can($item['permission']))));
$resourceNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>in_array(($item['module_id']??''),['safety-references','emergency-response-guidebook','agency-procedures'],true)&&(empty($item['permission'])||Auth::can($item['permission']))));
$situationAdminNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>($item['module_id']??'')==='situational-awareness'&&str_starts_with('/'.trim((string)($item['url']??''),'/'),'/admin/')&&(empty($item['permission'])||Auth::can($item['permission']))));
$pathActive=static function(array $paths)use($currentPath):bool{
    foreach($paths as $path){
        if($path==='/'&&$currentPath==='/')return true;
        if($path!=='/'&&($currentPath===$path||str_starts_with($currentPath,$path.'/')))return true;
    }
    return false;
};
$organizationsActive=$pathActive(['/admin/organizations','/admin/organization-capabilities','/admin/agency-relationships','/admin/users','/admin/roles']);
$agencyAdminActive=$pathActive(['/agency-admin']);
$administrationActive=$pathActive(['/admin/incident-config','/admin/security','/admin/modules','/admin/changelog','/admin/audit','/admin/footer-settings','/admin/appearance','/admin/public-home','/admin/situational-awareness']);
$systemActive=$pathActive(['/health','/admin/scheduled-jobs','/admin/updates','/admin/email']);
$administrationActive=$administrationActive||$pathActive(['/admin/eoc-status'])||$pathActive(array_map(static fn(array $item):string=>'/'.trim((string)$item['url'],'/'),$moduleSettingsNavigation));
$accountActive=$pathActive(['/account']);
$nioshActive=$pathActive(array_map(static fn(array $item):string=>'/'.trim((string)$item['url'],'/'),$nioshNavigation));
$weatherActive=$pathActive(array_map(static fn(array $item):string=>'/'.trim((string)$item['url'],'/'),$weatherNavigation));
$damageActive=$pathActive(array_map(static fn(array $item):string=>'/'.trim((string)$item['url'],'/'),$damageNavigation));
$helpActive=$pathActive(array_map(static fn(array $item):string=>'/'.trim((string)$item['url'],'/'),$helpNavigation));
$eocActive=$pathActive(['/eoc','/sitreps','/admin/eoc-status']);
$incidentToolsActive=$pathActive(array_map(static fn(array $item):string=>'/'.trim((string)$item['url'],'/'),$incidentToolNavigation));
$resourcesActive=$pathActive(array_map(static fn(array $item):string=>'/'.trim((string)$item['url'],'/'),$resourceNavigation));
$showOrganizations=Auth::can('organizations.manage')||Auth::can('agency_relationships.manage')||Auth::can('users.manage')||Auth::can('users.manage_organization')||Auth::can('roles.manage');
$showAgencyAdmin=Auth::can('agency_admin.manage');
$showAdministration=Auth::can('incident_config.manage')||Auth::can('security.2fa.manage')||Auth::can('modules.manage')||Auth::can('changelog.manage')||Auth::can('audit.view')||Auth::can('settings.footer')||Auth::can('settings.public_home')||$moduleSettingsNavigation||Auth::can('eoc_status.manage');
$showSystem=Auth::can('health.view')||Auth::can('scheduler.manage')||Auth::can('email.manage')||Auth::isSystemAdmin();
$allAdministrationActive=$organizationsActive||$agencyAdminActive||$administrationActive||$systemActive;
$showAdminMenu=$showOrganizations||$showAgencyAdmin||$showAdministration||$showSystem;
$coreUpdateCount=0;$moduleUpdateCount=0;$updateStatusError=false;
if(Auth::isSystemAdmin()){
    try{$coreUpdateCount=count(Migrations::pending());}catch(\Throwable){$updateStatusError=true;}
    try{foreach(ModuleRegistry::all() as $module)$moduleUpdateCount+=count(ModuleMigrator::pending($module,false));}catch(\Throwable){$updateStatusError=true;}
}
$totalUpdateCount=$coreUpdateCount+$moduleUpdateCount;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=View::e(Config::get('app.name'))?></title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="<?=View::e(Url::to('public/assets/app.css?v='.Migrations::APP_VERSION))?>" rel="stylesheet">
    <link href="<?=View::e(Url::to('public/assets/navigation.css?v='.Migrations::APP_VERSION.'-admin-menu-1'))?>" rel="stylesheet">
<link href="<?=View::e(Url::to('public/assets/appearance.css?v=7'))?>" rel="stylesheet">
<?php require __DIR__.'/app-icons.php'; ?></head>
<body class="bg-body-tertiary app-shell" data-hub-theme="<?=View::e($appearance['theme'])?>" data-hub-layout="<?=View::e($appearance['layout'])?>">
<a class="visually-hidden-focusable app-skip-link" href="#main-content">Skip to main content</a>
<div class="app-top-dock">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary app-navigation" aria-label="Primary navigation">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold app-brand" href="<?=Url::to('dashboard')?>"><?php if($appearance['logo_url']):?><img class="app-brand-logo" src="<?=View::e($appearance['logo_url'])?>" alt=""><?php endif;?><span class="app-brand-text"><?=View::e($appearance['brand_name'])?><?php if($appearance['agency_name']!==''):?><span class="app-brand-agency"><?=View::e($appearance['agency_name'])?></span><?php endif;?></span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primary-navigation" aria-controls="primary-navigation" aria-expanded="false" aria-label="Toggle main pages"><span class="navbar-toggler-icon"></span></button>
        <div id="primary-navigation" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link <?=$pathActive(['/dashboard'])?'active':''?>" <?=$pathActive(['/dashboard'])?'aria-current="page"':''?> href="<?=Url::to('dashboard')?>">Home</a></li>
                <?php if(Auth::can('incidents.view')||$incidentToolNavigation): ?><li class="nav-item dropdown"><a class="nav-link dropdown-toggle <?=($pathActive(['/incidents'])||$incidentToolsActive)?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Incidents</a><ul class="dropdown-menu"><?php if(Auth::can('incidents.view')):?><li><a class="dropdown-item <?=$pathActive(['/incidents'])?'active':''?>" <?=$pathActive(['/incidents'])?'aria-current="page"':''?> href="<?=Url::to('incidents')?>">All incidents</a></li><?php endif;?><?php foreach($incidentToolNavigation as $tool):$toolPath='/'.trim((string)$tool['url'],'/');?><?php if(Auth::can('incidents.view')):?><li><hr class="dropdown-divider"></li><?php endif;?><li><a class="dropdown-item <?=$pathActive([$toolPath])?'active':''?>" <?=$pathActive([$toolPath])?'aria-current="page"':''?> href="<?=Url::to($tool['url'])?>"><?=View::e($tool['label'])?></a></li><?php endforeach;?></ul></li><?php endif; ?>
                <?php if(isset(\App\Core\ModuleRegistry::enabled()['eoc-coordination'])&&(Auth::can('eoc.view')||Auth::can('sitreps.view'))): ?><li class="nav-item dropdown"><a class="nav-link dropdown-toggle <?=$eocActive?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">EOC</a><ul class="dropdown-menu"><?php if(Auth::can('eoc.view')):?><li><a class="dropdown-item <?=$pathActive(['/eoc'])?'active':''?>" href="<?=Url::to('eoc')?>">Activations</a></li><?php endif;?><?php if(Auth::can('sitreps.view')):?><li><a class="dropdown-item <?=$pathActive(['/sitreps'])?'active':''?>" href="<?=Url::to('sitreps')?>">Situation reports</a></li><?php endif;?></ul></li><?php endif; ?>
                <?php if($resourceNavigation):?><li class="nav-item dropdown"><a class="nav-link dropdown-toggle <?=$resourcesActive?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Resources</a><ul class="dropdown-menu"><?php foreach($resourceNavigation as $resource):$resourcePath='/'.trim((string)$resource['url'],'/');$resourceLabel=($resource['module_id']??'')==='safety-references'?'NIOSH':$resource['label'];?><li><a class="dropdown-item <?=$pathActive([$resourcePath])?'active':''?>" <?=$pathActive([$resourcePath])?'aria-current="page"':''?> href="<?=Url::to($resource['url'])?>"><?=View::e($resourceLabel)?></a></li><?php endforeach;?></ul></li><?php endif;?>
                <?php $nioshRendered=false;$weatherRendered=false;$damageRendered=false;foreach($moduleNavigation as $item): ?>
                    <?php if(in_array(($item['module_id']??''),['help-center','active911-cad','pager-audio','safety-references','emergency-response-guidebook','agency-procedures'],true)) continue; ?>
                    <?php if(($item['module_id']??'')==='safety-references'): ?>
                        <?php if(!$nioshRendered&&$nioshNavigation):$nioshRendered=true; ?>
                        <li class="nav-item"><a class="nav-link <?=$nioshActive?'active':''?>" <?=$nioshActive?'aria-current="page"':''?> href="<?=Url::to($nioshNavigation[0]['url'])?>">NIOSH</a></li>
                        <?php endif; ?>
                    <?php elseif(($item['module_id']??'')==='weather-alerts'): ?>
                        <?php if(!$weatherRendered&&$weatherNavigation):$weatherRendered=true; ?>
                        <?php if(count($weatherNavigation)===1):$weatherItem=$weatherNavigation[0]; ?>
                        <li class="nav-item"><a class="nav-link <?=$weatherActive?'active':''?>" <?=$weatherActive?'aria-current="page"':''?> href="<?=Url::to($weatherItem['url'])?>"><?=View::e($weatherItem['label'])?></a></li>
                        <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?=$weatherActive?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Weather &amp; Alerts</a>
                            <ul class="dropdown-menu">
                                <?php foreach($weatherNavigation as $weatherItem):$weatherPath='/'.trim((string)$weatherItem['url'],'/'); ?>
                                <li><a class="dropdown-item <?=$pathActive([$weatherPath])?'active':''?>" <?=$pathActive([$weatherPath])?'aria-current="page"':''?> href="<?=Url::to($weatherItem['url'])?>"><?=View::e($weatherItem['label']==='Weather & Alerts'?'Current weather and alerts':'Settings')?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <?php endif; ?>
                        <?php endif; ?>
                    <?php elseif(($item['module_id']??'')==='damage-assessment'): ?>
                        <?php if(!$damageRendered&&$damageNavigation):$damageRendered=true; ?>
                        <?php if(count($damageNavigation)===1):$damageItem=$damageNavigation[0]; ?>
                        <li class="nav-item"><a class="nav-link <?=$damageActive?'active':''?>" <?=$damageActive?'aria-current="page"':''?> href="<?=Url::to($damageItem['url'])?>"><?=View::e($damageItem['label'])?></a></li>
                        <?php else: ?>
                        <li class="nav-item dropdown"><a class="nav-link dropdown-toggle <?=$damageActive?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Damage Assessments</a><ul class="dropdown-menu"><?php foreach($damageNavigation as $damageItem):$damagePath='/'.trim((string)$damageItem['url'],'/');?><li><a class="dropdown-item <?=$pathActive([$damagePath])?'active':''?>" href="<?=Url::to($damageItem['url'])?>"><?=View::e($damageItem['label']==='Damage Assessments'?'Assessments':'Devices')?></a></li><?php endforeach;?></ul></li>
                        <?php endif; ?>
                        <?php endif; ?>
                    <?php elseif(($item['module_id']??'')==='situational-awareness'&&str_starts_with('/'.trim((string)$item['url'],'/'),'/admin/')): ?>
                    <?php elseif(empty($item['permission'])||Auth::can($item['permission'])): ?>
                    <?php $modulePath='/'.trim((string)$item['url'],'/'); ?>
                    <li class="nav-item"><a class="nav-link <?=$pathActive([$modulePath])?'active':''?>" <?=$pathActive([$modulePath])?'aria-current="page"':''?> href="<?=Url::to($item['url'])?>"><?=View::e($item['label'])?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
                <li class="nav-item"><a class="nav-link <?=$pathActive(['/about'])?'active':''?>" <?=$pathActive(['/about'])?'aria-current="page"':''?> href="<?=Url::to('about')?>">About</a></li>

                </ul>
        </div>
    </div>
</nav>
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom app-admin-navigation" aria-label="Administration and account navigation">
    <div class="container-fluid">
        <span class="navbar-brand d-lg-none">Administration &amp; account</span>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#administration-navigation" aria-controls="administration-navigation" aria-expanded="false" aria-label="Toggle administration and account"><span class="navbar-toggler-icon"></span></button>
        <div id="administration-navigation" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <?php foreach($helpNavigation as $helpItem):$helpPath='/'.trim((string)$helpItem['url'],'/'); ?>
                <li class="nav-item"><a class="nav-link <?=$helpActive?'active':''?>" <?=$pathActive([$helpPath])?'aria-current="page"':''?> href="<?=Url::to($helpItem['url'])?>">Help</a></li>
                <?php endforeach; ?>

                <?php if($showAdminMenu): ?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?=$allAdministrationActive?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Administration<?php if($totalUpdateCount):?> <span class="badge text-bg-warning"><?=$totalUpdateCount?></span><?php endif;?></a>
                    <ul class="dropdown-menu app-administration-menu">
                        <?php if($showAgencyAdmin): ?><li><h2 class="dropdown-header">My agency</h2></li><li><a class="dropdown-item <?=$agencyAdminActive?'active':''?>" <?=$agencyAdminActive?'aria-current="page"':''?> href="<?=Url::to('agency-admin')?>">Agency administration</a></li><li><a class="dropdown-item <?=$pathActive(['/agency-admin/appearance'])?'active':''?>" href="<?=Url::to('agency-admin/appearance')?>">Agency themes and branding</a></li><?php endif; ?>
                        <?php if($showOrganizations): ?><li><hr class="dropdown-divider"></li><li><h2 class="dropdown-header">Organizations and people</h2></li>
                        <?php if(Auth::can('organizations.manage')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/organizations'])?'active':''?>" href="<?=Url::to('admin/organizations')?>">Organizations and agencies</a></li><li><a class="dropdown-item <?=$pathActive(['/admin/organization-capabilities'])?'active':''?>" href="<?=Url::to('admin/organization-capabilities')?>">Capabilities</a></li><?php endif; ?>
                        <?php if(Auth::can('agency_relationships.manage')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/agency-relationships'])?'active':''?>" href="<?=Url::to('admin/agency-relationships')?>">Sharing relationships</a></li><?php endif; ?>
                        <?php if(Auth::can('users.manage')||Auth::can('users.manage_organization')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/users'])?'active':''?>" href="<?=Url::to('admin/users')?>">Users</a></li><?php endif; ?>
                        <?php if(Auth::can('users.manage')||Auth::can('users.manage_organization')||Auth::can('users.invite_organization')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/users/invite'])?'active':''?>" href="<?=Url::to('admin/users/invite')?>">Invite user</a></li><?php endif; ?>
                        <?php if(Auth::can('roles.manage')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/roles'])?'active':''?>" href="<?=Url::to('admin/roles')?>">Roles</a></li><?php endif; ?><?php endif; ?>
                        <?php if($showAdministration): ?><li><hr class="dropdown-divider"></li>
                        <li><h2 class="dropdown-header">Core administration</h2></li>
                        <?php if(Auth::can('incident_config.manage')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/incident-config'])?'active':''?>" href="<?=Url::to('admin/incident-config')?>">Incident configuration</a></li><?php endif; ?>
                        <?php if(Auth::can('security.2fa.manage')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/security'])?'active':''?>" href="<?=Url::to('admin/security')?>">Login security</a></li><?php endif; ?>
                        <?php if(Auth::can('modules.manage')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/modules'])?'active':''?>" href="<?=Url::to('admin/modules')?>">Modules</a></li><?php endif; ?>
                        <?php if(Auth::can('changelog.manage')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/changelog'])?'active':''?>" href="<?=Url::to('admin/changelog')?>">Changelog</a></li><?php endif; ?>
                        <?php if(Auth::can('audit.view')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/audit'])?'active':''?>" href="<?=Url::to('admin/audit')?>">Audit log</a></li><?php endif; ?>
                        <?php if(Auth::isSystemAdmin()):?><li><a class="dropdown-item <?=$pathActive(['/admin/appearance'])?'active':''?>" href="<?=Url::to('admin/appearance')?>">Themes and branding</a></li><?php endif;?>
                        <?php if(Auth::can('settings.footer')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/footer-settings'])?'active':''?>" href="<?=Url::to('admin/footer-settings')?>">Footer settings</a></li><?php endif; ?>
                        <?php if(Auth::can('settings.public_home')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/public-home'])?'active':''?>" href="<?=Url::to('admin/public-home')?>">Public home page</a></li><?php endif; ?>
                        <?php if(isset(\App\Core\ModuleRegistry::enabled()['eoc-coordination'])&&Auth::can('eoc_status.manage')):?><li><a class="dropdown-item <?=$pathActive(['/admin/eoc-status'])?'active':''?>" href="<?=Url::to('admin/eoc-status')?>">Operational status</a></li><?php endif;?>
                        <?php if($moduleSettingsNavigation):?><li><hr class="dropdown-divider"></li><li><h2 class="dropdown-header">Module settings and data</h2></li><?php endif;?>
                        <?php foreach($moduleSettingsNavigation as $adminItem):$adminPath='/'.trim((string)$adminItem['url'],'/'); ?><li><a class="dropdown-item <?=$pathActive([$adminPath])?'active':''?>" <?=$pathActive([$adminPath])?'aria-current="page"':''?> href="<?=Url::to($adminItem['url'])?>"><?=View::e($adminItem['label'])?></a></li><?php endforeach; ?>
                        <?php endif; ?>
                        <?php if($showSystem): ?><li><hr class="dropdown-divider"></li><li><h2 class="dropdown-header">System</h2></li>
                        <?php if(Auth::can('health.view')): ?><li><a class="dropdown-item <?=$pathActive(['/health'])?'active':''?>" href="<?=Url::to('health')?>">System health</a></li><?php endif; ?>
                        <?php if(Auth::can('scheduler.manage')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/scheduled-jobs'])?'active':''?>" href="<?=Url::to('admin/scheduled-jobs')?>">Scheduled jobs</a></li><?php endif; ?>
                        <?php if(Auth::can('email.manage')): ?><li><a class="dropdown-item <?=$pathActive(['/admin/email'])?'active':''?>" href="<?=Url::to('admin/email')?>">Email delivery</a></li><?php endif; ?>
                        <?php if(Auth::isSystemAdmin()):?><li><a class="dropdown-item <?=$pathActive(['/admin/configuration-backup'])?'active':''?>" href="<?=Url::to('admin/configuration-backup')?>">Configuration backup</a></li><?php endif;?>
                        <?php if(Auth::isSystemAdmin()): ?><li><a class="dropdown-item <?=$pathActive(['/admin/updates'])?'active':''?>" href="<?=Url::to('admin/updates')?>">System updates<?php if($coreUpdateCount):?> <span class="badge text-bg-warning float-end"><?=$coreUpdateCount?></span><?php endif;?></a></li><?php endif; ?>
                        <?php if(Auth::can('modules.manage')&&$moduleUpdateCount): ?><li><a class="dropdown-item <?=$pathActive(['/admin/modules'])?'active':''?>" href="<?=Url::to('admin/modules')?>">Module updates <span class="badge text-bg-warning float-end"><?=$moduleUpdateCount?></span></a></li><?php endif; ?>
                        <?php endif; ?>
                    </ul>
                </li>
                <?php endif; ?>
            </ul>

            <ul class="navbar-nav ms-lg-2">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?=$accountActive?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><span>Account · </span><?=View::e($user['name']??'')?></a>
                    <ul class="dropdown-menu dropdown-menu-lg-end">
                        <li><h2 class="dropdown-header"><?=View::e($user['organization_name']??'No organization')?></h2></li>
                        <li><a class="dropdown-item <?=$accountActive?'active':''?>" href="<?=Url::to('account/security')?>">My security</a></li>
                        <li><a class="dropdown-item <?=$pathActive(['/account/email'])?'active':''?>" href="<?=Url::to('account/email')?>">Email and notifications</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><form method="post" action="<?=Url::to('logout')?>"><?=Csrf::field()?><button class="dropdown-item" type="submit">Sign out</button></form></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

</div>

<main id="main-content" tabindex="-1" class="container py-4 app-main">
    <?php if($m=Session::pullFlash('success')): ?><div class="alert alert-success"><?=View::e($m)?></div><?php endif; ?>
    <?php if($m=Session::pullFlash('error')): ?><div class="alert alert-danger"><?=View::e($m)?></div><?php endif; ?>
    <?php if($totalUpdateCount): ?><div class="alert alert-warning" role="alert"><strong>Database update required.</strong> <?php if($coreUpdateCount):?><?=View::e($coreUpdateCount)?> Core update<?=$coreUpdateCount===1?'':'s'?> pending; <a class="alert-link" href="<?=Url::to('admin/updates')?>">open System updates</a>.<?php endif;?><?php if($coreUpdateCount&&$moduleUpdateCount):?> <?php endif;?><?php if($moduleUpdateCount):?><?=View::e($moduleUpdateCount)?> module update<?=$moduleUpdateCount===1?'':'s'?> pending; <a class="alert-link" href="<?=Url::to('admin/modules')?>">open Modules</a>.<?php endif;?></div><?php elseif($updateStatusError&&Auth::isSystemAdmin()): ?><div class="alert alert-danger" role="alert"><strong>Update status could not be fully verified.</strong> Open <a class="alert-link" href="<?=Url::to('health')?>">System health</a> and review the application logs before continuing operations.</div><?php endif; ?>
    <?=$content?>
</main>

<footer class="border-top bg-white py-3 mt-auto app-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2 small text-secondary">
        <span><?=SafeHtml::footer($footerCopyright)?><?php if(Settings::get('footer.organization')): ?> · <?=View::e(Settings::get('footer.organization'))?><?php endif; ?> · <a href="<?=Url::to('changelog')?>">What’s new</a></span>
        <span><?=SafeHtml::footer((string)Settings::get('footer.credit',''))?><?php if(Settings::get('footer.show_version','1')==='1'): ?> · Revision <?=View::e(Migrations::APP_VERSION)?><?php endif; ?><?php if(Auth::can('settings.footer')): ?> · <a href="<?=Url::to('admin/footer-settings')?>">Edit footer</a><?php endif; ?></span>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="<?=View::e(Url::to('public/assets/appearance.js?v=4'))?>" defer></script>
</body>
</html>
