<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{AgencyPreview,AgencyWorkspace,Auth,Csrf,Database,HttpException,Request,Session,Url,View};
use App\Updates\{Service,Trust};

final class ApplicationUpdateController
{
    private function admin():array
    {
        Auth::requireLogin();$user=Auth::realUser();if(!Auth::isSystemAdmin((int)$user['id'])||AgencyPreview::active()||AgencyWorkspace::support())throw new HttpException(403,'Application updates require the actual System Administrator account.');return $user;
    }
    public function index():void
    {
        $user=$this->admin();$configured=Service::configured();$mode=Service::mode();$remoteEnabled=Service::remoteEnabled();$offer=$run=null;$error=null;$automatic=false;$setupPlan=null;$setupError=null;$checkStatus=null;$checkStatusAvailable=false;
        try{if($configured){if($remoteEnabled)$offer=Service::offer();$run=Service::active();}$q=Database::connection()->query("SELECT is_enabled,last_completed_at,last_success_at,next_run_at,consecutive_failures,last_result FROM scheduled_jobs WHERE job_key='application_update_check'");$checkStatus=$q->fetch(\PDO::FETCH_ASSOC)?:null;$checkStatusAvailable=true;$automatic=$remoteEnabled&&!empty($checkStatus['is_enabled']);}catch(\Throwable $e){$error=$e->getMessage();}
        if(!$configured){try{if($mode==='disabled')throw new \RuntimeException('Set updates.mode to local or server in the local configuration.');Service::key();if(DIRECTORY_SEPARATOR==='\\')throw new \RuntimeException('Create a private folder with restricted NTFS permissions and configure its paths using the setup guide.');$setupPlan=\App\Updates\Setup::plan((string)($_SERVER['DOCUMENT_ROOT']??''));}catch(\Throwable $e){$setupError=$e->getMessage();}}
        $identity=Trust::json((string)file_get_contents(ROOT_PATH.'/app/release.json'));$grant=Session::get('application_update_grant');$canContinue=$run&&is_array($grant)&&($grant['run']??'')===$run['id']&&($grant['expires']??0)>time()&&($grant['binding']??'')===hash('sha256',$user['id'].'|'.$user['password_hash']);
        $queue=$catalog=null;$queueRuns=[];
        try{if($configured){$queue=\App\Core\ApplicationUpdateQueue::active();if($queue)foreach($queue['runs'] as $index=>$id)$queueRuns[$index]=Service::engine()->state($id);if(!$queue||in_array($queue['phase'],['complete','cancelled'],true))$catalog=\App\Core\LocalUpdateCatalog::scan(ROOT_PATH,$identity,Service::key(),Service::floor(),true);}}catch(\Throwable $e){$error=$e->getMessage();}
        $queueGrant=Session::get('application_update_queue_grant');$queueCanContinue=$queue&&is_array($queueGrant)&&($queueGrant['queue']??'')===$queue['id']&&($queueGrant['expires']??0)>time()&&($queueGrant['binding']??'')===hash('sha256',$user['id'].'|'.$user['password_hash']);
        $uploaded=null;
        if($configured&&(!$run||in_array($run['phase'],['complete','cancelled'],true))){
            try{$uploaded=\App\Core\UploadedUpdateStatus::describe(ROOT_PATH,$identity,Service::key(),Service::floor());}
            catch(\Throwable){$uploaded=['state'=>'unavailable'];}
        }
        $sourceEditable=Service::sourceEditable();$channel=Service::selectedChannel();$automaticCodeUpdates=Service::automaticEnabled();
        View::render('admin/application-updates',compact('configured','mode','remoteEnabled','offer','run','error','identity','automatic','canContinue','setupPlan','setupError','uploaded','queue','catalog','queueCanContinue','queueRuns','sourceEditable','channel','automaticCodeUpdates','checkStatus','checkStatusAvailable'),\App\Updates\Gate::maintenance()?'updater':'app');
    }
    public function notice():void
    {
        $user=$this->admin();
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        try{$notice=\App\Core\ApplicationUpdateNotice::current((int)$user['id']);}
        catch(\Throwable){$notice=['available'=>false];}
        echo json_encode($notice,JSON_THROW_ON_ERROR);
    }
    public function setup():void
    {
        $user=$this->admin();Csrf::verify();
        try{\App\Updates\Setup::prepare((int)$user['id']);Session::flash('success','Private update storage prepared. You can now inspect a signed release.zip. No update was installed.');}
        catch(\Throwable $error){Session::flash('error',$error->getMessage());}
        Url::redirect('admin/application-updates');
    }
    public function source():void
    {
        $user=$this->admin();Csrf::verify();
        try{Service::selectChannel((string)Request::input('channel',''),(int)$user['id']);Session::flash('success','Release source saved.');}
        catch(\Throwable $e){Session::flash('error',$e->getMessage());}
        Url::redirect('admin/application-updates');
    }
    public function check():void{$this->admin();Csrf::verify();try{Service::check();Session::flash('success','Release check completed.');}catch(\Throwable $e){Session::flash('error',$e->getMessage());}Url::redirect('admin/application-updates');}
    public function schedule():void
    {
        $this->admin();Csrf::verify();if(\App\Updates\Gate::maintenance())throw new HttpException(409,'Release-check settings are paused during installation.');if(!Service::remoteEnabled())throw new HttpException(409,'Release-server mode is not configured. Local development uses uploaded signed packages.');$enabled=Request::input('enabled')==='1';Database::connection()->prepare("UPDATE scheduled_jobs SET is_enabled=?,allow_pseudo_cron=1,next_run_at=IF(?=1,NOW(),NULL) WHERE job_key='application_update_check'")->execute([(int)$enabled,(int)$enabled]);Session::flash('success','Automatic release-check preference saved.');Url::redirect('admin/application-updates');
    }
    public function stage():void{$this->admin();Csrf::verify();\App\Core\ApplicationUpdateQueue::assertNoPending();try{Service::stage();Session::flash('success','Release downloaded, verified and ready for review.');}catch(\Throwable $e){Session::flash('error',$e->getMessage());}Url::redirect('admin/application-updates');}
    public function stageLocal():void{$this->admin();Csrf::verify();\App\Core\ApplicationUpdateQueue::assertNoPending();try{Service::stageLocal();Session::flash('success','Uploaded release verified and ready for review.');}catch(\Throwable $e){Session::flash('error',$e->getMessage());}Url::redirect('admin/application-updates');}
    private function approve(array $user,string $run):void
    {
        Session::put('application_update_grant',['run'=>$run,'expires'=>time()+7200,'binding'=>hash('sha256',$user['id'].'|'.$user['password_hash'])]);
    }
    public function begin():void
    {
        $user=$this->admin();Csrf::verify();\App\Core\ApplicationUpdateQueue::assertNoPending();$id=(string)Request::input('run');$run=Service::active();if(!$run||$run['id']!==$id)throw new HttpException(409,'Update preview changed.');
        if(Request::input('reviewed_update')!=='1')throw new HttpException(422,'Confirm that you have reviewed this update before approving installation.');$this->approve($user,$id);
        try{if($run['phase']==='staged')Service::action('begin',$id,(int)$user['id']);elseif(!in_array($run['phase'],['backup','copy','migrate','health'],true))throw new \RuntimeException('This run requires recovery or is already finished.');}catch(\Throwable $e){Session::flash('error',$e->getMessage());}Url::redirect('admin/application-updates');
    }
    public function step():void
    {
        $user=$this->admin();Csrf::verify();\App\Core\ApplicationUpdateQueue::assertNoPending();$id=(string)Request::input('run');$grant=Session::get('application_update_grant');
        if(!is_array($grant)||($grant['run']??'')!==$id||($grant['expires']??0)<time()||($grant['binding']??'')!==hash('sha256',$user['id'].'|'.$user['password_hash']))throw new HttpException(403,'Refresh this page and approve resuming the update.');
        session_write_close();header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
        try{$state=Service::action('step',$id,(int)$user['id']);echo json_encode(['phase'=>$state['phase'],'files'=>$state['copy_index'],'total'=>count($state['manifest']['files']),'migrations'=>$state['migration_index']],JSON_THROW_ON_ERROR);}catch(\Throwable $e){http_response_code(409);echo json_encode(['error'=>$e->getMessage()],JSON_THROW_ON_ERROR);}
    }
    public function cancel():void{$user=$this->admin();Csrf::verify();\App\Core\ApplicationUpdateQueue::assertNoPending();Service::action('cancel',(string)Request::input('run'),(int)$user['id']);Url::redirect('admin/application-updates');}
    public function queueStage():void
    {
        $this->admin();Csrf::verify();
        try{\App\Core\ApplicationUpdateQueue::stage((string)Request::input('mode'),(string)Request::input('plan'));Session::flash('success','Signed packages copied into private storage. Review the sequence before approving installation.');}
        catch(\Throwable $e){Session::flash('error',$e->getMessage());}
        Url::redirect('admin/application-updates');
    }
    public function queueBegin():void
    {
        $user=$this->admin();Csrf::verify();$id=(string)Request::input('queue');
        if(Request::input('reviewed_update')!=='1')throw new HttpException(422,'Confirm that you have reviewed the displayed updates before approving the sequence.');
        try{
            \App\Core\ApplicationUpdateQueue::begin($id,(int)$user['id']);
            Session::put('application_update_queue_grant',['queue'=>$id,'expires'=>time()+7200,'binding'=>hash('sha256',$user['id'].'|'.$user['password_hash'])]);
        }catch(\Throwable $e){Session::flash('error',$e->getMessage());}
        Url::redirect('admin/application-updates');
    }
    public function queueStep():void
    {
        $user=$this->admin();Csrf::verify();$id=(string)Request::input('queue');$grant=Session::get('application_update_queue_grant');
        if(!is_array($grant)||($grant['queue']??'')!==$id||($grant['expires']??0)<time()||($grant['binding']??'')!==hash('sha256',$user['id'].'|'.$user['password_hash']))throw new HttpException(403,'Refresh and approve resuming this queue.');
        session_write_close();header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');
        try{echo json_encode(\App\Core\ApplicationUpdateQueue::step($id,(int)$user['id']),JSON_THROW_ON_ERROR);}
        catch(\Throwable $e){http_response_code(409);echo json_encode(['error'=>$e->getMessage()],JSON_THROW_ON_ERROR);}
    }
    public function queueCancel():void
    {
        $user=$this->admin();Csrf::verify();
        try{\App\Core\ApplicationUpdateQueue::cancel((string)Request::input('queue'),(int)$user['id']);Session::flash('success','Queue cancelled. Completed releases and private recovery files are retained.');}
        catch(\Throwable $e){Session::flash('error',$e->getMessage());}
        Url::redirect('admin/application-updates');
    }
}
