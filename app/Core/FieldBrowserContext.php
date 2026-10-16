<?php
declare(strict_types=1);
namespace App\Core;
final class FieldBrowserContext
{
 public static function current():array
 {
  $user=Auth::user();$id=(int)($user['id']??0);$agency=(int)($user['organization_id']??0);
  $site=hash('sha256',(string)Config::get('app.base_path',''));
  return ['key'=>'opshub-field-context:'.$site,'scope'=>$id>0&&$agency>0?hash('sha256',(string)Config::get('app.key','').'|'.$site.'|'.$id.'|'.$agency):null,'user_id'=>$id,'organization_id'=>$agency,'stamp'=>(int)floor(microtime(true)*1000000),'worker'=>Url::to('field-assessment')];
 }
}
