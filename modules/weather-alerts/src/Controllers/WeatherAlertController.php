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
    public function index():void
    {
        $pdo=Database::connection();$show=(string)Request::input('show');if(!in_array($show,['active','history'],true))$show='active';
        $sql='SELECT * FROM weather_alerts'.($show==='active'?' WHERE is_active=1':'').' ORDER BY is_active DESC, FIELD(severity,\'Extreme\',\'Severe\',\'Moderate\',\'Minor\',\'Unknown\'), COALESCE(onset_at,effective_at) DESC LIMIT 250';
        $alerts=$pdo->query($sql)->fetchAll();$status=$this->statusData();
        View::renderModule('weather-alerts','index',compact('alerts','show','status'));
    }

    public function settings():void
    {
        $settings=['enabled'=>Settings::get('weather_alerts.enabled','0'),'area_code'=>Settings::get('weather_alerts.area_code','OH'),'ugc_codes'=>Settings::get('weather_alerts.ugc_codes',''),'contact_email'=>Settings::get('weather_alerts.contact_email','')];
        $job=Database::connection()->query("SELECT * FROM scheduled_jobs WHERE job_key='weather_alert_poll'")->fetch();$status=$this->statusData();
        View::renderModule('weather-alerts','settings',compact('settings','job','status'));
    }

    public function saveSettings():void
    {
        Csrf::verify();$area=strtoupper(trim((string)Request::input('area_code')));if(!preg_match('/^[A-Z]{2}$/',$area))throw new HttpException(422,'Enter a valid two-letter state or territory code.');
        $email=trim((string)Request::input('contact_email'));if(filter_var($email,FILTER_VALIDATE_EMAIL)===false||strlen($email)>190)throw new HttpException(422,'Enter a valid administrative contact email for the NWS request identifier.');
        $raw=strtoupper(trim((string)Request::input('ugc_codes')));$parts=preg_split('/[\s,]+/',$raw)?:[];$codes=[];foreach($parts as $code){if($code==='')continue;if(!preg_match('/^[A-Z]{3}\d{3}$/',$code))throw new HttpException(422,'UGC codes must look like OHC011 or OHZ016.');$codes[]=$code;}$codes=array_values(array_unique($codes));
        $interval=filter_var(Request::input('interval_seconds'),FILTER_VALIDATE_INT);if($interval===false||$interval<120||$interval>3600)throw new HttpException(422,'Polling interval must be between 120 and 3,600 seconds.');
        $enabled=Request::input('enabled')==='1';$pseudo=Request::input('allow_pseudo_cron')==='1';$user=(int)Auth::user()['id'];
        Settings::set('weather_alerts.enabled',$enabled?'1':'0',$user);Settings::set('weather_alerts.area_code',$area,$user);Settings::set('weather_alerts.ugc_codes',implode(',',$codes),$user);Settings::set('weather_alerts.contact_email',$email,$user);
        Database::connection()->prepare('UPDATE scheduled_jobs SET interval_seconds=?,is_enabled=?,allow_pseudo_cron=?,next_run_at=IF(?,NOW(),NULL),lease_token=NULL,lease_expires_at=NULL,updated_at=NOW() WHERE job_key=\'weather_alert_poll\'')->execute([(int)$interval,$enabled?1:0,$pseudo?1:0,$enabled?1:0]);
        Audit::log('weather_alerts.settings_updated','settings',null,['area_code'=>$area,'ugc_codes'=>$codes,'enabled'=>$enabled,'interval_seconds'=>(int)$interval,'allow_pseudo_cron'=>$pseudo]);Session::flash('success','Weather and Alerts settings saved.');Url::redirect('admin/weather-alerts');
    }

    public function runNow():void
    {
        Csrf::verify();$result=Scheduler::run('weather_alert_poll','manual',(int)Auth::user()['id']);Audit::log('weather_alerts.poll_requested','scheduled_job',null,['status'=>$result['status']??'unknown']);Session::flash(($result['status']??'failed')==='success'?'success':'error',(string)($result['message']??'Polling did not complete.'));Url::redirect('admin/weather-alerts');
    }

    private function statusData():array
    {
        $last=(string)Settings::get('weather_alerts.last_success_at','');$interval=(int)(Database::connection()->query("SELECT interval_seconds FROM scheduled_jobs WHERE job_key='weather_alert_poll'")->fetchColumn()?:300);$stale=$last!==''&&time()-(int)strtotime($last)>max(900,$interval*3);
        return ['enabled'=>Settings::get('weather_alerts.enabled','0'),'last_status'=>Settings::get('weather_alerts.last_status','not_run'),'last_message'=>Settings::get('weather_alerts.last_message','Polling has not run.'),'last_checked_at'=>Settings::get('weather_alerts.last_checked_at',''),'last_success_at'=>$last,'is_stale'=>$stale];
    }
}
