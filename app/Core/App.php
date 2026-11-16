<?php
declare(strict_types=1);
namespace App\Core;
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\HomeController;
use App\Controllers\InstallerController;
use App\Controllers\AccessController;
use App\Controllers\SystemController;
use App\Controllers\AccountController;
use App\Controllers\PagerConfigController;
use App\Controllers\SettingsController;
use App\Controllers\TwoFactorController;
use App\Controllers\SecurityController;
use App\Controllers\ModuleController;
use App\Controllers\ChangelogController;
use App\Controllers\EmailController;
use App\Controllers\AgencyAdminController;
use App\Controllers\AgencyActive911Controller;

final class App
{
    public static function run(): void
    {
        Session::start(); $path = Request::path();
        if (!Config::installed()) { (new InstallerController())->handle($path); return; }
        $updateMaintenance=\App\Updates\Gate::maintenance()&&str_starts_with($path,'/admin/application-updates');
        if(!$updateMaintenance)ModuleRegistry::boot();
        AgencyPreview::guard($path);AgencyWorkspace::guard($path);
        if (str_starts_with($path, '/install')) { Url::redirect(''); }
        // A successful password check with 2FA enabled creates a pending
        // challenge before user_id is registered. Keep that session in the
        // challenge flow; otherwise navigation could bypass verification.
        if (TwoFactor::pending() && !in_array($path, ['/two-factor/challenge', '/two-factor/cancel', '/logout', '/passkeys/authenticate/options', '/passkeys/authenticate/finish'], true)) {
            Url::redirect('two-factor/challenge');
        }
        if(Auth::check()&&!empty(Auth::realUser()['must_change_password'])&&!in_array($path,['/account/password','/logout'],true))Url::redirect('account/password');
        if(Auth::check())Passkeys::guardSession(Auth::realUser());
        // A required policy must gate every application route until enrollment
        // is complete. Do not let the grace-deadline calculation or navigation
        // away from Account Security create an unenrolled access path.
        if (Auth::check() && TwoFactor::enrollmentRequired(Auth::realUser()) && !in_array($path, ['/account/two-factor/setup', '/account/two-factor/enable', '/account/security', '/account/password', '/logout', '/account/passkeys/options', '/account/passkeys/register'], true)) {
            Url::redirect('account/security');
        }
        if(Auth::check()&&TwoFactor::required(Auth::realUser())&&empty(Auth::realUser()['two_factor_enabled'])&&!in_array($path,['/account/two-factor/setup','/account/two-factor/enable','/account/security','/account/password','/logout','/account/passkeys/options','/account/passkeys/register'],true))Url::redirect('account/security');
        InstallationBoundary::guard($path);
        if(Auth::check()&&Auth::isSystemAdmin()&&SingleAgencyMode::organizationId()===0&&!str_starts_with($path,'/account')&&!str_starts_with($path,'/two-factor')&&!str_starts_with($path,'/admin/installation-agency')&&!in_array($path,['/logout','/health','/admin/updates','/admin/updates/apply'],true)&&(int)Database::connection()->query('SELECT COUNT(*) FROM organizations')->fetchColumn()>0)Url::redirect('admin/installation-agency');
        if($updateMaintenance){
            $updateRoutes=['GET /admin/application-updates'=>'index','GET /admin/application-updates/notice'=>'notice','POST /admin/application-updates/queue/stage'=>'queueStage','POST /admin/application-updates/queue/begin'=>'queueBegin','POST /admin/application-updates/queue/step'=>'queueStep','POST /admin/application-updates/queue/cancel'=>'queueCancel','POST /admin/application-updates/check'=>'check','POST /admin/application-updates/schedule'=>'schedule','POST /admin/application-updates/stage'=>'stage','POST /admin/application-updates/local'=>'stageLocal','POST /admin/application-updates/begin'=>'begin','POST /admin/application-updates/step'=>'step','POST /admin/application-updates/cancel'=>'cancel'];
            $action=$updateRoutes[Request::method().' '.$path]??null;if(!$action)throw new HttpException(404,'Update action not found.');
            (new \App\Controllers\ApplicationUpdateController())->$action();return;
        }
        $routes = [
            'GET /admin/installation-agency' => [\App\Controllers\InstallationAgencyController::class,'index'],
            'POST /admin/installation-agency' => [\App\Controllers\InstallationAgencyController::class,'save'],
            'GET /admin/participating-agencies' => [\App\Controllers\ParticipatingAgencyController::class,'index'],
            'POST /admin/participating-agencies' => [\App\Controllers\ParticipatingAgencyController::class,'save'],
            'GET /search' => [\App\Controllers\SearchController::class,'index'],
            'POST /workspaces/default-agency/save' => [\App\Controllers\WorkspaceController::class,'saveDefault'],
            'POST /workspaces/default-agency/enter' => [\App\Controllers\WorkspaceController::class,'enterDefault'],
            'GET /workspaces' => [\App\Controllers\WorkspaceController::class,'index'],
            'POST /workspaces' => [\App\Controllers\WorkspaceController::class,'select'],
            'GET /agency-admin/access' => [\App\Controllers\WorkspaceController::class,'members'],
            'POST /agency-admin/access' => [\App\Controllers\WorkspaceController::class,'saveRole'],
            'GET /agency-admin/automation' => [\App\Controllers\AgencyAutomationController::class,'index'],
            'POST /agency-admin/automation' => [\App\Controllers\AgencyAutomationController::class,'save'],
            'GET /agency-admin/report-branding' => [\App\Controllers\WorkspaceController::class,'branding'],
            'POST /agency-admin/report-branding' => [\App\Controllers\WorkspaceController::class,'saveBranding'],
            'GET /agency-admin/modules' => [\App\Controllers\AgencyModuleController::class,'index'],
            'POST /agency-admin/modules' => [\App\Controllers\AgencyModuleController::class,'save'],
            'GET /admin/agency-preview' => [\App\Controllers\AgencyPreviewController::class,'index'],
            'POST /admin/agency-preview/start' => [\App\Controllers\AgencyPreviewController::class,'start'],
            'POST /admin/agency-preview/stop' => [\App\Controllers\AgencyPreviewController::class,'stop'],
            'GET /' => [HomeController::class,'publicHome'], 'GET /dashboard' => [HomeController::class,'dashboard'], 'GET /about' => [\App\Controllers\AboutController::class,'index'], 'GET /admin/backups' => [\App\Controllers\BackupController::class,'index'], 'POST /admin/backups' => [\App\Controllers\BackupController::class,'index'], 'POST /admin/backups/create' => [\App\Controllers\BackupController::class,'create'], 'POST /admin/backups/download' => [\App\Controllers\BackupController::class,'download'], 'POST /admin/backups/delete' => [\App\Controllers\BackupController::class,'delete'], 'POST /admin/backups/schedule' => [\App\Controllers\BackupController::class,'schedule'], 'GET /health' => [HomeController::class,'health'],
            'GET /changelog' => [ChangelogController::class,'publicIndex'],
            'GET /login' => [AuthController::class,'login'], 'POST /login' => [AuthController::class,'authenticate'], 'POST /logout' => [AuthController::class,'logout'],
            'GET /forgot-password' => [EmailController::class,'forgot'], 'POST /forgot-password' => [EmailController::class,'requestRecovery'],
            'GET /reset-password' => [EmailController::class,'reset'], 'POST /reset-password' => [EmailController::class,'saveReset'],
            'GET /accept-invitation' => [EmailController::class,'acceptInvite'], 'POST /accept-invitation' => [EmailController::class,'activateInvite'], 'GET /verify-email' => [EmailController::class,'verify'],
            'GET /two-factor/challenge' => [TwoFactorController::class,'challenge'], 'POST /two-factor/challenge' => [TwoFactorController::class,'verify'], 'POST /two-factor/cancel' => [TwoFactorController::class,'cancel'],
            'GET /account/password' => [AccountController::class,'password'], 'POST /account/password' => [AccountController::class,'updatePassword'],
            'POST /passkeys/authenticate/options' => [\App\Controllers\PasskeyController::class,'authenticationOptions'],
            'POST /passkeys/authenticate/finish' => [\App\Controllers\PasskeyController::class,'authenticate'],
            'POST /account/passkeys/options' => [\App\Controllers\PasskeyController::class,'registrationOptions'],
            'POST /account/passkeys/register' => [\App\Controllers\PasskeyController::class,'register'],
            'POST /account/passkeys/revoke' => [\App\Controllers\PasskeyController::class,'revoke'],
            'GET /account/security' => [TwoFactorController::class,'security'], 'GET /account/two-factor/setup' => [TwoFactorController::class,'setup'], 'POST /account/two-factor/enable' => [TwoFactorController::class,'enable'],
            'GET /account/email' => [EmailController::class,'account'], 'POST /account/email/preferences' => [EmailController::class,'savePreferences'], 'POST /account/email/verify' => [EmailController::class,'sendVerification'],
            'GET /admin/appearance' => [\App\Controllers\AppearanceController::class,'site'], 'POST /admin/appearance' => [\App\Controllers\AppearanceController::class,'saveSite'],
            'GET /admin/appearance/preview' => [\App\Controllers\AppearanceController::class,'previewSite'],
            'POST /admin/appearance/custom-css' => [\App\Controllers\AppearanceController::class,'saveCustomCss'],
            'GET /appearance/custom-style' => [\App\Controllers\AppearanceController::class,'customStylesheet'],
            'GET /agency-admin/google' => [\App\Controllers\AgencyGoogleController::class,'index'],
            'POST /agency-admin/google/save' => [\App\Controllers\AgencyGoogleController::class,'save'],
            'POST /agency-admin/google/connect' => [\App\Controllers\AgencyGoogleController::class,'connect'],
            'GET /agency-admin/google/callback' => [\App\Controllers\AgencyGoogleController::class,'callback'],
            'POST /agency-admin/google/disconnect' => [\App\Controllers\AgencyGoogleController::class,'disconnect'],
            'POST /agency-admin/google/folder' => [\App\Controllers\AgencyGoogleController::class,'folder'],
            'POST /agency-admin/google/picker-token' => [\App\Controllers\AgencyGoogleController::class,'pickerToken'],
            'GET /agency-admin/appearance' => [\App\Controllers\AppearanceController::class,'agency'], 'POST /agency-admin/appearance' => [\App\Controllers\AppearanceController::class,'saveAgency'],
            'GET /agency-admin/appearance/preview' => [\App\Controllers\AppearanceController::class,'previewAgency'],
            'GET /appearance/logo' => [\App\Controllers\AppearanceController::class,'logo'],
            'GET /agency-admin' => [AgencyAdminController::class,'index'], 'POST /agency-admin' => [AgencyAdminController::class,'save'],
            'GET /agency-admin/active911' => [AgencyActive911Controller::class,'index'], 'POST /agency-admin/active911' => [AgencyActive911Controller::class,'save'],
            'POST /agency-admin/active911/test' => [AgencyActive911Controller::class,'test'],
            'POST /agency-admin/active911/poll' => [AgencyActive911Controller::class,'poll'],
            'POST /agency-admin/active911/route' => [AgencyActive911Controller::class,'saveRoute'],
            'POST /agency-admin/active911/unit-assignment' => [AgencyActive911Controller::class,'saveUnitAssignment'],
            'POST /agency-admin/active911/unit-assignment/delete' => [AgencyActive911Controller::class,'deleteUnitAssignment'],
            'POST /agency-admin/active911/coordinates' => [AgencyActive911Controller::class,'saveCoordinateSource'],
            'POST /agency-admin/active911/route/order' => [AgencyActive911Controller::class,'reorderRoutes'],
            'POST /agency-admin/active911/route/delete' => [AgencyActive911Controller::class,'deleteRoute'],
            'POST /agency-admin/active911/member/edit' => [AgencyActive911Controller::class,'editMember'],
            'POST /agency-admin/active911/member' => [AgencyActive911Controller::class,'saveMember'], 'POST /agency-admin/active911/member/delete' => [AgencyActive911Controller::class,'deleteMember'],
            'POST /agency-admin/active911/delete' => [AgencyActive911Controller::class,'deleteConnection'],
            'GET /account/two-factor/recovery-codes' => [TwoFactorController::class,'recoveryCodes'], 'POST /account/two-factor/recovery-codes' => [TwoFactorController::class,'acknowledgeCodes'], 'POST /account/two-factor/regenerate' => [TwoFactorController::class,'regenerate'],
            'GET /admin/settings' => [\App\Controllers\SettingsController::class,'index'],
            'GET /admin/users' => [AdminController::class,'users'], 'GET /admin/users/create' => [AdminController::class,'create'], 'POST /admin/users/create' => [AdminController::class,'store'],
            'GET /admin/users/invite' => [EmailController::class,'invite'], 'POST /admin/users/invite' => [EmailController::class,'sendInvite'],
            'GET /admin/users/edit' => [AdminController::class,'edit'], 'POST /admin/users/edit' => [AdminController::class,'update'],
            'POST /admin/users/revoke-sessions' => [AdminController::class,'revokeSessions'],
            'GET /admin/users/lifecycle' => [\App\Controllers\UserLifecycleController::class,'index'],
            'GET /admin/users/lifecycle/history' => [\App\Controllers\UserLifecycleController::class,'history'],
            'POST /admin/users/lifecycle' => [\App\Controllers\UserLifecycleController::class,'change'],
            'GET /admin/audit' => [AdminController::class,'audit'],
            'GET /admin/changelog' => [ChangelogController::class,'adminIndex'], 'GET /admin/changelog/create' => [ChangelogController::class,'create'], 'POST /admin/changelog/create' => [ChangelogController::class,'store'],
            'GET /admin/changelog/edit' => [ChangelogController::class,'edit'], 'POST /admin/changelog/edit' => [ChangelogController::class,'update'],
            'GET /admin/organizations' => [AccessController::class,'organizations'], 'GET /admin/organizations/form' => [AccessController::class,'organizationForm'], 'POST /admin/organizations/save' => [AccessController::class,'saveOrganization'],
            'GET /admin/organizations/transfer' => [AccessController::class,'transferOrganization'], 'POST /admin/organizations/transfer' => [AccessController::class,'transferOrganization'], 'GET /admin/organizations/delete' => [AccessController::class,'deleteOrganization'], 'POST /admin/organizations/delete' => [AccessController::class,'deleteOrganization'],
            'GET /organization-logo' => [AccessController::class,'organizationLogo'], 'POST /admin/organizations/branding' => [AccessController::class,'saveBranding'], 'POST /admin/organizations/logo/remove' => [AccessController::class,'removeLogo'],
            'GET /admin/organizations/facility' => [AccessController::class,'facilityForm'], 'POST /admin/organizations/facility' => [AccessController::class,'saveFacility'], 'POST /admin/organizations/facility/delete' => [AccessController::class,'deleteFacility'],
            'GET /admin/organization-capabilities/delete' => [AccessController::class,'deleteCapability'], 'GET /admin/organization-capabilities' => [AccessController::class,'capabilities'], 'POST /admin/organization-capabilities' => [AccessController::class,'saveCapability'],
            'GET /admin/agency-relationships' => [AccessController::class,'relationships'], 'POST /admin/agency-relationships' => [AccessController::class,'saveRelationship'],
            'GET /admin/agency-relationships/delete' => [AccessController::class,'deleteRelationship'], 'POST /admin/agency-relationships/delete' => [AccessController::class,'deleteRelationship'],
            'GET /admin/roles' => [AccessController::class,'roles'], 'GET /admin/roles/form' => [AccessController::class,'roleForm'], 'POST /admin/roles/save' => [AccessController::class,'saveRole'],
            'GET /admin/application-updates' => [\App\Controllers\ApplicationUpdateController::class,'index'],
            'GET /admin/application-updates/notice' => [\App\Controllers\ApplicationUpdateController::class,'notice'],
            'POST /admin/application-updates/queue/stage' => [\App\Controllers\ApplicationUpdateController::class,'queueStage'],
            'POST /admin/application-updates/queue/begin' => [\App\Controllers\ApplicationUpdateController::class,'queueBegin'],
            'POST /admin/application-updates/queue/step' => [\App\Controllers\ApplicationUpdateController::class,'queueStep'],
            'POST /admin/application-updates/queue/cancel' => [\App\Controllers\ApplicationUpdateController::class,'queueCancel'],
            'POST /admin/application-updates/setup' => [\App\Controllers\ApplicationUpdateController::class,'setup'],
            'POST /admin/application-updates/source' => [\App\Controllers\ApplicationUpdateController::class,'source'],
            'POST /admin/application-updates/check' => [\App\Controllers\ApplicationUpdateController::class,'check'],
            'POST /admin/application-updates/schedule' => [\App\Controllers\ApplicationUpdateController::class,'schedule'],
            'POST /admin/application-updates/local' => [\App\Controllers\ApplicationUpdateController::class,'stageLocal'],
            'POST /admin/application-updates/stage' => [\App\Controllers\ApplicationUpdateController::class,'stage'],
            'POST /admin/application-updates/begin' => [\App\Controllers\ApplicationUpdateController::class,'begin'],
            'POST /admin/application-updates/step' => [\App\Controllers\ApplicationUpdateController::class,'step'],
            'POST /admin/application-updates/cancel' => [\App\Controllers\ApplicationUpdateController::class,'cancel'],
            'GET /admin/updates' => [SystemController::class,'updates'], 'POST /admin/updates' => [SystemController::class,'apply'],
            'GET /admin/email/templates' => [EmailController::class,'templates'], 'POST /admin/email/templates' => [EmailController::class,'templates'], 'GET /admin/email' => [EmailController::class,'settings'], 'POST /admin/email' => [EmailController::class,'saveSettings'], 'POST /admin/email/test' => [EmailController::class,'test'], 'POST /admin/email/run' => [EmailController::class,'runQueue'],
            'GET /admin/scheduled-jobs' => [SystemController::class,'scheduler'], 'POST /admin/scheduled-jobs' => [SystemController::class,'saveScheduler'], 'POST /admin/scheduled-jobs/job' => [SystemController::class,'saveJob'], 'POST /admin/scheduled-jobs/run' => [SystemController::class,'runJob'],









            'GET /admin/pager-rules' => [PagerConfigController::class,'index'], 'POST /admin/pager-rules/save' => [PagerConfigController::class,'saveRule'], 'POST /admin/pager-schedules/save' => [PagerConfigController::class,'saveSchedule'],
            'GET /admin/pager-rules/delete' => [PagerConfigController::class,'deleteRule'], 'POST /admin/pager-rules/delete' => [PagerConfigController::class,'deleteRule'],
            'GET /admin/site-notice' => [\App\Controllers\SiteNoticeController::class,'index'], 'POST /admin/site-notice' => [\App\Controllers\SiteNoticeController::class,'save'],
            'GET /admin/footer-settings' => [SettingsController::class,'footer'], 'POST /admin/footer-settings' => [SettingsController::class,'saveFooter'],
            'GET /admin/public-home' => [SettingsController::class,'publicHome'], 'POST /admin/public-home' => [SettingsController::class,'savePublicHome'],
            'GET /admin/security' => [SecurityController::class,'index'], 'POST /admin/security' => [SecurityController::class,'savePolicy'], 'POST /admin/security/reset' => [SecurityController::class,'resetUser'], 'POST /admin/security/clear-required' => [SecurityController::class,'clearUserRequirement'],
            'GET /admin/configuration-backup' => [\App\Controllers\ConfigurationBackupController::class,'index'], 'POST /admin/configuration-backup/download' => [\App\Controllers\ConfigurationBackupController::class,'download'], 'POST /admin/configuration-backup/preview' => [\App\Controllers\ConfigurationBackupController::class,'preview'], 'POST /admin/configuration-backup/restore' => [\App\Controllers\ConfigurationBackupController::class,'restore'], 'POST /admin/configuration-backup/cancel' => [\App\Controllers\ConfigurationBackupController::class,'cancel'],
            'GET /admin/modules' => [ModuleController::class,'index'], 'POST /admin/modules/activate' => [ModuleController::class,'activate'], 'POST /admin/modules/deactivate' => [ModuleController::class,'deactivate'], 'POST /admin/modules/migrate' => [ModuleController::class,'migrate'],





        ];
        $routes += ModuleRegistry::routes($routes);
        $key = Request::method() . ' ' . $path;
        if (!isset($routes[$key])) throw new HttpException(404, 'The requested page was not found.');
        $printPermissions = [
            'GET /incidents/report' => 'incidents.print',
        ];
        if (isset($printPermissions[$key])) Auth::requirePermission($printPermissions[$key]);
        if(isset($routes[$key][3]))AgencyModules::requireForUser((string)$routes[$key][3]);[$class,$method,$permission] = array_pad($routes[$key],3,null);if($permission)Auth::requirePermission((string)$permission);(new $class())->$method();
    }
}
