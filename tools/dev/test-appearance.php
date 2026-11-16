<?php
declare(strict_types=1);
namespace App\Core {
 class SingleAgencyMode {public static bool $single=false;public static function enabled():bool{return self::$single;}public static function organizationId():int{return 2;}public static function requireOrganization(int $id):void{if(self::$single&&$id!==2)throw new HttpException(404,'Wrong agency');}}
 class AgencyWorkspace {public static function canManage(int $id):bool{if(Auth::$admin)return true;$q=Database::connection()->prepare('SELECT can_manage_users FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1');$q->execute([Auth::$user['id'],$id]);return (bool)$q->fetchColumn();}}
 class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 class Auth {public static bool $admin=false;public static bool $manage=true;public static array $user=['id'=>10,'organization_id'=>2];public static function user():array{return self::$user;}public static function isSystemAdmin():bool{return self::$admin;}public static function requireLogin():void{}public static function requirePermission(string $p):void{if(!self::$manage)throw new HttpException(403,'Denied');}}
 class Config {public static function get(string $k,mixed $default=null):mixed{return $k==='app.name'?'Operations Hub':$default;}}
 class Settings {public static array $values=[];public static function get(string $k,mixed $default=null):mixed{return self::$values[$k]??$default;}public static function set(string $k,string $v,?int $id):void{self::$values[$k]=$v;}}
 class Request {public static array $input=[];public static function input(string $k,mixed $default=null):mixed{return self::$input[$k]??$default;}}
 class Csrf {public static bool $valid=true;public static function verify():void{if(!self::$valid)throw new HttpException(419,'CSRF');}}
 class Session {public static function flash(...$args):void{}}
 class Redirect extends \RuntimeException{}
 class Url {public static function to(string $p):string{return '/EOCHUB/'.$p;}public static function redirect(string $p):never{throw new Redirect($p);}}
 class Audit {public static function log(...$args):void{}}
 class View {public static array $data=[];public static function render(string $v,array $data=[],string $layout='app'):void{self::$data=$data;}}
 class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
}
namespace {
 define('ROOT_PATH',dirname(__DIR__,2));
 require __DIR__.'/../../app/Core/SiteIdentity.php';require __DIR__.'/../../app/Core/Appearance.php';require __DIR__.'/../../app/Controllers/AppearanceController.php';
 use App\Core\{Appearance,Auth,Database,HttpException,Request,Settings,View,Redirect};use App\Controllers\AppearanceController;
 $count=0;function check(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);$count++;}
 function denied(callable $f,int $status):void{try{$f();}catch(HttpException $e){check($e->status===$status,'Expected access denial');return;}throw new RuntimeException('Missing access guard');}
 Database::$pdo=new \Pdo\Sqlite('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo->createFunction('NOW',fn()=>date('Y-m-d H:i:s'));
 Database::$pdo->exec('CREATE TABLE organizations(id INTEGER PRIMARY KEY,name TEXT,is_active INTEGER,logo_file TEXT,logo_mime TEXT,logo_updated_at TEXT,updated_at TEXT);CREATE TABLE user_organizations(user_id INTEGER,organization_id INTEGER,is_active INTEGER,can_manage_users INTEGER)');
 Database::$pdo->exec("INSERT INTO organizations(id,name,is_active) VALUES(2,'Agency A',1),(3,'Agency B',1);INSERT INTO user_organizations VALUES(10,2,1,1)");$controller=new AppearanceController();
 denied(fn()=>$controller->site(),403);denied(fn()=>$controller->saveSite(),403);
 Request::$input=['organization_id'=>3];$controller->agency();check(View::$data['organization']['id']===2,'Agency endpoint ignores foreign organization ID');
 Database::$pdo->exec('UPDATE user_organizations SET can_manage_users=0');denied(fn()=>$controller->agency(),403);Database::$pdo->exec('UPDATE user_organizations SET can_manage_users=1');
 Request::$input=['theme'=>'../../bad','layout'=>'sidebar','show_logo'=>'1'];denied(fn()=>$controller->saveAgency(),422);check(Settings::$values===[],'Invalid selection did not save settings');
 Request::$input=['theme'=>'slate','layout'=>'top','show_logo'=>'0','organization_id'=>3];try{$controller->saveAgency();}catch(Redirect){}
 check(Settings::$values['appearance.agency.2.theme']==='slate'&&!isset(Settings::$values['appearance.agency.3.theme']),'Agency write scoped to own organization');
 check(Appearance::resolve(2)===['theme'=>'slate','layout'=>'top'],'Agency overrides applied');
 Settings::$values['appearance.site.theme']='field';Settings::$values['appearance.site.layout']='sidebar';Settings::$values['appearance.agency.2.theme']='inherit';check(Appearance::resolve(2)===['theme'=>'field','layout'=>'top'],'Theme inheritance independent from layout');
 Settings::$values['appearance.agency.2.theme']='bad';check(Appearance::resolve(2)['theme']==='field','Invalid stored theme falls back to site');
 Request::$input=['theme'=>'unknown'];denied(fn()=>$controller->previewAgency(),422);
 Auth::$manage=false;denied(fn()=>$controller->agency(),403);Auth::$manage=true;
 Auth::$admin=true;Request::$input=['organization_id'=>3,'theme'=>'contrast','layout'=>'sidebar','show_logo'=>'1'];try{$controller->saveSite();}catch(Redirect){}check(Settings::$values['appearance.agency.3.theme']==='contrast','Site Administrator can assist agency');
 Request::$input=['organization_id'=>0,'theme'=>'slate','layout'=>'top','show_logo'=>'1','brand_name'=>'Ops Hub'];try{$controller->saveSite();}catch(Redirect){}
 Settings::$values['appearance.agency.2.theme']='contrast';
 check(Appearance::current()['theme']==='contrast'&&Appearance::current()['brand_name']==='Ops Hub','Site Administrator follows primary agency override');
 Settings::$values['appearance.agency.2.theme']='inherit';check(Appearance::current()['theme']==='slate','Site Administrator inherits site default when agency follows it');
 Auth::$user['organization_id']=0;check(Appearance::current()['theme']==='slate','Account without primary agency follows site default');Auth::$user['organization_id']=2;
 Auth::$admin=false;Settings::$values['appearance.site.logo_file']=str_repeat('a',48).'.png';Settings::$values['appearance.agency.2.show_logo']='0';check(Appearance::current()['logo_url']===null,'Agency hide-logo option honored');
 App\Core\Csrf::$valid=false;denied(fn()=>$controller->saveAgency(),419);
 foreach(['midnight','indigo','crimson'] as $theme){Request::$input=['theme'=>$theme,'layout'=>'top','show_logo'=>'inherit'];App\Core\Csrf::$valid=true;try{$controller->saveAgency();}catch(Redirect){}check(Appearance::current()['theme']===$theme,'New theme saves and applies: '.$theme);Request::$input=['theme'=>$theme,'layout'=>'sidebar'];$controller->previewAgency();check(View::$data['theme']===$theme,'New theme preview: '.$theme);}
 App\Core\SingleAgencyMode::$single=true;Auth::$admin=true;Request::$input=['organization_id'=>3,'theme'=>'contrast','layout'=>'sidebar','show_logo'=>'1','brand_name'=>'Unified Hub'];try{$controller->saveSite();}catch(Redirect){}
 check(Settings::$values['appearance.site.theme']==='contrast'&&Settings::$values['appearance.agency.2.theme']==='contrast','Solo appearance saves one effective style for public and agency pages');
 check(Settings::$values['appearance.site.brand_name']==='Unified Hub','Solo appearance saves installation name');
 try{$controller->agency();throw new RuntimeException('Missing solo canonical redirect');}catch(Redirect $e){check($e->getMessage()==='admin/appearance','Solo root uses one appearance page');}
 $css = "@media (max-width: 768px) { .card { border-radius: 4px; } }\n.navbar { background: #1c3858; }";
 Request::$input=['custom_css'=>$css,'enabled'=>'1'];Auth::$admin=false;
 denied(fn()=>$controller->saveCustomCss(),403);
 $controller->agency();check(View::$data['customCss']===null,'Agency appearance does not show custom CSS');
 Auth::$admin=true;App\Core\Csrf::$valid=false;
 denied(fn()=>$controller->saveCustomCss(),419);
 App\Core\Csrf::$valid=true;
 try{$controller->saveCustomCss();}catch(Redirect $e){check($e->getMessage()==='admin/appearance#custom-css','Return to the CSS editor');}
 check(Appearance::activeCustomCss()===$css,'Site Administrator can enable CSS');
 $controller->site();check(View::$data['customCss']===['css'=>$css,'enabled'=>true],'Editor shows saved CSS');
 foreach ([
     '@import "https://example.invalid/site.css";',
     '.card { background: u/**/rl(https://example.invalid/image); }',
     '.card { background: -webkit-image-set("https://example.invalid/image" 1x); }',
     '@font-face { src: local("Some font"); }',
     '.card { background: u\\72l(https://example.invalid/image); }',
     str_repeat(' ',Appearance::CUSTOM_CSS_MAX_BYTES+1),
 ] as $invalidCss) {
     Request::$input=['custom_css'=>$invalidCss,'enabled'=>'1'];
     try{$controller->saveCustomCss();}catch(Redirect){}
     check(Appearance::activeCustomCss()===$css,'Invalid submission preserves saved CSS');
 }
 Request::$input=['custom_css'=>$css];
 try{$controller->saveCustomCss();}catch(Redirect){}
 check(Appearance::activeCustomCss()===''&&Appearance::customCssSettings()['css']===$css,'Disable preserves the draft');
 Request::$input=['custom_css'=>'','enabled'=>'1'];
 try{$controller->saveCustomCss();}catch(Redirect){}
 check(Appearance::customCssSettings()===['css'=>'','enabled'=>false],'Clearing CSS also disables it');
 Settings::$values[Appearance::CUSTOM_CSS_KEY]=json_encode(['css'=>'@import "https://example.invalid/";','enabled'=>true]);
 check(Appearance::activeCustomCss()==='','Invalid restored CSS is ignored');
 echo "$count appearance scope, inheritance and validation checks passed.\n";
}
