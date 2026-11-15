<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Audit;use App\Core\Auth;use App\Core\Config;use App\Core\Csrf;use App\Core\Migrations;use App\Core\Request;use App\Core\SafeHtml;use App\Core\Session;use App\Core\Settings;use App\Core\Url;use App\Core\View;
final class SettingsController
{
 public function index():void
 {
  Auth::requireLogin();
  $items=\App\Core\ModuleRegistry::navigation();
  $items=array_values(array_filter($items,static fn(array $item):bool=>str_starts_with('/'.ltrim($item['url'],'/'),'/admin/')||str_starts_with('/'.ltrim($item['url'],'/'),'/agency-admin/')));
  $items[]=[
   'module_id'=>'river-gauges',
   'permission'=>'river_gauges.manage',
   'label'=>'River gauge alert levels',
   'url'=>'agency-admin/weather/river-gauges/configuration',
  ];
  $groups=\App\Core\AdministrationNavigation::groups($items);
  if(!$groups)throw new \App\Core\HttpException(403,'You do not have access to installation settings.');
  View::render('admin/settings',compact('groups'));
 }

 public function footer():void{Auth::requirePermission('settings.footer');$values=['organization'=>\App\Core\SiteIdentity::legacyLabel((string)Settings::get('footer.organization','')),'copyright'=>Settings::get('footer.copyright','© {year}'),'credit'=>\App\Core\SiteIdentity::legacyLabel((string)Settings::get('footer.credit','')),'show_version'=>Settings::get('footer.show_version','1')];View::render('admin/footer-settings',compact('values'));}
 public function saveFooter():void{Auth::requirePermission('settings.footer');Csrf::verify();$organization=trim((string)Request::input('organization'));$copyright=trim((string)Request::input('copyright'));$credit=trim((string)Request::input('credit'));if(!$organization||mb_strlen($organization)>190||mb_strlen($copyright)>500||mb_strlen($credit)>500){Session::flash('error','Enter a valid organization and keep footer fields within their limits.');Url::redirect('admin/footer-settings');}$copyright=SafeHtml::footer($copyright);$credit=SafeHtml::footer($credit);foreach(['organization'=>$organization,'copyright'=>$copyright,'credit'=>$credit,'show_version'=>Request::input('show_version')?'1':'0'] as $key=>$value)Settings::set('footer.'.$key,$value,(int)Auth::user()['id']);Audit::log('settings.footer_updated','settings',null,['limited_html'=>true]);Session::flash('success','Footer settings saved.');Url::redirect('admin/footer-settings');}

 public function publicHome():void
 {
  Auth::requirePermission('settings.public_home');
  $keys=['enabled','organization_id','show_logo','eyebrow','title','introduction','notice_title','notice_text','contact_phone','contact_email','contact_website','preparedness_url','show_eoc','eoc_level','eoc_summary','eoc_color','eoc_verified_at','show_weather','weather_location','weather_summary','weather_updated_at'];
  $values=[];foreach($keys as $key)$values[$key]=Settings::get('public_home.'.$key,$this->publicHomeDefaults()[$key]);$values['title']=\App\Core\SiteIdentity::legacyLabel((string)$values['title']);
  $organizations=\App\Core\Database::connection()->query('SELECT id,name,logo_file FROM organizations WHERE is_active=1'.(\App\Core\SingleAgencyMode::enabled()?' AND id='.(int)\App\Core\SingleAgencyMode::organizationId():'').' ORDER BY name')->fetchAll();
  View::render('admin/public-home',compact('values','organizations'));
 }

 public function savePublicHome():void
 {
  Auth::requirePermission('settings.public_home');Csrf::verify();
  $values=[
   'enabled'=>Request::input('enabled')?'1':'0','organization_id'=>(string)((int)Request::input('organization_id')),'show_logo'=>Request::input('show_logo')?'1':'0','show_eoc'=>Request::input('show_eoc')?'1':'0','show_weather'=>Request::input('show_weather')?'1':'0',
   'eyebrow'=>trim((string)Request::input('eyebrow')),'title'=>trim((string)Request::input('title')),'introduction'=>trim((string)Request::input('introduction')),
   'notice_title'=>trim((string)Request::input('notice_title')),'notice_text'=>trim((string)Request::input('notice_text')),
   'contact_phone'=>trim((string)Request::input('contact_phone')),'contact_email'=>trim((string)Request::input('contact_email')),
   'contact_website'=>trim((string)Request::input('contact_website')),'preparedness_url'=>trim((string)Request::input('preparedness_url')),
   'eoc_level'=>trim((string)Request::input('eoc_level')),'eoc_summary'=>trim((string)Request::input('eoc_summary')),'eoc_color'=>trim((string)Request::input('eoc_color')),
   'eoc_verified_at'=>trim((string)Request::input('eoc_verified_at')),'weather_location'=>trim((string)Request::input('weather_location')),
   'weather_summary'=>trim((string)Request::input('weather_summary')),'weather_updated_at'=>trim((string)Request::input('weather_updated_at')),
  ];
  foreach(['eyebrow'=>100,'title'=>190,'introduction'=>2000,'notice_title'=>190,'notice_text'=>5000,'contact_phone'=>60,'contact_email'=>190,'contact_website'=>1000,'preparedness_url'=>1000,'eoc_level'=>100,'eoc_summary'=>2000,'weather_location'=>190,'weather_summary'=>2000] as $key=>$limit)if(mb_strlen($values[$key])>$limit)$this->publicHomeFail('One or more public fields exceed their allowed length.');
  if($values['title']===''||$values['introduction']==='')$this->publicHomeFail('Enter a public page title and introduction.');
  if($values['contact_email']!==''&&!filter_var($values['contact_email'],FILTER_VALIDATE_EMAIL))$this->publicHomeFail('Enter a valid public contact email address.');
  foreach(['contact_website','preparedness_url'] as $key)if($values[$key]!==''&&!$this->publicUrl($values[$key]))$this->publicHomeFail('Public links must use a valid HTTP or HTTPS address.');
  if(!preg_match('/^#[0-9A-Fa-f]{6}$/',$values['eoc_color']))$this->publicHomeFail('Select a valid EOC status color.');
  if(\App\Core\SingleAgencyMode::enabled())$values['organization_id']=(string)\App\Core\SingleAgencyMode::organizationId();
  if((int)$values['organization_id']){$stmt=\App\Core\Database::connection()->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$stmt->execute([(int)$values['organization_id']]);if(!$stmt->fetchColumn())$this->publicHomeFail('Select a valid active organization for public branding.');}
  if($values['show_logo']==='1'&&!(int)$values['organization_id'])$this->publicHomeFail('Select a public organization before displaying its logo.');
  foreach(['eoc_verified_at','weather_updated_at'] as $key)if($values[$key]!==''&&!$this->validLocalDateTime($values[$key]))$this->publicHomeFail('Enter valid status and weather update times.');
  $userId=(int)Auth::user()['id'];foreach($values as $key=>$value)Settings::set('public_home.'.$key,$value,$userId);
  Audit::log('settings.public_home_updated','settings',null,['enabled'=>$values['enabled']==='1','show_eoc'=>$values['show_eoc']==='1','show_weather'=>$values['show_weather']==='1']);
  Session::flash('success','Public home page settings saved.');Url::redirect('admin/public-home');
 }

 private function publicHomeDefaults():array{return ['enabled'=>'1','organization_id'=>'','show_logo'=>'0','eyebrow'=>'Emergency Management','title'=>(string)Config::get('app.name','OPSHUB'),'introduction'=>'Preparedness information, emergency contacts, and current public operational status.','notice_title'=>'','notice_text'=>'','contact_phone'=>'','contact_email'=>'','contact_website'=>'','preparedness_url'=>'','show_eoc'=>'0','eoc_level'=>'Normal Operations','eoc_summary'=>'','eoc_color'=>'#198754','eoc_verified_at'=>'','show_weather'=>'0','weather_location'=>'','weather_summary'=>'','weather_updated_at'=>''];}
 private function publicUrl(string $value):bool{$url=filter_var($value,FILTER_VALIDATE_URL);if(!$url)return false;$scheme=strtolower((string)parse_url($value,PHP_URL_SCHEME));return in_array($scheme,['http','https'],true);}
 private function validLocalDateTime(string $value):bool{$date=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$value);return $date&&$date->format('Y-m-d\TH:i')===$value;}
 private function publicHomeFail(string $message):never{Session::flash('error',$message);Url::redirect('admin/public-home');}
}
