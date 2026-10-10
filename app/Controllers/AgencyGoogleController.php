<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Auth,Audit,Csrf,Database,GoogleExports,HttpException,Request,SecretBox,Session,Url,View};

final class AgencyGoogleController
{
    private function agency():array
    {
        Auth::requirePermission('agency_admin.manage');if(!Auth::isSystemAdmin()&&!\App\Core\AgencyModules::forUser('damage-assessment')&&!\App\Core\AgencyModules::forUser('eoc-coordination'))throw new HttpException(409,'Google export modules are off for your agency.');$id=Auth::isSystemAdmin()?(int)Request::input('organization_id',Auth::user()['organization_id']??0):(int)(Auth::user()['organization_id']??0);
        $q=Database::connection()->prepare('SELECT * FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);$agency=$q->fetch();if(!$agency)throw new HttpException(403,'Choose an active agency.');
        if(!Auth::isSystemAdmin()){$q=Database::connection()->prepare('SELECT 1 FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1 AND can_manage_users=1');$q->execute([(int)Auth::user()['id'],$id]);if(!$q->fetchColumn())throw new HttpException(403,'Your membership does not allow agency administration.');}
        if(!\App\Core\ConfigurationBackup::exists(Database::connection(),'agency_google_export_settings'))throw new HttpException(409,'Apply System Update 104 for agency Google exports.');return $agency;
    }
    private function settings(int $org):array{$q=Database::connection()->prepare('SELECT * FROM agency_google_export_settings WHERE organization_id=?');$q->execute([$org]);return $q->fetch()?:['client_id'=>'','encrypted_client_secret'=>'','picker_api_key'=>'','project_number'=>''];}
    private function application(int $org):array
    {
        $s=$this->settings($org);if($s['client_id']!=='')return [$s['client_id'],SecretBox::decrypt($s['encrypted_client_secret'],'google-sheets-client-secret')];
        $client=(string)\App\Core\Settings::get('damage_street_sheets.google_client_id','');$secret=(string)\App\Core\Settings::get('damage_street_sheets.google_client_secret','');if($client===''||$secret==='')throw new HttpException(409,'Save your agency Google application first, or ask the Site Administrator to configure the shared application.');return [$client,SecretBox::decrypt($secret,'damage-street-sheets-google-client-secret')];
    }
    private function redirect(int $org):never{Url::redirect('agency-admin/google?organization_id='.$org);}
    public function index():void{$agency=$this->agency();$settings=$this->settings((int)$agency['id']);$connection=GoogleExports::connection((int)$agency['id']);$folders=GoogleExports::folders((int)$agency['id']);$agencies=Auth::isSystemAdmin()?Database::connection()->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll():[];View::render('admin/agency-google',compact('agency','settings','connection','folders','agencies'));}
    public function save():void
    {
        $agency=$this->agency();Csrf::verify();$org=(int)$agency['id'];$old=$this->settings($org);$client=trim((string)Request::input('client_id'));$secret=trim((string)Request::input('client_secret'));$key=trim((string)Request::input('picker_api_key'));$project=trim((string)Request::input('project_number'));
        if(strlen($client)>255||strlen($key)>255||($project!==''&&!preg_match('/^[0-9]{1,30}$/D',$project)))throw new HttpException(422,'Check the Google client ID, browser API key, and numeric project number.');
        $encrypted=$secret!==''?SecretBox::encrypt($secret,'google-sheets-client-secret'):$old['encrypted_client_secret'];if($client!==''&&($encrypted===''||($client!==$old['client_id']&&$secret==='')))throw new HttpException(422,'Enter the client secret when choosing a new Google application.');
        $pdo=Database::connection();$pdo->beginTransaction();try{$pdo->prepare('INSERT INTO agency_google_export_settings(organization_id,client_id,encrypted_client_secret,picker_api_key,project_number,updated_by,updated_at) VALUES(?,?,?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE client_id=VALUES(client_id),encrypted_client_secret=VALUES(encrypted_client_secret),picker_api_key=VALUES(picker_api_key),project_number=VALUES(project_number),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$org,$client,$client===''?'':$encrypted,$key,$project,(int)Auth::user()['id']]);if($client!==$old['client_id']||$secret!==''){$pdo->prepare('DELETE FROM agency_google_sheets_connections WHERE organization_id=?')->execute([$org]);$pdo->prepare('DELETE FROM agency_google_export_folders WHERE organization_id=?')->execute([$org]);}$pdo->commit();}catch(\Throwable $e){$pdo->rollBack();throw $e;}
        Audit::log('agency_google.application_saved','organization',$org);Session::flash('success','Setup saved. Next, connect the Google account that will own your exports.');$this->redirect($org);
    }
    public function connect():void
    {
        $agency=$this->agency();Csrf::verify();[$client,$secret]=$this->application((int)$agency['id']);$state=bin2hex(random_bytes(32));Session::put('agency_google_oauth',['state'=>$state,'organization_id'=>(int)$agency['id'],'user_id'=>(int)Auth::user()['id'],'client_id'=>$client,'secret_hash'=>hash('sha256',$secret),'expires_at'=>time()+600]);
        header('Location: https://accounts.google.com/o/oauth2/v2/auth?'.http_build_query(['client_id'=>$client,'redirect_uri'=>Url::to('agency-admin/google/callback'),'response_type'=>'code','scope'=>'https://www.googleapis.com/auth/drive.file','access_type'=>'offline','prompt'=>'consent','state'=>$state]),true,302);exit;
    }
    public function callback():void
    {
        $pending=Session::get('agency_google_oauth');Session::forget('agency_google_oauth');if(!is_array($pending)||time()>(int)$pending['expires_at']||(int)(Auth::user()['id']??0)!==(int)$pending['user_id']||!hash_equals($pending['state'],(string)Request::input('state')))throw new HttpException(403,'Google sign-in expired. Start Connect Google again.');
        $_GET['organization_id']=$pending['organization_id'];unset($_POST['organization_id']);$agency=$this->agency();if((int)$agency['id']!==(int)$pending['organization_id'])throw new HttpException(403,'The agency connection request no longer matches your access.');
        [$client,$secret]=$this->application((int)$agency['id']);if($client!==$pending['client_id']||!hash_equals($pending['secret_hash'],hash('sha256',$secret)))throw new HttpException(409,'Google setup changed during sign-in. Connect again.');if(Request::input('error')||!Request::input('code'))throw new HttpException(422,'Google sign-in was not completed.');
        $token=GoogleExports::call('https://oauth2.googleapis.com/token','POST','',http_build_query(['code'=>(string)Request::input('code'),'client_id'=>$client,'client_secret'=>$secret,'redirect_uri'=>Url::to('agency-admin/google/callback'),'grant_type'=>'authorization_code']),'application/x-www-form-urlencoded');if(empty($token['refresh_token']))throw new HttpException(422,'Google did not grant offline access. Connect again and approve access.');
        $pdo=Database::connection();$pdo->beginTransaction();try{$pdo->prepare('INSERT INTO agency_google_sheets_connections(organization_id,client_id,encrypted_client_secret,encrypted_refresh_token,destination_folder_id,is_enabled,updated_by,updated_at) VALUES(?,?,?,?,NULL,1,?,NOW()) ON DUPLICATE KEY UPDATE client_id=VALUES(client_id),encrypted_client_secret=VALUES(encrypted_client_secret),encrypted_refresh_token=VALUES(encrypted_refresh_token),destination_folder_id=NULL,is_enabled=1,updated_by=VALUES(updated_by),updated_at=NOW()')->execute([(int)$agency['id'],$client,SecretBox::encrypt($secret,'google-sheets-client-secret'),SecretBox::encrypt((string)$token['refresh_token'],'google-sheets-refresh-token'),(int)Auth::user()['id']]);$pdo->prepare('DELETE FROM agency_google_export_folders WHERE organization_id=?')->execute([(int)$agency['id']]);$pdo->commit();}catch(\Throwable $e){$pdo->rollBack();throw $e;}Audit::log('agency_google.connected','organization',(int)$agency['id']);Session::flash('success','Connected. Choose the folder for this agency next.');$this->redirect((int)$agency['id']);
    }
    public function disconnect():void{$a=$this->agency();Csrf::verify();$pdo=Database::connection();$pdo->beginTransaction();try{foreach(['agency_google_sheets_connections','agency_google_export_folders'] as $table)$pdo->prepare('DELETE FROM '.$table.' WHERE organization_id=?')->execute([(int)$a['id']]);$pdo->commit();}catch(\Throwable $e){$pdo->rollBack();throw $e;}Audit::log('agency_google.disconnected','organization',(int)$a['id']);$this->redirect((int)$a['id']);}
    public function pickerToken():void{$a=$this->agency();Csrf::verify();$connection=GoogleExports::connection((int)$a['id']);$token=GoogleExports::token($connection??[]);header('Content-Type: application/json');header('Cache-Control: no-store, private');echo json_encode(['access_token'=>$token],JSON_THROW_ON_ERROR);}
    public function folder():void
    {
        $a=$this->agency();Csrf::verify();$org=(int)$a['id'];$c=GoogleExports::connection($org);$token=GoogleExports::token($c??[]);$action=(string)Request::input('action');
        if($action==='create'){$name=trim((string)Request::input('folder_name'));if($name===''||mb_strlen($name)>190)throw new HttpException(422,'Enter a folder name up to 190 characters.');$folder=GoogleExports::call('https://www.googleapis.com/drive/v3/files?fields=id,name','POST',$token,json_encode(['name'=>$name,'mimeType'=>'application/vnd.google-apps.folder'],JSON_THROW_ON_ERROR));}
        else{$id=GoogleExports::folderId((string)Request::input('folder_id'));if($id==='root'){$folder=['id'=>'root','name'=>'My Drive'];}else $folder=GoogleExports::verifyFolder($token,$id);}
        if(($folder['id']??'root')!=='root')Database::connection()->prepare('INSERT INTO agency_google_export_folders(organization_id,folder_id,name) VALUES(?,?,?) ON DUPLICATE KEY UPDATE name=VALUES(name)')->execute([$org,$folder['id'],mb_substr((string)$folder['name'],0,190)]);
        Database::connection()->prepare('UPDATE agency_google_sheets_connections SET destination_folder_id=?,updated_by=?,updated_at=NOW() WHERE organization_id=?')->execute([$folder['id']==='root'?null:$folder['id'],(int)Auth::user()['id'],$org]);Audit::log('agency_google.folder_saved','organization',$org,['folder_id'=>$folder['id']]);Session::flash('success','Default export folder saved. You can choose a different saved folder for each export.');$this->redirect($org);
    }
}
