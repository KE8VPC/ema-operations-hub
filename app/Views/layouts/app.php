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
$showUpdateNotice=Auth::isSystemAdmin((int)(Auth::realUser()['id']??0))&&!\App\Core\AgencyPreview::active()&&!\App\Core\AgencyWorkspace::support();
$appearance=Appearance::current();
$currentPath=Request::path();
$footerCopyright=str_replace('{year}',date('Y'),(string)Settings::get('footer.copyright','© {year}'));
$footerOrganization=\App\Core\SiteIdentity::legacyLabel((string)Settings::get('footer.organization',''));
$footerCredit=\App\Core\SiteIdentity::legacyLabel((string)Settings::get('footer.credit',''));
$allModuleNavigation=ModuleRegistry::navigation();
$isModuleSettings=static function(array $item):bool{
    $path='/'.trim((string)($item['url']??''),'/');
    return str_starts_with($path,'/admin/')||str_starts_with($path,'/agency-admin/');
};
$moduleSettingsNavigation=array_values(array_filter($allModuleNavigation,static fn(array $item):bool=>$isModuleSettings($item)&&(empty($item['permission'])||Auth::can($item['permission']))));
$moduleNavigation=array_values(array_filter($allModuleNavigation,static fn(array $item):bool=>!$isModuleSettings($item)));
$enabledNavigationModules=array_column($allModuleNavigation,'module_id');
foreach([
 ['module_id'=>'operational-map','label'=>'Map settings','url'=>'admin/operational-map','permission'=>'mapping.manage'],
 ['module_id'=>'pager-audio','label'=>'Audio Intake settings','url'=>'admin/pager-audio','permission'=>'pager_audio.manage'],
] as $settingsItem){if(Auth::isSystemAdmin()&&in_array($settingsItem['module_id'],$enabledNavigationModules,true)&&Auth::can($settingsItem['permission']))$moduleSettingsNavigation[]=$settingsItem;}
$helpNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>($item['module_id']??'')==='help-center'&&(empty($item['permission'])||Auth::can($item['permission']))));
$nioshNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>($item['module_id']??'')==='safety-references'&&(empty($item['permission'])||Auth::can($item['permission']))));
$weatherNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>in_array(($item['module_id']??''),['weather','weather-alerts','river-gauges','cocorahs','wind-conditions'],true)&&(empty($item['permission'])||Auth::can($item['permission']))));
$damageNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>($item['module_id']??'')==='damage-assessment'&&(empty($item['permission'])||Auth::can($item['permission']))));
$incidentToolNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>in_array(($item['module_id']??''),['active911-cad','pager-audio','neris-reporting'],true)&&(empty($item['permission'])||Auth::can($item['permission']))));
$resourceNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>in_array(($item['module_id']??''),['safety-references','emergency-response-guidebook','hazmat'],true)&&(empty($item['permission'])||Auth::can($item['permission']))));
$documentNavigation=array_values(array_filter($moduleNavigation,static fn(array $item):bool=>($item['module_id']??'')==='agency-procedures'&&(empty($item['permission'])||Auth::can($item['permission']))));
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
$administrationActive=$pathActive(['/admin/incident-config','/admin/security','/admin/modules','/admin/changelog','/admin/audit','/admin/footer-settings','/admin/site-notice','/admin/appearance','/admin/public-home','/admin/situational-awareness']);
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
    try{foreach(ModuleRegistry::availableCatalog() as $module)$moduleUpdateCount+=array_sum(array_map('count',ModuleMigrator::pendingWithComponents($module)));}catch(\Throwable){$updateStatusError=true;}
}
$totalUpdateCount=$coreUpdateCount+$moduleUpdateCount;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?=View::e(Config::get('app.name'))?></title>
    <link href="<?=View::e(\App\Core\Url::to('public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css'))?>" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="<?=View::e(Url::to('public/assets/app.css?v='.Migrations::APP_VERSION.'-report-logo-1'))?>" rel="stylesheet">
    <link href="<?=View::e(Url::to('public/assets/navigation.css?v='.Migrations::APP_VERSION.'-compact-6'))?>" rel="stylesheet">
<link href="<?=View::e(Url::to('public/assets/appearance.css?v=8'))?>" rel="stylesheet">
<?php require __DIR__.'/app-icons.php'; ?><?php require ROOT_PATH.'/app/Views/partials/field-browser-context.php'; ?></head>
<body class="bg-body-tertiary app-shell" data-hub-theme="<?=View::e($appearance['theme'])?>" data-hub-layout="<?=View::e($appearance['layout'])?>">
<a class="visually-hidden-focusable app-skip-link" href="#main-content">Skip to main content</a>
<div class="app-top-dock">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary app-navigation" aria-label="Primary navigation">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold app-brand" href="<?=Url::to('dashboard')?>"><?php if($appearance['logo_url']):?><img class="app-brand-logo" src="<?=View::e($appearance['logo_url'])?>" alt=""><?php endif;?><span class="app-brand-text"><?=View::e($appearance['brand_name'])?><?php if($appearance['agency_name']!==''):?><span class="app-brand-agency"><?=View::e($appearance['agency_name'])?></span><?php endif;?></span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#primary-navigation" aria-controls="primary-navigation" aria-expanded="false" aria-label="Toggle main pages"><span class="navbar-toggler-icon"></span></button>
        <div id="primary-navigation" class="collapse navbar-collapse">
            <?php if(\App\Core\HubSearch::types()):?><form class="app-nav-search" method="get" action="<?=Url::to('search')?>" role="search"><label class="visually-hidden" for="navigation-search">Search</label><input id="navigation-search" class="form-control" type="search" name="q" placeholder="Search" minlength="2" maxlength="200" required><button class="btn btn-outline-light" type="submit">Go<span class="visually-hidden"> to search results</span></button></form><?php endif;?>
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link <?=$pathActive(['/dashboard'])?'active':''?>" <?=$pathActive(['/dashboard'])?'aria-current="page"':''?> href="<?=Url::to('dashboard')?>">Home</a></li>
                <?php if(Auth::can('incidents.view')||$incidentToolNavigation): ?><li class="nav-item dropdown"><a class="nav-link dropdown-toggle <?=($pathActive(['/incidents'])||$incidentToolsActive)?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Incidents</a><ul class="dropdown-menu"><?php if(Auth::can('incidents.view')):?><li><a class="dropdown-item <?=$pathActive(['/incidents'])?'active':''?>" <?=$pathActive(['/incidents'])?'aria-current="page"':''?> href="<?=Url::to('incidents')?>">All incidents</a></li><?php endif;?><?php foreach($incidentToolNavigation as $tool):$toolPath='/'.trim((string)$tool['url'],'/');?><?php if(Auth::can('incidents.view')):?><li><hr class="dropdown-divider"></li><?php endif;?><li><a class="dropdown-item <?=$pathActive([$toolPath])?'active':''?>" <?=$pathActive([$toolPath])?'aria-current="page"':''?> href="<?=Url::to($tool['url'])?>"><?=View::e($tool['label'])?></a></li><?php endforeach;?></ul></li><?php endif; ?>
                <?php if(isset(\App\Core\ModuleRegistry::available()['eoc-coordination'])&&(Auth::can('eoc.view')||Auth::can('sitreps.view'))): ?><li class="nav-item dropdown"><a class="nav-link dropdown-toggle <?=$eocActive?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">EOC</a><ul class="dropdown-menu"><?php if(Auth::can('eoc.view')):?><li><a class="dropdown-item <?=$pathActive(['/eoc'])?'active':''?>" href="<?=Url::to('eoc')?>">Activations</a></li><?php endif;?><?php if(Auth::can('sitreps.view')):?><li><a class="dropdown-item <?=$pathActive(['/sitreps'])?'active':''?>" href="<?=Url::to('sitreps')?>">Situation reports</a></li><?php endif;?></ul></li><?php endif; ?>
                <?php require ROOT_PATH.'/app/Views/partials/reference-navigation.php'; ?>
                <?php $nioshRendered=false;$weatherRendered=false;$damageRendered=false;foreach($moduleNavigation as $item): ?>
                    <?php if(in_array(($item['module_id']??''),['help-center','active911-cad','pager-audio','neris-reporting','safety-references','emergency-response-guidebook','agency-procedures','hazmat'],true)) continue; ?>
                    <?php if(($item['module_id']??'')==='safety-references'): ?>
                        <?php if(!$nioshRendered&&$nioshNavigation):$nioshRendered=true; ?>
                        <li class="nav-item"><a class="nav-link <?=$nioshActive?'active':''?>" <?=$nioshActive?'aria-current="page"':''?> href="<?=Url::to($nioshNavigation[0]['url'])?>">NIOSH</a></li>
                        <?php endif; ?>
                    <?php elseif(in_array(($item['module_id']??''),['weather','weather-alerts','river-gauges','cocorahs','wind-conditions'],true)): ?>
                        <?php if(!$weatherRendered&&$weatherNavigation):$weatherRendered=true; ?>
                        <?php if(count($weatherNavigation)===1):$weatherItem=$weatherNavigation[0]; ?>
                        <li class="nav-item"><a class="nav-link <?=$weatherActive?'active':''?>" <?=$weatherActive?'aria-current="page"':''?> href="<?=Url::to($weatherItem['url'])?>"><?=View::e($weatherItem['label'])?></a></li>
                        <?php else: ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?=$weatherActive?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Weather</a>
                            <ul class="dropdown-menu">
                                <?php foreach($weatherNavigation as $weatherItem):$weatherPath='/'.trim((string)$weatherItem['url'],'/'); ?>
                                <li><a class="dropdown-item <?=$pathActive([$weatherPath])?'active':''?>" <?=$pathActive([$weatherPath])?'aria-current="page"':''?> href="<?=Url::to($weatherItem['url'])?>"><?=View::e($weatherItem['label'])?></a></li>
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
            <ul class="navbar-nav ms-lg-2">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle app-account-toggle <?=$accountActive?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><span class="app-account-label"><span class="app-account-prefix">Account ·</span> <?=View::e($user['name']??'')?></span></a>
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
<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom app-admin-navigation" aria-label="Administration navigation">
    <div class="container-fluid">
        <span class="navbar-brand d-lg-none">Administration</span>
        <?php if($showUpdateNotice): ?><a class="btn btn-sm btn-warning ms-auto me-2 order-lg-last" href="<?=Url::to('admin/application-updates')?>" data-application-update-notice="<?=View::e(Url::to('admin/application-updates/notice'))?>" hidden>Update available</a><?php endif; ?>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#administration-navigation" aria-controls="administration-navigation" aria-expanded="false" aria-label="Toggle administration"><span class="navbar-toggler-icon"></span></button>
        <div id="administration-navigation" class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto">
                <?php foreach($helpNavigation as $helpItem):$helpPath='/'.trim((string)$helpItem['url'],'/'); ?>
                <li class="nav-item"><a class="nav-link <?=$helpActive?'active':''?>" <?=$pathActive([$helpPath])?'aria-current="page"':''?> href="<?=Url::to($helpItem['url'])?>">Help</a></li>
                <?php endforeach; ?>

                <?php $adminGroups=\App\Core\AdministrationNavigation::groups($moduleSettingsNavigation);foreach($adminGroups as $groupName=>$groupItems):$groupActive=$pathActive(array_map(static fn($item)=>'/'.trim($item['url'],'/'),$groupItems));?>
                <?php if(count($groupItems)===1&&$groupName!=='Module administration'):$item=$groupItems[0];?>
                <li class="nav-item"><a class="nav-link <?=$groupActive?'active':''?>" <?=$groupActive?'aria-current="page"':''?> href="<?=Url::to($item['url'])?>"><?=View::e($item['label'])?></a></li>
                <?php else:?>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?=$groupActive?'active':''?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><?=View::e($groupName)?><?php if($groupName==='System'&&$totalUpdateCount):?> <span class="badge text-bg-warning"><?=$totalUpdateCount?></span><?php endif;?></a>
                    <ul class="dropdown-menu app-administration-menu">
                    <?php foreach($groupItems as $item):$itemActive=$pathActive(['/'.trim($item['url'],'/')]);?><li><a class="dropdown-item py-2 <?=$itemActive?'active':''?>" <?=$itemActive?'aria-current="page"':''?> href="<?=Url::to($item['url'])?>"><?=View::e($item['label'])?></a></li><?php endforeach;?>
                    </ul>
                </li>
                <?php endif;?>
                <?php endforeach;?>
            </ul>


                </li>
            </ul>
        </div>
    </div>
</nav>

</div>

<?php require ROOT_PATH.'/app/Views/partials/workspace-banner.php'; ?>
<?php if(\App\Core\AgencyPreview::active()):?><aside class="alert alert-warning rounded-0 mb-0 d-flex flex-wrap justify-content-between align-items-center gap-2" aria-label="Agency preview status"><div><strong>Agency access mode</strong> · <?=View::e($user['organization_name'])?> · <?=View::e($user['name'])?><span class="d-block small">Using this account's actual permissions. Editing is enabled; audit entries identify the Site Administrator. Applies to all tabs in this browser session.</span></div><form method="post" action="<?=Url::to('admin/agency-preview/stop')?>"><?=Csrf::field()?><button class="btn btn-dark">Return to Site Administrator</button></form></aside><?php endif;?>
<?php require ROOT_PATH.'/app/Views/partials/site-notice.php';?>
<main id="main-content" tabindex="-1" class="container py-4 app-main">
    <?php if($m=Session::pullFlash('success')): ?><div class="alert alert-success"><?=View::e($m)?></div><?php endif; ?>
    <?php if($m=Session::pullFlash('error')): ?><div class="alert alert-danger"><?=View::e($m)?></div><?php endif; ?>
    <?php if($totalUpdateCount): ?><div class="alert alert-warning" role="alert"><strong>Database update required.</strong> <?php if($coreUpdateCount):?><?=View::e($coreUpdateCount)?> Core update<?=$coreUpdateCount===1?'':'s'?> pending; <a class="alert-link" href="<?=Url::to('admin/updates')?>">open System updates</a>.<?php endif;?><?php if($coreUpdateCount&&$moduleUpdateCount):?> <?php endif;?><?php if($moduleUpdateCount):?><?=View::e($moduleUpdateCount)?> module update<?=$moduleUpdateCount===1?'':'s'?> pending; <a class="alert-link" href="<?=Url::to('admin/modules')?>">open Modules</a>.<?php endif;?></div><?php elseif($updateStatusError&&Auth::isSystemAdmin()): ?><div class="alert alert-danger" role="alert"><strong>Update status could not be fully verified.</strong> Open <a class="alert-link" href="<?=Url::to('health')?>">System health</a> and review the application logs before continuing operations.</div><?php endif; ?>
    <?=$content?>
</main>

<footer class="border-top bg-white py-3 mt-auto app-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2 small text-secondary">
        <span><?=SafeHtml::footer($footerCopyright)?><?php if($footerOrganization!==''): ?> · <?=View::e($footerOrganization)?><?php endif; ?> · <a href="<?=Url::to('changelog')?>">What’s new</a></span>
        <span><?=SafeHtml::footer($footerCredit)?><?php if(Settings::get('footer.show_version','1')==='1'): ?> · Revision <?=View::e(Migrations::APP_VERSION)?><?php endif; ?><?php if(Auth::can('settings.footer')): ?> · <a href="<?=Url::to('admin/footer-settings')?>">Edit footer</a><?php endif; ?></span>
    </div>
</footer>
<script src="<?=View::e(\App\Core\Url::to('public/assets/vendor/bootstrap-5.3.8/bootstrap.bundle.min.js'))?>" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="<?=View::e(Url::to('public/assets/appearance.js?v='.\App\Core\Migrations::APP_VERSION))?>" defer></script>
<?php if($showUpdateNotice): ?><script src="<?=View::e(Url::to('public/assets/application-update-notice.js?v='.substr(hash_file('sha256',ROOT_PATH.'/public/assets/application-update-notice.js'),0,16)))?>" defer></script><?php endif; ?>
</body>
</html>
