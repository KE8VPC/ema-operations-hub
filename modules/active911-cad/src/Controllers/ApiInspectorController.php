<?php
declare(strict_types=1);
namespace Modules\Active911Cad\Controllers;
use App\Core\{Auth,Csrf,Database,HttpException,Request,View};
use Modules\Active911Cad\{Active911Importer,ApiInspection};

final class ApiInspectorController
{
    private function guard():void
    {
        Auth::requirePermission('active911.manage');Auth::requirePermission('active911.raw');
        if(!Auth::isSystemAdmin())throw new HttpException(403,'This inspection tool is available to Site Administrators only.');
        header('Cache-Control: private, no-store');
    }
    public function index():void{$this->guard();$this->render();}
    public function inspect():void
    {
        $this->guard();Csrf::verify();$report=null;$error=null;
        try{
            if(Request::input('mode')==='stored'){
                $q=Database::connection()->prepare("SELECT e.id,e.provider_event_id,e.raw_payload,e.normalized_json,e.last_seen_at FROM cad_events e JOIN cad_provider_profiles p ON p.id=e.provider_profile_id WHERE e.id=? AND p.provider_key='active911'");$q->execute([(int)Request::input('event_id')]);$event=$q->fetch();if(!$event)throw new HttpException(404,'Stored Active911 call not found.');
                $payload=json_decode((string)$event['raw_payload'],true,64,JSON_THROW_ON_ERROR);
                $report=['origin'=>'Stored normalized CAD envelope (not the original provider response)','connection_name'=>'Stored call '.(string)$event['provider_event_id'],'observed_at'=>(string)$event['last_seen_at'],'request_count'=>0,'responses'=>[['name'=>'Stored CAD envelope','endpoint'=>'Local record '.$event['id'],'body'=>$payload]],'normalized'=>json_decode((string)$event['normalized_json'],true)??[]];
            }else $report=(new Active911Importer())->inspectConnection((int)Request::input('connection_id'),(int)Request::input('sample_count',1));
            $report=ApiInspection::prepare($report);
        }catch(\Throwable $e){$removed=0;$error=ApiInspection::redact($e->getMessage(),$removed);}
        $this->render($report,$error);
    }
    private function render(?array $report=null,?string $error=null):void
    {
        $pdo=Database::connection();
        $connections=$pdo->query("SELECT id,connection_name FROM cad_provider_connections WHERE adapter_mode='active911_oauth' AND credential_state='configured' AND is_enabled=1 ORDER BY connection_name,id")->fetchAll();
        $events=$pdo->query("SELECT e.id,e.provider_event_id,e.address,e.city,e.last_seen_at FROM cad_events e JOIN cad_provider_profiles p ON p.id=e.provider_profile_id WHERE p.provider_key='active911' ORDER BY e.last_seen_at DESC,e.id DESC LIMIT 50")->fetchAll();
        $selectedConnection=(int)Request::input('connection_id',0);$selectedEvent=(int)Request::input('event_id',0);$sampleCount=(int)Request::input('sample_count',1)===3?3:1;
        View::renderModule('active911-cad','api-inspector',compact('connections','events','report','error','selectedConnection','selectedEvent','sampleCount'));
    }
}
