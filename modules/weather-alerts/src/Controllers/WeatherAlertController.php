<?php
declare(strict_types=1);
namespace Modules\WeatherAlerts\Controllers;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Scheduler;
use App\Core\Session;
use App\Core\Settings;
use App\Core\Url;
use App\Core\View;

final class WeatherAlertController
{
    public function __construct(){\App\Core\ModuleRegistry::requireActive('weather-alerts');}

    public function index():void
    {
        $pdo=Database::connection();$show=(string)Request::input('show');if(!in_array($show,['active','history'],true))$show='active';
        $current="w.is_active=1 AND (COALESCE(w.ends_at,w.expires_at) IS NULL OR COALESCE(w.ends_at,w.expires_at)>NOW())";$sql="SELECT w.*,IF($current,1,0) is_current,a.acknowledged_at FROM weather_alerts w LEFT JOIN weather_alert_acknowledgments a ON a.weather_alert_id=w.id AND a.user_id=?".($show==='active'?" WHERE $current":'')." ORDER BY is_current DESC, FIELD(w.severity,'Extreme','Severe','Moderate','Minor','Unknown'), COALESCE(w.onset_at,w.effective_at) DESC LIMIT 250";
        $scope=\App\Core\WeatherPreferences::alertClause('w');$sql=str_replace(' ORDER BY',($show==='active'?' AND ':' WHERE ').$scope.' ORDER BY',$sql);$query=$pdo->prepare($sql);$query->execute([(int)Auth::user()['id']]);$alerts=$query->fetchAll();$status=$this->statusData();
        View::renderModule('weather-alerts','index',compact('alerts','show','status'));
    }

    public function settings():void
    {
        if(\App\Core\SingleAgencyMode::enabled()&&Auth::isSystemAdmin())Url::redirect('agency-admin/weather/alerts');
        if(!Auth::isSystemAdmin())throw new HttpException(403,'Use Agency Weather settings for your monitoring choices. Shared provider settings belong to Site Administration.');
        $settings=['enabled'=>Settings::get('weather_alerts.enabled','0'),'area_code'=>Settings::get('weather_alerts.area_code',''),'ugc_codes'=>Settings::get('weather_alerts.ugc_codes',''),'contact_email'=>Settings::get('weather_alerts.contact_email',''),'public_enabled'=>Settings::get('weather_alerts.public_enabled','0'),'public_minimum_severity'=>Settings::get('weather_alerts.public_minimum_severity','Severe'),'public_include_events'=>Settings::get('weather_alerts.public_include_events',''),'public_exclude_events'=>Settings::get('weather_alerts.public_exclude_events',''),'public_max_alerts'=>Settings::get('weather_alerts.public_max_alerts','3'),'public_show_stale_notice'=>Settings::get('weather_alerts.public_show_stale_notice','1')];
        $settings['selected_codes']=array_values(array_filter(explode(',',(string)$settings['ugc_codes'])));$states=self::states();$presets=self::monitoringPresets();$job=Database::connection()->query("SELECT * FROM scheduled_jobs WHERE job_key='weather_alert_poll'")->fetch();$status=$this->statusData();
        $agencyMonitoring=null;
        if(\App\Core\SingleAgencyMode::enabled()){
            $organizationId=\App\Core\SingleAgencyMode::organizationId();
            if($organizationId>0){$q=Database::connection()->prepare('SELECT name FROM organizations WHERE id=? AND is_active=1');$q->execute([$organizationId]);$agencyName=$q->fetchColumn();if($agencyName!==false)$agencyMonitoring=['organization_id'=>$organizationId,'name'=>(string)$agencyName,'config'=>\App\Core\WeatherPreferences::settings($organizationId,'alerts'),'enabled'=>\App\Core\AgencyModules::preference('weather-alerts',$organizationId)];}
        }
        View::renderModule('weather-alerts','settings',compact('settings','states','presets','job','status','agencyMonitoring'));
    }

    public function saveAgencyMonitoring():void
    {
        if(!Auth::isSystemAdmin()||!\App\Core\SingleAgencyMode::enabled())throw new HttpException(403,'Inline agency monitoring settings are available only to the Site Administrator in a single-agency installation.');
        Csrf::verify();$organizationId=\App\Core\SingleAgencyMode::organizationId();if($organizationId<1)throw new HttpException(409,'Create the installation’s agency before configuring alerts.');
        if(!\App\Core\WeatherPreferences::ready())throw new HttpException(409,'Apply the Weather workspace update before configuring agency alerts.');
        $state=strtoupper(trim((string)Request::input('state')));if($state!==''&&!preg_match('/^[A-Z]{2}$/D',$state))throw new HttpException(422,'Enter a two-letter state code.');
        $checksEnabled=Request::input('checks_enabled')==='1';if($checksEnabled&&$state==='')throw new HttpException(422,'Enter a state before enabling automatic weather alert checks.');
        $codes=\App\Core\WeatherPreferences::codes((string)Request::input('ugc'));foreach($codes as $code)if(substr($code,0,2)!==$state)throw new HttpException(422,'County and zone codes must match the selected state.');
        $enabled=Request::input('enabled')==='1';if($enabled&&!\App\Core\AgencyModules::allows('weather',$organizationId))throw new HttpException(409,'Enable the Weather module for this agency before enabling Alerts.');$user=(int)Auth::realUser()['id'];$pdo=Database::connection();$pdo->beginTransaction();try{\App\Core\WeatherPreferences::save($organizationId,'alerts',['state'=>$state,'ugc'=>implode(',',$codes),'checks_enabled'=>$checksEnabled],$user);$pdo->prepare('INSERT INTO agency_module_preferences(organization_id,module_id,is_enabled,updated_by,updated_at) VALUES(?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE is_enabled=VALUES(is_enabled),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$organizationId,'weather-alerts',$enabled?1:0,$user]);$pdo->commit();}catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw$error;}
        \App\Core\AgencyModules::reset();Audit::log('weather.agency_section_saved','organization',$organizationId,['section'=>'weather-alerts','inline_single_agency'=>true]);Session::flash('success','Agency Alerts settings saved.');Url::redirect('admin/weather-alerts');
    }

    public function saveSettings():void
    {
        if(!Auth::isSystemAdmin())throw new HttpException(403,'Use Agency Weather settings for your monitoring choices. Shared provider settings belong to Site Administration.');
        Csrf::verify();
        $email=trim((string)Request::input('contact_email'));if(filter_var($email,FILTER_VALIDATE_EMAIL)===false||strlen($email)>190)throw new HttpException(422,'Enter a valid administrative contact email for the NWS request identifier.');
        $interval=filter_var(Request::input('interval_seconds'),FILTER_VALIDATE_INT);if($interval===false||$interval<120||$interval>3600)throw new HttpException(422,'Polling interval must be between 120 and 3,600 seconds.');
        $enabled=Request::input('enabled')==='1';$pseudo=Request::input('allow_pseudo_cron')==='1';$user=(int)Auth::user()['id'];
        Settings::set('weather_alerts.enabled',$enabled?'1':'0',$user);Settings::set('weather_alerts.contact_email',$email,$user);
        Database::connection()->prepare('UPDATE scheduled_jobs SET interval_seconds=?,is_enabled=?,allow_pseudo_cron=?,next_run_at=IF(?,NOW(),NULL),lease_token=NULL,lease_expires_at=NULL,updated_at=NOW() WHERE job_key=\'weather_alert_poll\'')->execute([(int)$interval,$enabled?1:0,$pseudo?1:0,$enabled?1:0]);
        Audit::log('weather_alerts.settings_updated','settings',null,['enabled'=>$enabled,'interval_seconds'=>(int)$interval,'allow_pseudo_cron'=>$pseudo]);Session::flash('success','NWS provider settings saved.');Url::redirect('admin/weather-alerts');
    }

    public function savePublication():void
    {
        if(!Auth::isSystemAdmin())throw new HttpException(403,'Use Agency Weather settings for your monitoring choices. Shared provider settings belong to Site Administration.');
        Csrf::verify();$enabled=Request::input('public_enabled')==='1';$minimum=(string)Request::input('public_minimum_severity');if(!in_array($minimum,['Minor','Moderate','Severe','Extreme'],true))throw new HttpException(422,'Select a valid minimum public severity.');
        $include=$this->eventLines('public_include_events');$exclude=$this->eventLines('public_exclude_events');if(array_intersect($include,$exclude))throw new HttpException(422,'An event type cannot be in both the public include and exclude lists.');
        $maximum=filter_var(Request::input('public_max_alerts'),FILTER_VALIDATE_INT);if($maximum===false||$maximum<1||$maximum>10)throw new HttpException(422,'Public alert limit must be between 1 and 10.');$showStale=Request::input('public_show_stale_notice')==='1';$user=(int)Auth::user()['id'];
        Settings::set('weather_alerts.public_enabled',$enabled?'1':'0',$user);Settings::set('weather_alerts.public_minimum_severity',$minimum,$user);Settings::set('weather_alerts.public_include_events',implode("\n",$include),$user);Settings::set('weather_alerts.public_exclude_events',implode("\n",$exclude),$user);Settings::set('weather_alerts.public_max_alerts',(string)$maximum,$user);Settings::set('weather_alerts.public_show_stale_notice',$showStale?'1':'0',$user);
        Audit::log('weather_alerts.publication_updated','settings',null,['enabled'=>$enabled,'minimum_severity'=>$minimum,'include_events'=>$include,'exclude_events'=>$exclude,'maximum'=>(int)$maximum,'show_stale_notice'=>$showStale]);Session::flash('success','Public weather-alert publication policy saved.');Url::redirect('admin/weather-alerts');
    }

    public function runNow():void
    {
        if(!Auth::isSystemAdmin())throw new HttpException(403,'Use Agency Weather settings for your monitoring choices. Shared provider settings belong to Site Administration.');
        Csrf::verify();$result=Scheduler::run('weather_alert_poll','manual',(int)Auth::user()['id']);Audit::log('weather_alerts.poll_requested','scheduled_job',null,['status'=>$result['status']??'unknown']);Session::flash(($result['status']??'failed')==='success'?'success':'error',(string)($result['message']??'Polling did not complete.'));Url::redirect('admin/weather-alerts');
    }

    public function acknowledge():void
    {
        Csrf::verify();$id=(int)Request::input('id');$pdo=Database::connection();$check=$pdo->prepare('SELECT w.id,w.event_name FROM weather_alerts w WHERE w.id=? AND '.\App\Core\WeatherPreferences::alertClause('w').'');$check->execute([$id]);$alert=$check->fetch();if(!$alert)throw new HttpException(404,'Weather alert not found.');$user=(int)Auth::user()['id'];
        $pdo->prepare('INSERT INTO weather_alert_acknowledgments(weather_alert_id,user_id,acknowledged_at) VALUES(?,?,NOW()) ON DUPLICATE KEY UPDATE acknowledged_at=VALUES(acknowledged_at)')->execute([$id,$user]);Audit::log('weather_alert.acknowledged','weather_alert',$id,['event_name'=>$alert['event_name']]);Session::flash('success','Alert acknowledged for your account.');Url::redirect('weather-alerts');
    }

    private function statusData():array
    {
        $last=(string)Settings::get('weather_alerts.last_success_at','');$interval=(int)(Database::connection()->query("SELECT interval_seconds FROM scheduled_jobs WHERE job_key='weather_alert_poll'")->fetchColumn()?:300);$stale=$last!==''&&time()-(int)strtotime($last)>max(900,$interval*3);
        return ['enabled'=>Settings::get('weather_alerts.enabled','0'),'last_status'=>Settings::get('weather_alerts.last_status','not_run'),'last_message'=>Settings::get('weather_alerts.last_message','Polling has not run.'),'last_checked_at'=>Settings::get('weather_alerts.last_checked_at',''),'last_success_at'=>$last,'is_stale'=>$stale];
    }
    private static function states():array{return ['AL'=>'Alabama','AK'=>'Alaska','AZ'=>'Arizona','AR'=>'Arkansas','CA'=>'California','CO'=>'Colorado','CT'=>'Connecticut','DE'=>'Delaware','FL'=>'Florida','GA'=>'Georgia','HI'=>'Hawaii','ID'=>'Idaho','IL'=>'Illinois','IN'=>'Indiana','IA'=>'Iowa','KS'=>'Kansas','KY'=>'Kentucky','LA'=>'Louisiana','ME'=>'Maine','MD'=>'Maryland','MA'=>'Massachusetts','MI'=>'Michigan','MN'=>'Minnesota','MS'=>'Mississippi','MO'=>'Missouri','MT'=>'Montana','NE'=>'Nebraska','NV'=>'Nevada','NH'=>'New Hampshire','NJ'=>'New Jersey','NM'=>'New Mexico','NY'=>'New York','NC'=>'North Carolina','ND'=>'North Dakota','OH'=>'Ohio','OK'=>'Oklahoma','OR'=>'Oregon','PA'=>'Pennsylvania','RI'=>'Rhode Island','SC'=>'South Carolina','SD'=>'South Dakota','TN'=>'Tennessee','TX'=>'Texas','UT'=>'Utah','VT'=>'Vermont','VA'=>'Virginia','WA'=>'Washington','WV'=>'West Virginia','WI'=>'Wisconsin','WY'=>'Wyoming'];}
    private static function monitoringPresets():array
    {
        $ohioZones=['Williams','Fulton','Lucas','Defiance','Henry','Wood','Ottawa','Sandusky','Erie','Lorain','Cuyahoga','Lake','Geauga','Ashtabula Inland','Paulding','Putnam','Hancock','Seneca','Huron','Medina','Summit','Portage','Trumbull','Van Wert','Allen','Hardin','Wyandot','Crawford','Richland','Ashland','Wayne','Stark','Mahoning','Mercer','Auglaize','Marion','Morrow','Holmes','Tuscarawas','Carroll','Columbiana','Darke','Shelby','Logan','Union','Delaware','Knox','Coshocton','Harrison','Jefferson','Miami','Champaign','Clark','Madison','Franklin','Licking','Muskingum','Guernsey','Belmont','Preble','Montgomery','Greene','Fayette','Pickaway','Fairfield','Perry','Morgan','Noble','Monroe','Butler','Warren','Clinton','Ross','Hocking','Athens','Washington','Hamilton','Clermont','Brown','Highland','Adams','Pike','Jackson','Vinton','Meigs','Gallia','Lawrence','Scioto','Ashtabula Lakeshore'];
        $zones=[];foreach($ohioZones as $index=>$name){$zones[sprintf('OHZ%03d',$index+1)]=$name;}
        $ohioCounties=['Adams','Allen','Ashland','Ashtabula','Athens','Auglaize','Belmont','Brown','Butler','Carroll','Champaign','Clark','Clermont','Clinton','Columbiana','Coshocton','Crawford','Cuyahoga','Darke','Defiance','Delaware','Erie','Fairfield','Fayette','Franklin','Fulton','Gallia','Geauga','Greene','Guernsey','Hamilton','Hancock','Hardin','Harrison','Henry','Highland','Hocking','Holmes','Huron','Jackson','Jefferson','Knox','Lake','Lawrence','Licking','Logan','Lorain','Lucas','Madison','Mahoning','Marion','Medina','Meigs','Mercer','Miami','Monroe','Montgomery','Morgan','Morrow','Muskingum','Noble','Ottawa','Paulding','Perry','Pickaway','Pike','Portage','Preble','Putnam','Richland','Ross','Sandusky','Scioto','Seneca','Shelby','Stark','Summit','Trumbull','Tuscarawas','Union','Van Wert','Vinton','Warren','Washington','Wayne','Williams','Wood','Wyandot'];
        $counties=[];foreach($ohioCounties as $index=>$name){$counties[sprintf('OHC%03d',$index*2+1)]=$name;}
        return ['Ohio forecast zones'=>$zones,'Ohio county codes'=>$counties];
    }
    private function eventLines(string $key):array{$raw=trim((string)Request::input($key));if(strlen($raw)>5000)throw new HttpException(422,'Public event filters cannot exceed 5,000 characters.');$parts=preg_split('/[\r\n,]+/',$raw)?:[];$clean=[];foreach($parts as $part){$part=trim($part);if($part==='')continue;if(mb_strlen($part)>190)throw new HttpException(422,'Each public event name must be 190 characters or fewer.');$clean[]=mb_strtolower($part);}return array_values(array_unique($clean));
    }
}
