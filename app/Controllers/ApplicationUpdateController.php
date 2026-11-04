<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{AgencyPreview,AgencyWorkspace,Auth,Csrf,Database,HttpException,Passkeys,Request,Session,TwoFactor,Url,View};
use App\Updates\{Service,Trust};

final class ApplicationUpdateController
{
    private function admin():array
    {
        Auth::requireLogin();$user=Auth::realUser();if(!Auth::isSystemAdmin((int)$user['id'])||AgencyPreview::active()||AgencyWorkspace::support())throw new HttpException(403,'Application updates require the actual System Administrator account.');return $user;
    }
    public function index():void
    {
        $user=$this->admin();$configured=Service::configured();$mode=Service::mode();$remoteEnabled=Service::remoteEnabled();$offer=$run=null;$error=null;$automatic=false;$setupPlan=null;$setupError=null;
        try{if($configured){if($remoteEnabled)$offer=Service::offer();$run=Service::active();}$q=Database::connection()->query("SELECT is_enabled FROM scheduled_jobs WHERE job_key='application_update_check'");$automatic=$remoteEnabled&&(bool)$q->fetchColumn();}catch(\Throwable $e){$error=$e->getMessage();}
        if(!$configured){try{if($mode==='disabled')throw new \RuntimeException('Set updates.mode to local or server in the local configuration.');Service::key();if(DIRECTORY_SEPARATOR==='\\')throw new \RuntimeException('Create a private folder with restricted NTFS permissions and configure its paths using the setup guide.');$setupPlan=\App\Updates\Setup::plan((string)($_SERVER['DOCUMENT_ROOT']??''));}catch(\Throwable $e){$setupError=$e->getMessage();}}
        $identity=Trust::json((string)file_get_contents(ROOT_PATH.'/app/release.json'));$grant=Session::get('application_update_grant');$canContinue=$run&&is_array($grant)&&($grant['run']??'')===$run['id']&&($grant['expires']??0)>time()&&($grant['binding']??'')===hash('sha256',$user['id'].'|'.$user['password_hash']);
        View::render('admin/application-updates',compact('configured','mode','remoteEnabled','offer','run','error','identity','automatic','canContinue','setupPlan','setupError'),\App\Updates\Gate::maintenance()?'updater':'app');
    }
    public function setup():void
    {
        $user=$this->admin();Csrf::verify();$this->verifyAdministrator($user);
        try{\App\Updates\Setup::prepare((int)$user['id']);Session::flash('success','Private update storage prepared. You can now inspect a signed release.zip. No update was installed.');}
        catch(\Throwable $error){Session::flash('error',$error->getMessage());}
        Url::redirect('admin/application-updates');
    }
    public function check():void{$this->admin();Csrf::verify();try{Service::check();Session::flash('success','Release check completed.');}catch(\Throwable $e){Session::flash('error',$e->getMessage());}Url::redirect('admin/application-updates');}
    public function schedule():void
    {
        $this->admin();Csrf::verify();if(\App\Updates\Gate::maintenance())throw new HttpException(409,'Release-check settings are paused during installation.');if(!Service::remoteEnabled())throw new HttpException(409,'Release-server mode is not configured. Local development uses uploaded signed packages.');$enabled=Request::input('enabled')==='1';Database::connection()->prepare("UPDATE scheduled_jobs SET is_enabled=?,allow_pseudo_cron=1,next_run_at=IF(?=1,NOW(),NULL) WHERE job_key='application_update_check'")->execute([(int)$enabled,(int)$enabled]);Session::flash('success','Automatic release-check preference saved. Updates still require approval.');Url::redirect('admin/application-updates');
    }
    public function stage():void{$this->admin();Csrf::verify();try{Service::stage();Session::flash('success','Release downloaded, verified and ready for review.');}catch(\Throwable $e){Session::flash('error',$e->getMessage());}Url::redirect('admin/application-updates');}
    public function stageLocal():void{$this->admin();Csrf::verify();try{Service::stageLocal();Session::flash('success','Uploaded release verified and ready for review.');}catch(\Throwable $e){Session::flash('error',$e->getMessage());}Url::redirect('admin/application-updates');}
    private function verifyAdministrator(array $user):void
    {
        $now=time();$attempts=(array)Session::get('update_password_attempts',[]);$attempts=array_values(array_filter($attempts,static fn($t)=>is_int($t)&&$t>$now-900));
        if(count($attempts)>=5)throw new HttpException(429,'Too many incorrect update passwords. Wait fifteen minutes.');
        if(!password_verify((string)Request::input('current_password'),$user['password_hash'])){
            $attempts[]=$now;Session::put('update_password_attempts',$attempts);
            throw new HttpException(403,'Your current password was not accepted.');
        }
        // Storage/backup failures after a correct password must not consume the password limit.
        Session::put('update_password_attempts',[]);
        if(!Passkeys::verifiedFor($user,true)&&!TwoFactor::recentlyVerified($user)){
            if(empty($user['two_factor_enabled']))throw new HttpException(403,'Verify an enrolled passkey, or enroll an authenticator, before approving an application update.');TwoFactor::verifyAccountStepUp($user,(string)Request::input('code'));
        }
    }
    private function approve(array $user,string $run):void
    {
        $this->verifyAdministrator($user);
        Session::put('application_update_grant',['run'=>$run,'expires'=>time()+7200,'binding'=>hash('sha256',$user['id'].'|'.$user['password_hash'])]);
    }
    public function begin():void
    {
        $user=$this->admin();Csrf::verify();$id=(string)Request::input('run');$run=Service::active();if(!$run||$run['id']!==$id)throw new HttpException(409,'Update preview changed.');
        if(Request::input('confirmation')!=='INSTALL UPDATE')throw new HttpException(422,'Type INSTALL UPDATE to approve backups, file installation and the listed migrations.');$this->approve($user,$id);
        try{if($run['phase']==='staged')Service::action('begin',$id,(int)$user['id']);elseif(!in_array($run['phase'],['backup','copy','migrate','health'],true))throw new \RuntimeException('This run requires recovery or is already finished.');}catch(\Throwable $e){Session::flash('error',$e->getMessage());}Url::redirect('admin/application-updates');
    }
    public function step():void
    {
        $user=$this->admin();Csrf::verify();$id=(string)Request::input('run');$grant=Session::get('application_update_grant');
        if(!is_array($grant)||($grant['run']??'')!==$id||($grant['expires']??0)<time()||($grant['binding']??'')!==hash('sha256',$user['id'].'|'.$user['password_hash']))throw new HttpException(403,'Refresh this page and approve resuming the update.');
        session_write_close();header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
        try{$state=Service::action('step',$id,(int)$user['id']);echo json_encode(['phase'=>$state['phase'],'files'=>$state['copy_index'],'total'=>count($state['manifest']['files']),'migrations'=>$state['migration_index']],JSON_THROW_ON_ERROR);}catch(\Throwable $e){http_response_code(409);echo json_encode(['error'=>$e->getMessage()],JSON_THROW_ON_ERROR);}
    }
    public function cancel():void{$user=$this->admin();Csrf::verify();Service::action('cancel',(string)Request::input('run'),(int)$user['id']);Url::redirect('admin/application-updates');}
}
