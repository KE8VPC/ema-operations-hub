<?php
declare(strict_types=1);
namespace Modules\OperationalMap\Controllers;

use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Scheduler;
use App\Core\SecretBox;
use App\Core\Session;
use App\Core\Settings;
use App\Core\Url;
use App\Core\View;
use Modules\OperationalMap\OhgoImporter;

final class OhgoController
{
    public function index(): void
    {
        $this->admin();
        $job=Database::connection()->query("SELECT * FROM scheduled_jobs WHERE job_key='ohgo_traffic_poll'")->fetch();
        $settings=['enabled'=>Settings::get('mapping.ohgo.enabled','0'),'public_enabled'=>Settings::get('mapping.ohgo.public_enabled','0'),'has_key'=>Settings::get('mapping.ohgo.api_key','')!=='','bounds_sw'=>Settings::get('mapping.ohgo.bounds_sw','40.55,-84.55'),'bounds_ne'=>Settings::get('mapping.ohgo.bounds_ne','40.90,-83.80'),'grace_minutes'=>Settings::get('mapping.ohgo.grace_minutes','180'),'last_status'=>Settings::get('mapping.ohgo.last_status','not_run'),'last_message'=>Settings::get('mapping.ohgo.last_message','Synchronization has not run.'),'last_checked_at'=>Settings::get('mapping.ohgo.last_checked_at',''),'last_success_at'=>Settings::get('mapping.ohgo.last_success_at','')];
        $counts=Database::connection()->query("SELECT resource_type,COUNT(*) total,SUM(is_active=1) active FROM ohgo_provider_records GROUP BY resource_type")->fetchAll();
        View::renderModule('operational-map','ohgo-settings',compact('settings','job','counts'));
    }

    public function save(): void
    {
        $this->admin();Csrf::verify();$user=(int)Auth::user()['id'];
        $sw=$this->pair((string)Request::input('bounds_sw'));$ne=$this->pair((string)Request::input('bounds_ne'));
        if($sw[0]>=$ne[0]||$sw[1]>=$ne[1])throw new HttpException(422,'The southwest boundary must be southwest of the northeast boundary.');
        $interval=filter_var(Request::input('interval_seconds'),FILTER_VALIDATE_INT);if($interval===false||$interval<120||$interval>3600)throw new HttpException(422,'Polling interval must be between 120 and 3,600 seconds.');
        $grace=filter_var(Request::input('grace_minutes'),FILTER_VALIDATE_INT);if($grace===false||$grace<15||$grace>1440)throw new HttpException(422,'Disappearance grace period must be between 15 and 1,440 minutes.');
        $apiKey=trim((string)Request::input('api_key'));$remove=Request::input('remove_api_key')==='1';
        if($apiKey!==''&&strlen($apiKey)>500)throw new HttpException(422,'The OHGO API key is too long.');
        if($remove)Settings::set('mapping.ohgo.api_key','',$user);elseif($apiKey!=='')Settings::set('mapping.ohgo.api_key',SecretBox::encrypt($apiKey,'ohgo-api-key'),$user);
        $enabled=Request::input('enabled')==='1';if($enabled&&Settings::get('mapping.ohgo.api_key','')==='')throw new HttpException(422,'Save an OHGO API key before enabling synchronization.');
        $publicEnabled=Request::input('public_enabled')==='1';if($publicEnabled&&!$enabled)throw new HttpException(422,'Enable OHGO synchronization before publishing its cached conditions.');Settings::set('mapping.ohgo.public_enabled',$publicEnabled?'1':'0',$user);
        $pseudo=Request::input('allow_pseudo_cron')==='1';
        Settings::set('mapping.ohgo.enabled',$enabled?'1':'0',$user);Settings::set('mapping.ohgo.bounds_sw',implode(',',$sw),$user);Settings::set('mapping.ohgo.bounds_ne',implode(',',$ne),$user);Settings::set('mapping.ohgo.grace_minutes',(string)$grace,$user);
        Database::connection()->prepare("UPDATE scheduled_jobs SET interval_seconds=?,is_enabled=?,allow_pseudo_cron=?,next_run_at=IF(?,NOW(),NULL),lease_token=NULL,lease_expires_at=NULL,updated_at=NOW() WHERE job_key='ohgo_traffic_poll'")->execute([$interval,$enabled?1:0,$pseudo?1:0,$enabled?1:0]);
        Audit::log('mapping.ohgo_settings_saved','provider',null,['enabled'=>$enabled,'public_enabled'=>$publicEnabled,'bounds_sw'=>$sw,'bounds_ne'=>$ne,'interval_seconds'=>$interval,'grace_minutes'=>$grace,'allow_pseudo_cron'=>$pseudo,'key_changed'=>$apiKey!==''||$remove]);
        Session::flash('success','OHGO provider settings saved.');Url::redirect('admin/operational-map/ohgo');
    }

    public function test(): void
    {
        $this->admin();Csrf::verify();$encrypted=(string)Settings::get('mapping.ohgo.api_key','');if($encrypted==='')throw new HttpException(422,'Save the OHGO API key before testing.');
        try{$result=(new OhgoImporter())->test(\App\Core\SecretBox::decrypt($encrypted,'ohgo-api-key'));Settings::set('mapping.ohgo.last_status','connection_ok',(int)Auth::user()['id']);Settings::set('mapping.ohgo.last_message','OHGO connection succeeded; '.$result['count'].' incident records are currently in the configured boundary.',(int)Auth::user()['id']);Settings::set('mapping.ohgo.last_checked_at',date('Y-m-d H:i:s'),(int)Auth::user()['id']);Audit::log('mapping.ohgo_connection_tested','provider',null,['success'=>true,'result_count'=>$result['count']]);Session::flash('success','OHGO connection succeeded.');}
        catch(\Throwable $error){\App\Core\ErrorHandler::log($error,'ohgo-connection-test');Settings::set('mapping.ohgo.last_status','connection_failed',(int)Auth::user()['id']);Settings::set('mapping.ohgo.last_message','OHGO connection failed. Review the protected application log.',(int)Auth::user()['id']);Settings::set('mapping.ohgo.last_checked_at',date('Y-m-d H:i:s'),(int)Auth::user()['id']);Audit::log('mapping.ohgo_connection_tested','provider',null,['success'=>false]);Session::flash('error','OHGO connection failed. The API key was not logged.');}
        Url::redirect('admin/operational-map/ohgo');
    }

    public function run(): void
    {
        $this->admin();Csrf::verify();$result=Scheduler::run('ohgo_traffic_poll','manual',(int)Auth::user()['id']);Audit::log('mapping.ohgo_poll_requested','scheduled_job',null,['status'=>$result['status']??'unknown']);Session::flash(($result['status']??'failed')==='success'?'success':'error',(string)($result['message']??'OHGO synchronization did not complete.'));Url::redirect('admin/operational-map/ohgo');
    }

    private function admin():void{if(!Auth::isSystemAdmin())throw new HttpException(403,'OHGO provider administration requires a System Administrator.');}
    private function pair(string $value):array{if(!preg_match('/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/',$value,$m))throw new HttpException(422,'Enter map boundaries as latitude,longitude.');$lat=(float)$m[1];$lon=(float)$m[2];if($lat<-90||$lat>90||$lon<-180||$lon>180)throw new HttpException(422,'A map boundary coordinate is invalid.');return [rtrim(rtrim(number_format($lat,6,'.',''),'0'),'.'),rtrim(rtrim(number_format($lon,6,'.',''),'0'),'.')];}
}
