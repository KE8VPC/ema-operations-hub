<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\AgencyScope;
use App\Core\Auth;
use App\Core\Config;
use App\Core\Database;
use App\Core\Migrations;
use App\Core\ModuleMigrator;
use App\Core\ModuleRegistry;
use App\Core\ThemeRegistry;
use App\Core\Url;
use App\Core\View;
use App\Core\Settings;
use App\Core\EocStatus;

final class HomeController
{
    public function publicHome(): void
    {
        $values = [
            'enabled' => Settings::get('public_home.enabled', '1'),
            'organization_id' => Settings::get('public_home.organization_id', ''),
            'show_logo' => Settings::get('public_home.show_logo', '0'),
            'eyebrow' => Settings::get('public_home.eyebrow', 'Emergency Management'),
            'title' => Settings::get('public_home.title', (string) Config::get('app.name', 'EMA Operations Hub')),
            'introduction' => Settings::get('public_home.introduction', 'Preparedness information, emergency contacts, and current public operational status.'),
            'notice_title' => Settings::get('public_home.notice_title', ''),
            'notice_text' => Settings::get('public_home.notice_text', ''),
            'contact_phone' => Settings::get('public_home.contact_phone', ''),
            'contact_email' => Settings::get('public_home.contact_email', ''),
            'contact_website' => Settings::get('public_home.contact_website', ''),
            'preparedness_url' => Settings::get('public_home.preparedness_url', ''),
            'show_eoc' => Settings::get('public_home.show_eoc', '0'),
            'eoc_level' => Settings::get('public_home.eoc_level', 'Normal Operations'),
            'eoc_summary' => Settings::get('public_home.eoc_summary', ''),
            'eoc_color' => Settings::get('public_home.eoc_color', '#198754'),
            'eoc_verified_at' => Settings::get('public_home.eoc_verified_at', ''),
            'show_weather' => Settings::get('public_home.show_weather', '0'),
            'weather_location' => Settings::get('public_home.weather_location', ''),
            'weather_summary' => Settings::get('public_home.weather_summary', ''),
            'weather_updated_at' => Settings::get('public_home.weather_updated_at', ''),
        ];
        if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $values['eoc_color'])) $values['eoc_color'] = '#198754';
        if ($values['contact_email'] !== '' && !filter_var($values['contact_email'], FILTER_VALIDATE_EMAIL)) $values['contact_email'] = '';
        foreach (['contact_website','preparedness_url'] as $key) {
            $scheme = strtolower((string) parse_url($values[$key], PHP_URL_SCHEME));
            if ($values[$key] !== '' && (!filter_var($values[$key], FILTER_VALIDATE_URL) || !in_array($scheme, ['http','https'], true))) $values[$key] = '';
        }
        $branding=null;if($values['show_logo']==='1'&&(int)$values['organization_id']){$stmt=Database::connection()->prepare('SELECT id,name,logo_file FROM organizations WHERE id=? AND is_active=1');$stmt->execute([(int)$values['organization_id']]);$branding=$stmt->fetch()?:null;if(!$branding||!$branding['logo_file']||!is_file(ROOT_PATH.'/storage/uploads/organization-logos/'.basename((string)$branding['logo_file'])))$branding=null;}
        $formalStatusConfigured=false;$formalPublicStatus=null;if(!isset(ModuleRegistry::enabled()['eoc-coordination']))$values['show_eoc']='0';try{if(isset(ModuleRegistry::enabled()['eoc-coordination'])&&(int)$values['organization_id']){$formalStatusConfigured=EocStatus::internalForOrganization((int)$values['organization_id'])!==null;$formalPublicStatus=EocStatus::publicForOrganization((int)$values['organization_id']);}}catch(\Throwable $error){\App\Core\ErrorHandler::log($error,'public-eoc-status');}
        $weatherFeed=['enabled'=>false,'available'=>false,'stale'=>false,'message'=>'','alerts'=>[]];
        try{$weatherModule=ModuleRegistry::get('weather-alerts');if($weatherModule&&$weatherModule['enabled']&&class_exists(\Modules\WeatherAlerts\PublicAlertFeed::class))$weatherFeed=\Modules\WeatherAlerts\PublicAlertFeed::current();}catch(\Throwable $error){\App\Core\ErrorHandler::log($error,'public-weather-alerts');}
        View::render('public-home', compact('values','branding','weatherFeed','formalStatusConfigured','formalPublicStatus'), 'public');
    }

    public function dashboard(): void
    {
        Auth::requireLogin();
        $pdo = Database::connection();
        $updateRequired = count(Migrations::pending()) > 0;
        $recent = [];
        $activeEoc = null;
        $formalStatus = null;
        $weatherFeed = ['present'=>false,'state'=>'unavailable','message'=>'Weather and Alerts is not active.','count'=>0,'highest_severity'=>'Unknown','alerts'=>[],'can_open'=>false];
        $metricLinks=[];$attention=[];
        if ($updateRequired) {
            $metrics = [
                'Users' => (int) $pdo->query('SELECT COUNT(*) FROM users WHERE is_active=1')->fetchColumn(),
                'Organizations' => (int) $pdo->query('SELECT COUNT(*) FROM organizations WHERE is_active=1')->fetchColumn(),
                'Pending update' => 'Required',
                'Core status' => 'Ready',
            ];
            if(Auth::can('users.manage')||Auth::can('users.manage_organization'))$metricLinks['Users']='admin/users';
            if(Auth::can('organizations.manage'))$metricLinks['Organizations']='admin/organizations';
            if(Auth::isSystemAdmin())$metricLinks['Pending update']='admin/updates';
            if(Auth::can('health.view'))$metricLinks['Core status']='health';
        } else {
            [$incidentScope, $incidentArgs] = AgencyScope::incidentSql('i');
            [$restrictionScope, $restrictionArgs] = AgencyScope::restrictionSql('i');
            $operational = "i.voided_at IS NULL AND i.record_classification='Operational'";
            $visible = "$operational AND $incidentScope AND $restrictionScope";
            $criticalLevel = (int) $pdo->query('SELECT COALESCE(MAX(level),0) FROM incident_priorities WHERE is_active=1')->fetchColumn();
            $active = $pdo->prepare("SELECT COALESCE(SUM(s.is_closed=0),0) active_count,COALESCE(SUM(s.is_closed=0 AND p.level=?),0) critical_count FROM incidents i JOIN incident_statuses s ON s.id=i.status_id JOIN incident_priorities p ON p.id=i.priority_id WHERE $visible");
            $active->execute([$criticalLevel,...$incidentArgs,...$restrictionArgs]);
            $incidentCounts=$active->fetch()?:['active_count'=>0,'critical_count'=>0];
            $metrics = [
                'Active incidents' => (int)$incidentCounts['active_count'],
                'Critical incidents' => $criticalLevel>0?(int)$incidentCounts['critical_count']:0,
            ];
            $eocModuleEnabled=isset(ModuleRegistry::enabled()['eoc-coordination']);
            if($eocModuleEnabled){
            [$eocScope, $eocArgs] = AgencyScope::eocSql('e');
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM eoc_activations e WHERE e.status<>'Deactivated' AND e.voided_at IS NULL AND e.record_classification='Operational' AND $eocScope");
            $stmt->execute($eocArgs);
            $metrics['Active EOC'] = (int) $stmt->fetchColumn();
            }
            $stmt = $pdo->prepare("SELECT * FROM (SELECT a.content,a.activity_type,a.created_at,u.name author_name,NULL creation_payload,NULL creation_description,i.id incident_id,i.organization_id,i.is_restricted,i.incident_number,i.name incident_name FROM incident_activity a JOIN users u ON u.id=a.created_by JOIN incidents i ON i.id=a.incident_id WHERE $visible UNION ALL SELECT 'Incident created.' content,'Incident created' activity_type,i.created_at,u.name author_name,(SELECT origin.payload FROM event_outbox origin WHERE origin.event_type='incident.created' AND origin.entity_type='incident' AND origin.entity_id=i.id ORDER BY origin.id ASC LIMIT 1) creation_payload,i.description creation_description,i.id incident_id,i.organization_id,i.is_restricted,i.incident_number,i.name incident_name FROM incidents i JOIN users u ON u.id=i.created_by WHERE $visible) latest_activity ORDER BY created_at DESC LIMIT 3");
            $stmt->execute([...$incidentArgs,...$restrictionArgs,...$incidentArgs,...$restrictionArgs]);
            $recent = $stmt->fetchAll();
            foreach ($recent as &$entry) {
                $entry['author_name'] = \App\Core\IncidentActivityOrigin::label($entry);
                unset($entry['creation_payload'], $entry['creation_description']);
            }
            unset($entry);
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM incident_activity a JOIN incidents i ON i.id=a.incident_id WHERE a.is_significant=1 AND a.created_at>=DATE_SUB(NOW(),INTERVAL 1 DAY) AND $visible");
            $stmt->execute([...$incidentArgs,...$restrictionArgs]);
            $metrics['Significant events (24h)'] = (int)$stmt->fetchColumn();
            if($eocModuleEnabled){
            $stmt = $pdo->prepare("SELECT e.* FROM eoc_activations e WHERE e.status<>'Deactivated' AND e.voided_at IS NULL AND e.record_classification='Operational' AND $eocScope ORDER BY e.activated_at DESC LIMIT 1");
            $stmt->execute($eocArgs);
            $activeEoc = $stmt->fetch() ?: null;
            if ($activeEoc && Auth::can('eoc_status.view')) {
                $formalStatus = EocStatus::internalForOrganization((int) $activeEoc['organization_id']);
            }
            }
            try {
                $weatherModule=ModuleRegistry::get('weather-alerts');
                if($weatherModule&&$weatherModule['enabled']&&class_exists(\Modules\WeatherAlerts\DashboardAlertFeed::class)){
                    $weatherFeed=\Modules\WeatherAlerts\DashboardAlertFeed::current(1);
                    $weatherFeed['present']=true;
                }
            } catch (\Throwable $error) {
                \App\Core\ErrorHandler::log($error,'dashboard-weather-alerts');
                $weatherFeed=['present'=>true,'state'=>'unavailable','message'=>'Weather alert information could not be loaded.','count'=>0,'highest_severity'=>'Unknown','alerts'=>[],'can_open'=>Auth::can('weather_alerts.view')];
            }
            $enabledModules=ModuleRegistry::enabled();
            if(Auth::can('incidents.view')){$metricLinks['Active incidents']='incidents';$metricLinks['Critical incidents']='incidents';$metricLinks['Significant events (24h)']='incidents';}
            if($eocModuleEnabled&&Auth::can('eoc.view'))$metricLinks['Active EOC']='eoc';
            if(($weatherFeed['state']??'')==='stale'&&!empty($weatherFeed['can_open']))$attention[]=['label'=>'Weather provider sync is delayed','detail'=>'No unexpired alerts are stored, but the provider poll is overdue. Review provider status.','url'=>'weather-alerts','level'=>'warning'];
            if(Auth::isSystemAdmin()){
                try{
                    $moduleUpdates=0;foreach(ModuleRegistry::all() as $module)$moduleUpdates+=count(ModuleMigrator::pending($module,false));
                    if($moduleUpdates)$attention[]=['label'=>$moduleUpdates.' module update'.($moduleUpdates===1?'':'s').' pending','detail'=>'Apply pending module migrations before relying on updated features.','url'=>'admin/modules','level'=>'warning'];
                    if(Auth::can('scheduler.manage')){$failed=(int)$pdo->query('SELECT COUNT(*) FROM scheduled_jobs WHERE is_enabled=1 AND consecutive_failures>0')->fetchColumn();if($failed)$attention[]=['label'=>$failed.' scheduled job'.($failed===1?' has':'s have').' failures','detail'=>'Review the latest protected job results.','url'=>'admin/scheduled-jobs','level'=>'danger'];}
                    if(isset($enabledModules['operational-map'])&&Auth::can('mapping.import')){$gisReview=(int)$pdo->query("SELECT COUNT(*) FROM gis_snapshot_runs WHERE state='review'")->fetchColumn();if($gisReview)$attention[]=['label'=>$gisReview.' GIS snapshot'.($gisReview===1?'':'s').' awaiting review','detail'=>'Approval is required before a snapshot becomes the active map reference.','url'=>'admin/operational-map/gis','level'=>'info'];}
                    if(isset($enabledModules['pager-audio'])&&Auth::can('pager_audio.manage')){$pagerReview=(int)$pdo->query("SELECT COUNT(*) FROM pager_agency_candidates WHERE status='pending'")->fetchColumn();if($pagerReview)$attention[]=['label'=>$pagerReview.' Pager Audio agenc'.($pagerReview===1?'y':'ies').' awaiting review','detail'=>'Resolve each detected identity before automated incident handling.','url'=>'admin/pager-audio/agencies','level'=>'info'];}
                }catch(\Throwable $error){\App\Core\ErrorHandler::log($error,'dashboard-attention');$attention[]=['label'=>'Some administrative notices could not be checked','detail'=>'Review System Health and protected logs.','url'=>'health','level'=>'warning'];}
            }
        }
        View::render('dashboard', compact('metrics', 'metricLinks', 'attention', 'recent', 'activeEoc', 'formalStatus', 'weatherFeed', 'updateRequired'));
    }

    public function health(): void
    {
        Auth::requirePermission('health.view');
        $path = Url::detectBasePath();
        $pending = count(Migrations::pending());
        $key = (string) Config::get('app.key', '');
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || str_starts_with((string) Config::get('app.base_url', ''), 'https://');
        $phpUploadBytes = min($this->iniBytes((string) ini_get('upload_max_filesize')), $this->iniBytes((string) ini_get('post_max_size')));
        $documentBytes = (int) Config::get('uploads.document_max_bytes', Config::get('uploads.max_bytes', 10485760));
        $videoBytes = (int) Config::get('uploads.video_max_bytes', 104857600);
        $nerisFoundation = false; $nerisReportingFoundation = false; $delegatedUserAdmin = false; $organizationDirectory = false; $fireServiceIdentifiers = false; $membershipIdentifiers = false; $sitrepFoundation = false; $eocStatusFoundation = false; $eocEeiFoundation = false; $eocObjectiveFoundation = false; $eocResourceFoundation = false; $eocLogFoundation = false; $eocStaffingFoundation = false; $emailFoundation = false;
        if ($pending === 0 && Database::available()) {
            $nerisFoundation = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('reporting_system_entities','reporting_system_facilities')")->fetchColumn() === 2;
            $nerisReportingFoundation = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('neris_reports','neris_report_snapshots','neris_value_mappings')")->fetchColumn() === 3;
            $delegatedUserAdmin = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='user_organizations' AND COLUMN_NAME='can_manage_users'")->fetchColumn() === 1 && (int) Database::connection()->query("SELECT COUNT(*) FROM permissions WHERE slug='users.manage_organization'")->fetchColumn() === 1;
            $organizationDirectory = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND ((TABLE_NAME='organizations' AND COLUMN_NAME IN('jurisdiction_class','contact_name','can_own_incidents','can_participate','allows_user_accounts')) OR (TABLE_NAME='organization_facilities' AND COLUMN_NAME='station_number') OR (TABLE_NAME='incident_organizations' AND COLUMN_NAME IN('participation_type','participation_status','dispatched_at','arrived_at','released_at')))")->fetchColumn() === 11;
            $fireServiceIdentifiers = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='organizations' AND COLUMN_NAME IN('fire_department_state','fire_department_id')")->fetchColumn() === 2;
            $membershipIdentifiers = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='user_organizations' AND COLUMN_NAME='unit_identifier'")->fetchColumn() === 1 && (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='user_organizations' AND INDEX_NAME='user_organization_unit_identifier_uq'")->fetchColumn() >= 1;
            $sitrepFoundation = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('situation_reports','situation_report_revisions')")->fetchColumn() === 2 && (int) Database::connection()->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('sitreps.view','sitreps.create','sitreps.update','sitreps.approve')")->fetchColumn() === 4;
            $eocStatusFoundation = \App\Core\EocStatus::available() && (int) Database::connection()->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('eoc_status.view','eoc_status.manage')")->fetchColumn() === 2;
            $eocEeiFoundation = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='eoc_essential_information'")->fetchColumn() === 1;
            $eocObjectiveFoundation = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='eoc_operational_objectives'")->fetchColumn() === 1;
            $eocResourceFoundation = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='eoc_resource_requests'")->fetchColumn() === 1;
            $eocLogFoundation = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='eoc_log_entries'")->fetchColumn() === 1;
            $eocStaffingFoundation = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='eoc_staffing_assignments'")->fetchColumn() === 1;
            $emailFoundation = (int) Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('email_tokens','email_queue','email_notification_preferences')")->fetchColumn() === 3 && (int) Database::connection()->query("SELECT COUNT(*) FROM permissions WHERE slug IN ('email.manage','users.invite_organization')")->fetchColumn() === 2;
        }
        $checks = [
            ...\App\Core\Clock::checks(Database::connection()),
            ['Application version', Migrations::APP_VERSION, true],
            ['Pending database updates', (string) $pending, $pending === 0],
            ['NERIS readiness level', $nerisReportingFoundation ? 'Level 2 local workflow' : ($nerisFoundation ? 'Level 1 foundation' : 'Migration required'), $nerisFoundation],
            ['Delegated user administration', $delegatedUserAdmin ? 'Schema and permission ready' : 'Migration required', $delegatedUserAdmin],
            ['Organization directory and participation', $organizationDirectory ? 'Schema ready' : 'Migration required', $organizationDirectory],
            ['Fire department identification', $fireServiceIdentifiers ? 'State and FDID fields ready' : 'Migration required', $fireServiceIdentifiers],
            ['Agency membership identifiers', $membershipIdentifiers ? 'Per-agency identifiers ready' : 'Migration required', $membershipIdentifiers],
            ['NIMS/SITREP foundation', $sitrepFoundation ? 'Local workflow ready' : 'Migration required', $sitrepFoundation],
            ['Formal EOC status model', $eocStatusFoundation ? 'Profiles, publication modes, and history ready' : 'Migration required', $eocStatusFoundation],
            ['EOC essential information tracker', $eocEeiFoundation ? 'Operational-period and source tracking ready' : 'Migration required', $eocEeiFoundation],
            ['EOC operational objectives', $eocObjectiveFoundation ? 'Structured objective tracking ready' : 'Migration required', $eocObjectiveFoundation],
            ['EOC resource status and requests', $eocResourceFoundation ? 'Coordination lifecycle ready' : 'Migration required', $eocResourceFoundation],
            ['EOC activity and decision log', $eocLogFoundation ? 'Append-only operational log ready' : 'Migration required', $eocLogFoundation],
            ['EOC staffing and assignments', $eocStaffingFoundation ? 'Operational-period roster ready' : 'Migration required', $eocStaffingFoundation],
            ['Email delivery and account messaging', $emailFoundation ? (\App\Core\EmailManager::enabled() ? 'Configured and enabled' : 'Foundation ready; delivery disabled') : 'Migration required', $emailFoundation],
            ['PHP version', PHP_VERSION, version_compare(PHP_VERSION, '8.1.0', '>=')],
            ['PDO MySQL', extension_loaded('pdo_mysql') ? 'Loaded' : 'Missing', extension_loaded('pdo_mysql')],
            ['OpenSSL', extension_loaded('openssl') ? 'Loaded' : 'Missing', extension_loaded('openssl')],
            ['Sodium for 2FA', extension_loaded('sodium') ? 'Loaded' : 'Missing', extension_loaded('sodium')],
            ['Application encryption key', ctype_xdigit($key) && strlen($key) === 64 ? 'Valid 256-bit key' : 'Missing or invalid', ctype_xdigit($key) && strlen($key) === 64],
            ['HTTPS for secure login', $https ? 'Enabled' : 'Not detected', $https],
            ['Server time', date('Y-m-d H:i:s T'), true],
            ['Fileinfo', extension_loaded('fileinfo') ? 'Loaded' : 'Missing', extension_loaded('fileinfo')],
            ['Server EXIF verification', function_exists('exif_read_data') ? 'Loaded' : 'Browser extraction only', true],
            ['Document/photo application limit', $this->formatBytes($documentBytes), $documentBytes > 0],
            ['MP4 application limit', $this->formatBytes($videoBytes), $videoBytes > 0],
            ['Effective PHP request limit', $this->formatBytes($phpUploadBytes), $phpUploadBytes >= max($documentBytes, $videoBytes)],
            ['Database', Database::available() ? 'Connected' : 'Unavailable', Database::available()],
            ['Configured base path', (string) Config::get('app.base_path', '') ?: '(root)', true],
            ['Detected base path', $path ?: '(root)', $path === (string) Config::get('app.base_path', '')],
            ['Storage writable', is_writable(ROOT_PATH . '/storage') ? 'Yes' : 'No', is_writable(ROOT_PATH . '/storage')],
            ['Uploads writable', is_writable(ROOT_PATH . '/storage/uploads') ? 'Yes' : 'No', is_writable(ROOT_PATH . '/storage/uploads')],
        ];
        $modules = [];
        foreach (ModuleRegistry::all() as $module) {
            try { $module['pending_count'] = count(ModuleMigrator::pending($module)); }
            catch (\Throwable $error) { $module['pending_count'] = -1; $module['last_error'] = $error->getMessage(); }
            $module['health'] = ModuleRegistry::health($module);
            $modules[] = $module;
        }
        $theme = ThemeRegistry::active();
        View::render('health', compact('checks', 'modules', 'theme'));
    }

    private function iniBytes(string $value): int
    {
        $value=trim($value);if($value===''||$value==='-1')return PHP_INT_MAX;$number=(float)$value;$unit=strtolower(substr($value,-1));return (int)round($number*match($unit){'g'=>1073741824,'m'=>1048576,'k'=>1024,default=>1});
    }
    private function formatBytes(int $bytes): string { return $bytes===PHP_INT_MAX?'Unlimited':number_format($bytes/1048576,$bytes%1048576?1:0).' MB'; }
}
