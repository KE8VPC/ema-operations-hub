<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Appearance,Audit,Auth,Config,Csrf,Database,HttpException,Request,Session,Settings,Url,View};
final class AppearanceController
{
    private function scope(bool $site):?array
    {
        Auth::requireLogin();if($site&&!Auth::isSystemAdmin())throw new HttpException(403,'Only a Site Administrator can change site appearance.');
        if(!$site)Auth::requirePermission('agency_admin.manage');
        $id=$site?(int)Request::input('organization_id',0):(int)(Auth::user()['organization_id']??0);if(\App\Core\SingleAgencyMode::enabled()&&Auth::isSystemAdmin())$id=\App\Core\SingleAgencyMode::organizationId();if($id)\App\Core\SingleAgencyMode::requireOrganization($id);
        if($site&&$id===0)return null;
        $q=Database::connection()->prepare('SELECT * FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);$organization=$q->fetch();if(!$organization)throw new HttpException(403,'Choose an active agency you administer.');
        if(!\App\Core\AgencyWorkspace::canManage($id))throw new HttpException(403,'Your active agency membership does not allow appearance changes.');
        return $organization;
    }
    public function site():void{$this->index(true);}
    public function agency():void{if(\App\Core\SingleAgencyMode::enabled()&&Auth::isSystemAdmin())Url::redirect('admin/appearance');$this->index(false);}
    private function index(bool $site):void
    {
        $organization=$this->scope($site);$id=(int)($organization['id']??0);$prefix=$id?'appearance.agency.'.$id.'.':'appearance.site.';
        $values=['theme'=>Settings::get($prefix.'theme',$id?'inherit':'classic'),'layout'=>Settings::get($prefix.'layout',$id?'inherit':'sidebar'),'show_logo'=>Settings::get($prefix.'show_logo',$id?'inherit':'1'),'brand_name'=>\App\Core\SiteIdentity::legacyLabel((string)Settings::get('appearance.site.brand_name',Config::get('app.name','OPSHUB')))];
        $singleAppearance=\App\Core\SingleAgencyMode::enabled()&&Auth::isSystemAdmin();$effective=Appearance::resolve($id);if($singleAppearance){foreach(['theme','layout'] as $key)if($values[$key]==='inherit')$values[$key]=$effective[$key];if($values['show_logo']==='inherit')$values['show_logo']=Settings::get('appearance.site.show_logo','1');}$themes=Appearance::THEMES;$layouts=Appearance::LAYOUTS;$organizations=$site?Database::connection()->query('SELECT id,name FROM organizations WHERE is_active=1'.(\App\Core\SingleAgencyMode::enabled()?' AND id='.(int)\App\Core\SingleAgencyMode::organizationId():'').' ORDER BY name')->fetchAll():[];
        $action=$site?'admin/appearance':'agency-admin/appearance';$logoUrl=$id?(!empty($organization['logo_file'])?Url::to('organization-logo?id='.$id.'&v='.rawurlencode((string)$organization['logo_updated_at'])):null):(Settings::get('appearance.site.logo_file','')!==''?Url::to('appearance/logo?v='.rawurlencode((string)Settings::get('appearance.site.logo_file',''))):null);
        $customCss = $site ? Appearance::customCssSettings() : null;
        View::render('admin/appearance',compact('site','organization','values','effective','themes','layouts','organizations','action','logoUrl','singleAppearance','customCss'));
    }
    public function saveSite():void{$this->save(true);}
    public function saveAgency():void{$this->save(false);}
    private function save(bool $site):void
    {
        $organization=$this->scope($site);Csrf::verify();$id=(int)($organization['id']??0);$prefix=$id?'appearance.agency.'.$id.'.':'appearance.site.';$user=(int)Auth::user()['id'];
        $singleAppearance=\App\Core\SingleAgencyMode::enabled()&&Auth::isSystemAdmin();$theme=(string)Request::input('theme');$layout=(string)Request::input('layout');$show=(string)Request::input('show_logo');
        if(!isset(Appearance::THEMES[$theme])&&!($id&&!$singleAppearance&&$theme==='inherit'))throw new HttpException(422,'Choose one of the available styles.');
        if(!isset(Appearance::LAYOUTS[$layout])&&!($id&&!$singleAppearance&&$layout==='inherit'))throw new HttpException(422,'Choose left or top navigation.');
        if(!in_array($show,$id&&!$singleAppearance?['0','1','inherit']:['0','1'],true))throw new HttpException(422,'Choose whether to show the branding logo.');
        $brand=$id&&!$singleAppearance?'':trim((string)Request::input('brand_name'));if((!$id||$singleAppearance)&&($brand===''||mb_strlen($brand)>100))throw new HttpException(422,'Enter a site name of 1 to 100 characters.');
        $directory=ROOT_PATH.'/storage/uploads/'.($id?'organization-logos':'site-logos');$new=Appearance::uploadedLogo($_FILES['logo']??null,$directory);$old=$id?($organization['logo_file']??null):Settings::get('appearance.site.logo_file','');$pdo=Database::connection();
        try{$pdo->beginTransaction();Settings::set($prefix.'theme',$theme,$user);Settings::set($prefix.'layout',$layout,$user);Settings::set($prefix.'show_logo',$show,$user);if(!$id)Settings::set($prefix.'brand_name',$brand,$user);if($singleAppearance){Settings::set('appearance.site.brand_name',$brand,$user);Settings::set('appearance.site.theme',$theme,$user);Settings::set('appearance.site.layout',$layout,$user);Settings::set('appearance.site.show_logo',$show,$user);}
            if($new){if($id)$pdo->prepare('UPDATE organizations SET logo_file=?,logo_mime=?,logo_updated_at=NOW(),updated_at=NOW() WHERE id=?')->execute([$new['file'],$new['mime'],$id]);else Settings::set('appearance.site.logo_file',$new['file'],$user);}
            Audit::log('appearance.saved',$id?'organization':'settings',$id?:null,['theme'=>$theme,'layout'=>$layout,'show_logo'=>$show,'logo_replaced'=>$new!==null]);$pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();if($new)@unlink($directory.'/'.$new['file']);throw $error;}
        if($new&&$old&&basename((string)$old)===$old&&is_file($directory.'/'.$old))@unlink($directory.'/'.$old);
        Session::flash('success',$id?'Agency appearance saved.':'Site appearance saved. Agencies following the site default will use this style.');Url::redirect(($site?'admin/appearance':'agency-admin/appearance').($site&&$id?'?organization_id='.$id:''));
    }
    public function previewSite():void{$this->preview(true);}
    public function previewAgency():void{$this->preview(false);}

    public function saveCustomCss(): void
    {
        Auth::requireLogin();
        if (!Auth::isSystemAdmin()) {
            throw new HttpException(403, 'Only a Site Administrator can change custom CSS.');
        }
        Csrf::verify();
        $css = Request::input('custom_css');
        if (!is_string($css) || !Appearance::customCssValid($css)) {
            Session::flash('error', 'Enter up to 16,000 bytes of CSS. Resource URLs, imports, and CSS escape sequences are unsupported.');
            Url::redirect('admin/appearance#custom-css');
        }
        $enabled = trim($css) !== '' && Request::input('enabled') === '1';
        Settings::set(Appearance::CUSTOM_CSS_KEY, json_encode(['css'=>$css,'enabled'=>$enabled], JSON_THROW_ON_ERROR), (int)Auth::user()['id']);
        Audit::log('appearance.custom_css_saved', 'settings', null, ['enabled'=>$enabled,'bytes'=>strlen($css)]);
        Session::flash('success', $enabled ? 'Custom CSS saved and enabled.' : 'Custom CSS saved with styling disabled.');
        Url::redirect('admin/appearance#custom-css');
    }

    public function customStylesheet(): void
    {
        Auth::requireLogin();
        header('Content-Type: text/css; charset=UTF-8');
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: private, no-store');
        header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
        echo Appearance::activeCustomCss();
    }

    private function preview(bool $site):void
    {
        $organization=$this->scope($site);$effective=Appearance::resolve((int)($organization['id']??0));$theme=(string)Request::input('theme',$effective['theme']);$layout=(string)Request::input('layout',$effective['layout']);
        if(!isset(Appearance::THEMES[$theme])||!isset(Appearance::LAYOUTS[$layout]))throw new HttpException(422,'Choose an available preview style and layout.');
        $brand=\App\Core\SiteIdentity::legacyLabel((string)Settings::get('appearance.site.brand_name',Config::get('app.name','OPSHUB')));$pageTitle='Appearance preview';
        View::render('admin/appearance-preview',compact('theme','layout','brand','pageTitle'),'appearance-preview');
    }
    public function logo():void
    {
        Auth::requireLogin();$file=(string)Settings::get('appearance.site.logo_file','');if(!preg_match('/^[a-f0-9]{48}\.(png|jpg|webp)$/',$file))throw new HttpException(404,'Site logo not found.');
        $path=ROOT_PATH.'/storage/uploads/site-logos/'.$file;if(!is_file($path))throw new HttpException(404,'Site logo not found.');$types=['png'=>'image/png','jpg'=>'image/jpeg','webp'=>'image/webp'];
        $real=realpath($path);$root=realpath(ROOT_PATH.'/storage/uploads/site-logos');if(!$real||!$root||dirname($real)!==$root)throw new HttpException(404,'Site logo not found.');
        \App\Core\LogoImage::serve($real,$types[pathinfo($file,PATHINFO_EXTENSION)],(string)Request::input('size','report'));
    }
}
