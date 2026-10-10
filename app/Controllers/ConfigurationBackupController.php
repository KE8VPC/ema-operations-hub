<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Audit,Auth,ConfigurationBackup,Csrf,Database,HttpException,SecretBox,Session,Url,View};
final class ConfigurationBackupController
{
 private function admin():void {Auth::requireLogin();if(!Auth::isSystemAdmin())throw new HttpException(403,'Configuration backup and restore requires a Site Administrator.');}
 public function index():void {$this->admin();$preview=null;$pending=Session::get('configuration_restore');if(is_array($pending)&&($pending['expires']??0)>time())$preview=$pending['preview'];elseif(is_array($pending))$this->discard();View::render('admin/configuration-backup',compact('preview'));}
 public function download():void {
  $this->admin();Csrf::verify();$user=Auth::user();$pass=(string)($_POST['backup_passphrase']??'');if($pass!==(string)($_POST['backup_passphrase_confirm']??''))throw new HttpException(422,'The backup passphrases do not match.');
  $backup=ConfigurationBackup::export(Database::connection(),(int)$user['organization_id'],($_POST['include_credentials']??'')==='1',($_POST['include_accounts']??'')==='1',(int)$user['id']);$file=ConfigurationBackup::seal($backup,$pass);unset($backup,$pass);
  Audit::log('configuration.backup_downloaded','settings',null,['credentials_included'=>($_POST['include_credentials']??'')==='1','accounts_included'=>($_POST['include_accounts']??'')==='1']);
  header('Content-Type: application/octet-stream');header('Content-Disposition: attachment; filename="opshub-configuration-'.date('Ymd-His').'.opshub"');header('Cache-Control: private, no-store');header('X-Content-Type-Options: nosniff');echo $file;
 }
 public function preview():void {
  $this->admin();Csrf::verify();$upload=$_FILES['configuration_backup']??[];if(($upload['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK||!is_uploaded_file((string)($upload['tmp_name']??'')))throw new HttpException(422,'Choose a valid configuration backup file.');if((int)($upload['size']??0)>ConfigurationBackup::MAX_BYTES)throw new HttpException(422,'The backup must be under 16 MiB.');
  $file=file_get_contents($upload['tmp_name']);if($file===false)throw new HttpException(422,'The uploaded file could not be read.');$backup=ConfigurationBackup::open($file,(string)($_POST['restore_passphrase']??''));$preview=ConfigurationBackup::preview(Database::connection(),$backup);$this->discard();
  $token=bin2hex(random_bytes(24));$path=$this->path($token);$protected=SecretBox::encrypt(json_encode($backup,JSON_THROW_ON_ERROR),'configuration-restore-preview');if(file_put_contents($path,$protected,LOCK_EX)===false)throw new HttpException(503,'The protected preview could not be saved.');@chmod($path,0600);
  Session::put('configuration_restore',['token'=>$token,'expires'=>time()+600,'user_id'=>(int)Auth::user()['id'],'preview'=>$preview]);unset($backup,$protected);Url::redirect('admin/configuration-backup');
 }
 public function restore():void {
  $this->admin();Csrf::verify();if((string)($_POST['confirmation']??'')!=='RESTORE')throw new HttpException(422,'Type RESTORE to apply the reviewed configuration.');$pending=Session::get('configuration_restore');if(!is_array($pending)||($pending['expires']??0)<time()||(int)($pending['user_id']??0)!==(int)Auth::user()['id']){$this->discard();throw new HttpException(409,'The restore preview expired. Upload and preview again.');}
  $path=$this->path($pending['token']);$cipher=is_file($path)?file_get_contents($path):false;if($cipher===false)throw new HttpException(409,'The restore preview is unavailable. Preview again.');$backup=json_decode(SecretBox::decrypt($cipher,'configuration-restore-preview'),true,64,JSON_THROW_ON_ERROR);$user=Auth::user();$map=ConfigurationBackup::restore(Database::connection(),$backup,(int)$user['id'],(int)$user['organization_id']);$this->discard();
  Audit::log('configuration.restored','settings',null,['agency_count'=>count($map),'background_jobs_enabled'=>false]);Session::flash('success','Configuration restored. Polling, scanning and email delivery remain off. Review transferred accounts, agency access and connections before enabling jobs.');Url::redirect('admin/configuration-backup');
 }
 public function cancel():void {$this->admin();Csrf::verify();$this->discard();Url::redirect('admin/configuration-backup');}
 private function path(string $token):string {if(!preg_match('/^[a-f0-9]{48}$/',$token))throw new HttpException(422,'Invalid preview.');$dir=ROOT_PATH.'/storage/cache';if(!is_dir($dir)&&!mkdir($dir,0700,true))throw new HttpException(503,'Create the protected storage/cache folder.');return $dir.'/configuration-preview-'.$token.'.sealed';}
 private function discard():void {$pending=Session::get('configuration_restore');Session::forget('configuration_restore');if(is_array($pending)&&preg_match('/^[a-f0-9]{48}$/',(string)($pending['token']??''))){$path=$this->path($pending['token']);if(is_file($path))unlink($path);}}
}
