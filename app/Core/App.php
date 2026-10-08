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
use App\Controllers\IncidentController;
use App\Controllers\EocController;
use App\Controllers\IncidentConfigController;
use App\Controllers\PagerConfigController;
use App\Controllers\SettingsController;
use App\Controllers\NarrativeController;
use App\Controllers\RecordLifecycleController;
use App\Controllers\ReportController;
use App\Controllers\TwoFactorController;
use App\Controllers\SecurityController;
use App\Controllers\ModuleController;
use App\Controllers\ChangelogController;
use App\Controllers\NerisReportController;
use App\Controllers\NerisUnitController;
use App\Controllers\NerisLocationController;
use App\Controllers\NerisFireController;
use App\Controllers\NerisProtectionController;
use App\Controllers\NerisMedicalController;
use App\Controllers\NerisHazsitController;
use App\Controllers\NerisReviewController;
use App\Controllers\NerisBaseController;
use App\Controllers\NerisCasualtyController;
use App\Controllers\NerisExposureController;
use App\Controllers\NerisHazardsController;
use App\Controllers\NerisLocationUseController;
use App\Controllers\NerisUnitMedicalController;
use App\Controllers\NerisMappingController;
use App\Controllers\NerisAdditionalController;
use App\Controllers\NerisPreparationController;
use App\Controllers\SitrepController;
use App\Controllers\EocStatusController;
use App\Controllers\EmailController;
use App\Controllers\AgencyAdminController;
use App\Controllers\AgencyActive911Controller;

final class App
{
    public static function run(): void
    {
        Session::start(); $path = Request::path();
        if (!Config::installed()) { (new InstallerController())->handle($path); return; }
        ModuleRegistry::boot();
        if (str_starts_with($path, '/install')) { Url::redirect(''); }
        // A successful password check with 2FA enabled creates a pending
        // challenge before user_id is registered. Keep that session in the
        // challenge flow; otherwise navigation could bypass verification.
        if (TwoFactor::pending() && !in_array($path, ['/two-factor/challenge', '/two-factor/cancel', '/logout'], true)) {
            Url::redirect('two-factor/challenge');
        }
        // A required policy must gate every application route until enrollment
        // is complete. Do not let the grace-deadline calculation or navigation
        // away from Account Security create an unenrolled access path.
        if (Auth::check() && TwoFactor::policyRequired(Auth::user()) && empty(Auth::user()['two_factor_enabled']) && !in_array($path, ['/account/two-factor/setup', '/account/two-factor/enable', '/account/security', '/logout'], true)) {
            Url::redirect('account/two-factor/setup');
        }
        if(Auth::check()&&!empty(Auth::user()['must_change_password'])&&!in_array($path,['/account/password','/logout'],true))Url::redirect('account/password');
        if(Auth::check()&&TwoFactor::required(Auth::user())&&empty(Auth::user()['two_factor_enabled'])&&!in_array($path,['/account/two-factor/setup','/account/two-factor/enable','/logout'],true))Url::redirect('account/two-factor/setup');
        $routes = [
            'GET /' => [HomeController::class,'publicHome'], 'GET /dashboard' => [HomeController::class,'dashboard'], 'GET /about' => [\App\Controllers\AboutController::class,'index'], 'GET /health' => [HomeController::class,'health'],
            'GET /changelog' => [ChangelogController::class,'publicIndex'],
            'GET /login' => [AuthController::class,'login'], 'POST /login' => [AuthController::class,'authenticate'], 'POST /logout' => [AuthController::class,'logout'],
            'GET /forgot-password' => [EmailController::class,'forgot'], 'POST /forgot-password' => [EmailController::class,'requestRecovery'],
            'GET /reset-password' => [EmailController::class,'reset'], 'POST /reset-password' => [EmailController::class,'saveReset'],
            'GET /accept-invitation' => [EmailController::class,'acceptInvite'], 'POST /accept-invitation' => [EmailController::class,'activateInvite'], 'GET /verify-email' => [EmailController::class,'verify'],
            'GET /two-factor/challenge' => [TwoFactorController::class,'challenge'], 'POST /two-factor/challenge' => [TwoFactorController::class,'verify'], 'POST /two-factor/cancel' => [TwoFactorController::class,'cancel'],
            'GET /account/password' => [AccountController::class,'password'], 'POST /account/password' => [AccountController::class,'updatePassword'],
            'GET /account/security' => [TwoFactorController::class,'security'], 'GET /account/two-factor/setup' => [TwoFactorController::class,'setup'], 'POST /account/two-factor/enable' => [TwoFactorController::class,'enable'],
            'GET /account/email' => [EmailController::class,'account'], 'POST /account/email/preferences' => [EmailController::class,'savePreferences'], 'POST /account/email/verify' => [EmailController::class,'sendVerification'],
            'GET /admin/appearance' => [\App\Controllers\AppearanceController::class,'site'], 'POST /admin/appearance' => [\App\Controllers\AppearanceController::class,'saveSite'],
            'GET /admin/appearance/preview' => [\App\Controllers\AppearanceController::class,'previewSite'],
            'GET /agency-admin/appearance' => [\App\Controllers\AppearanceController::class,'agency'], 'POST /agency-admin/appearance' => [\App\Controllers\AppearanceController::class,'saveAgency'],
            'GET /agency-admin/appearance/preview' => [\App\Controllers\AppearanceController::class,'previewAgency'],
            'GET /appearance/logo' => [\App\Controllers\AppearanceController::class,'logo'],
            'GET /agency-admin' => [AgencyAdminController::class,'index'], 'POST /agency-admin' => [AgencyAdminController::class,'save'],
            'GET /agency-admin/active911' => [AgencyActive911Controller::class,'index'], 'POST /agency-admin/active911' => [AgencyActive911Controller::class,'save'],
            'POST /agency-admin/active911/test' => [AgencyActive911Controller::class,'test'],
            'POST /agency-admin/active911/poll' => [AgencyActive911Controller::class,'poll'],
            'POST /agency-admin/active911/route' => [AgencyActive911Controller::class,'saveRoute'],
            'POST /agency-admin/active911/route/delete' => [AgencyActive911Controller::class,'deleteRoute'],
            'POST /agency-admin/active911/member' => [AgencyActive911Controller::class,'saveMember'], 'POST /agency-admin/active911/member/delete' => [AgencyActive911Controller::class,'deleteMember'],
            'POST /agency-admin/active911/delete' => [AgencyActive911Controller::class,'deleteConnection'],
            'GET /account/two-factor/recovery-codes' => [TwoFactorController::class,'recoveryCodes'], 'POST /account/two-factor/recovery-codes' => [TwoFactorController::class,'acknowledgeCodes'], 'POST /account/two-factor/regenerate' => [TwoFactorController::class,'regenerate'],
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
            'GET /organization-logo' => [AccessController::class,'organizationLogo'], 'POST /admin/organizations/branding' => [AccessController::class,'saveBranding'], 'POST /admin/organizations/logo/remove' => [AccessController::class,'removeLogo'],
            'GET /admin/organizations/facility' => [AccessController::class,'facilityForm'], 'POST /admin/organizations/facility' => [AccessController::class,'saveFacility'], 'POST /admin/organizations/facility/delete' => [AccessController::class,'deleteFacility'],
            'GET /admin/organization-capabilities' => [AccessController::class,'capabilities'], 'POST /admin/organization-capabilities' => [AccessController::class,'saveCapability'],
            'GET /admin/agency-relationships' => [AccessController::class,'relationships'], 'POST /admin/agency-relationships' => [AccessController::class,'saveRelationship'],
            'GET /admin/roles' => [AccessController::class,'roles'], 'GET /admin/roles/form' => [AccessController::class,'roleForm'], 'POST /admin/roles/save' => [AccessController::class,'saveRole'],
            'GET /admin/updates' => [SystemController::class,'updates'], 'POST /admin/updates' => [SystemController::class,'apply'],
            'GET /admin/email' => [EmailController::class,'settings'], 'POST /admin/email' => [EmailController::class,'saveSettings'], 'POST /admin/email/test' => [EmailController::class,'test'], 'POST /admin/email/run' => [EmailController::class,'runQueue'],
            'GET /admin/scheduled-jobs' => [SystemController::class,'scheduler'], 'POST /admin/scheduled-jobs' => [SystemController::class,'saveScheduler'], 'POST /admin/scheduled-jobs/job' => [SystemController::class,'saveJob'], 'POST /admin/scheduled-jobs/run' => [SystemController::class,'runJob'],
            'GET /incidents' => [IncidentController::class,'index'], 'GET /incidents/create' => [IncidentController::class,'create'], 'POST /incidents/create' => [IncidentController::class,'store'],
            'GET /incidents/edit' => [IncidentController::class,'edit'], 'POST /incidents/edit' => [IncidentController::class,'update'], 'GET /incidents/view' => [IncidentController::class,'show'],
            'POST /incidents/activity' => [IncidentController::class,'addActivity'], 'POST /incidents/participant' => [IncidentController::class,'addParticipant'], 'POST /incidents/assignment' => [IncidentController::class,'addAssignment'],
            'POST /incidents/share/revoke' => [IncidentController::class,'revokeShare'],
            'POST /incidents/relationship' => [IncidentController::class,'addRelationship'],
            'POST /incidents/activity/correct' => [IncidentController::class,'correctActivity'], 'POST /incidents/assignment/complete' => [IncidentController::class,'completeAssignment'],
            'POST /incidents/classify' => [IncidentController::class,'classify'],
            'GET /incidents/neris/prepare' => [NerisPreparationController::class,'form'], 'POST /incidents/neris/prepare' => [NerisPreparationController::class,'prepare'], 'GET /incidents/neris/package' => [NerisPreparationController::class,'download'],
            'GET /incidents/neris/additional' => [NerisAdditionalController::class,'form'], 'POST /incidents/neris/additional' => [NerisAdditionalController::class,'save'],
            'GET /incidents/neris/mapping' => [NerisMappingController::class,'preview'],
            'GET /incidents/neris/unit-medical' => [NerisUnitMedicalController::class,'form'], 'POST /incidents/neris/unit-medical' => [NerisUnitMedicalController::class,'save'],
            'GET /incidents/neris/location-use' => [NerisLocationUseController::class,'form'], 'POST /incidents/neris/location-use' => [NerisLocationUseController::class,'save'],
            'GET /incidents/neris/hazards' => [NerisHazardsController::class,'form'], 'POST /incidents/neris/hazards' => [NerisHazardsController::class,'save'],
            'GET /incidents/neris/exposure' => [NerisExposureController::class,'form'], 'POST /incidents/neris/exposure' => [NerisExposureController::class,'save'],
            'GET /incidents/neris/casualty' => [NerisCasualtyController::class,'form'], 'POST /incidents/neris/casualty' => [NerisCasualtyController::class,'save'],
            'GET /incidents/neris/base' => [NerisBaseController::class,'form'], 'POST /incidents/neris/base' => [NerisBaseController::class,'save'],
            'POST /incidents/neris/review' => [NerisReviewController::class,'save'],
            'GET /incidents/neris/hazsit' => [NerisHazsitController::class,'form'], 'POST /incidents/neris/hazsit' => [NerisHazsitController::class,'save'],
            'GET /incidents/neris/medical' => [NerisMedicalController::class,'form'], 'POST /incidents/neris/medical' => [NerisMedicalController::class,'save'],
            'GET /incidents/neris/protection' => [NerisProtectionController::class,'form'], 'POST /incidents/neris/protection' => [NerisProtectionController::class,'save'],
            'GET /incidents/neris/fire' => [NerisFireController::class,'form'], 'POST /incidents/neris/fire' => [NerisFireController::class,'save'],
            'GET /incidents/neris/location' => [NerisLocationController::class,'form'], 'POST /incidents/neris/location' => [NerisLocationController::class,'save'],
            'GET /incidents/neris/unit' => [NerisUnitController::class,'form'], 'POST /incidents/neris/unit' => [NerisUnitController::class,'save'], 'POST /incidents/neris/move-units' => [NerisUnitController::class,'importPrevious'], 'GET /incidents/neris/unit-actions' => [NerisUnitController::class,'reviewActions'], 'POST /incidents/neris/unit-actions' => [NerisUnitController::class,'applyActions'], 'GET /incidents/neris' => [NerisReportController::class,'form'], 'POST /incidents/neris' => [NerisReportController::class,'save'], 'POST /incidents/neris/validate' => [NerisReportController::class,'validateAndSnapshot'],
            'POST /incidents/upload' => [IncidentController::class,'upload'], 'GET /incidents/download' => [IncidentController::class,'download'],
            'GET /eoc' => [EocController::class,'index'], 'GET /eoc/create' => [EocController::class,'create'], 'POST /eoc/create' => [EocController::class,'store'], 'GET /eoc/edit' => [EocController::class,'edit'], 'POST /eoc/edit' => [EocController::class,'update'], 'GET /eoc/view' => [EocController::class,'show'],
            'POST /eoc/link-incident' => [EocController::class,'linkIncident'], 'POST /eoc/period' => [EocController::class,'addPeriod'], 'POST /eoc/eei' => [EocController::class,'saveEei'], 'POST /eoc/objective' => [EocController::class,'saveObjective'], 'POST /eoc/resource' => [EocController::class,'saveResourceRequest'],
            'POST /eoc/log-entry' => [EocController::class,'saveLogEntry'], 'GET /eoc/log-report' => [EocController::class,'logReport'], 'GET /eoc/log-export' => [EocController::class,'logExport'],
            'POST /eoc/staffing' => [EocController::class,'saveStaffingAssignment'], 'GET /eoc/staffing-report' => [EocController::class,'staffingReport'],
            'POST /eoc/handoff' => [EocController::class,'saveHandoff'],
            'POST /eoc/handoff/acknowledge' => [EocController::class,'acknowledgeHandoff'],
            'POST /eoc/handoff/supersede' => [EocController::class,'supersedeHandoff'],
            'GET /eoc/handoff-report' => [EocController::class,'handoffReport'],
            'GET /admin/eoc-status' => [EocStatusController::class,'index'], 'POST /admin/eoc-status' => [EocStatusController::class,'save'], 'POST /admin/eoc-status/level' => [EocStatusController::class,'saveLevel'],
            'GET /sitreps' => [SitrepController::class,'index'], 'GET /sitreps/create' => [SitrepController::class,'create'], 'POST /sitreps/create' => [SitrepController::class,'store'],
            'GET /sitreps/edit' => [SitrepController::class,'edit'], 'POST /sitreps/edit' => [SitrepController::class,'update'], 'GET /sitreps/view' => [SitrepController::class,'show'],
            'POST /sitreps/workflow' => [SitrepController::class,'workflow'], 'GET /sitreps/report' => [SitrepController::class,'print'],
            'GET /admin/incident-config' => [IncidentConfigController::class,'index'], 'POST /admin/incident-config' => [IncidentConfigController::class,'save'],
            'GET /admin/pager-rules' => [PagerConfigController::class,'index'], 'POST /admin/pager-rules/save' => [PagerConfigController::class,'saveRule'], 'POST /admin/pager-schedules/save' => [PagerConfigController::class,'saveSchedule'],
            'GET /admin/footer-settings' => [SettingsController::class,'footer'], 'POST /admin/footer-settings' => [SettingsController::class,'saveFooter'],
            'GET /admin/public-home' => [SettingsController::class,'publicHome'], 'POST /admin/public-home' => [SettingsController::class,'savePublicHome'],
            'GET /admin/security' => [SecurityController::class,'index'], 'POST /admin/security' => [SecurityController::class,'savePolicy'], 'POST /admin/security/reset' => [SecurityController::class,'resetUser'], 'POST /admin/security/clear-required' => [SecurityController::class,'clearUserRequirement'],
            'GET /admin/modules' => [ModuleController::class,'index'], 'POST /admin/modules/activate' => [ModuleController::class,'activate'], 'POST /admin/modules/deactivate' => [ModuleController::class,'deactivate'], 'POST /admin/modules/migrate' => [ModuleController::class,'migrate'],
            'GET /incidents/narrative' => [NarrativeController::class,'form'], 'POST /incidents/narrative/save' => [NarrativeController::class,'save'],
            'POST /incidents/void' => [RecordLifecycleController::class,'voidIncident'], 'POST /incidents/restore' => [RecordLifecycleController::class,'restoreIncident'],
            'POST /eoc/void' => [RecordLifecycleController::class,'voidEoc'], 'POST /eoc/restore' => [RecordLifecycleController::class,'restoreEoc'],
            'GET /incidents/report' => [ReportController::class,'incident'],
            'GET /eoc/report' => [ReportController::class,'eoc'],
        ];
        $routes += ModuleRegistry::routes($routes);
        $key = Request::method() . ' ' . $path;
        if (!isset($routes[$key])) throw new HttpException(404, 'The requested page was not found.');
        $printPermissions = [
            'GET /incidents/report' => 'incidents.print',
            'GET /eoc/report' => 'eoc.print',
            'GET /eoc/log-report' => 'eoc.print',
            'GET /eoc/staffing-report' => 'eoc.print',
            'GET /eoc/handoff-report' => 'eoc.print',
            'GET /sitreps/report' => 'sitreps.print',
        ];
        if (isset($printPermissions[$key])) Auth::requirePermission($printPermissions[$key]);
        [$class,$method,$permission] = array_pad($routes[$key],3,null);if($permission)Auth::requirePermission((string)$permission);(new $class())->$method();
    }
}
