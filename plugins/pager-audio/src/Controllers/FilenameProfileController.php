<?php
declare(strict_types=1);
namespace Plugins\PagerAudio\Controllers;
use App\Core\{Auth,Audit,Csrf,Config,Database,HttpException,Request,Settings,Session,Url,View};
use Plugins\PagerAudio\FilenameProfiles;
final class FilenameProfileController
{
    private function authorize():void{Auth::requirePermission('pager_audio.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Filename profiles require a System Administrator.');}
    public function index():void{$this->authorize();$this->render(FilenameProfiles::load());}
    public function submit():void
    {
        $this->authorize();Csrf::verify();$sample=Request::input('sample','');if(!is_string($sample)||strlen($sample)>255)throw new HttpException(422,'Sample filename must be at most 255 characters.');
        $action=Request::input('action');if(!in_array($action,['preview','save'],true))throw new HttpException(422,'Invalid profile action.');
        try{$profiles=FilenameProfiles::validate(Request::input('profiles',[]));}
        catch(\InvalidArgumentException $e){throw new HttpException(422,$e->getMessage());}
        $preview=null;$rules=[];
        if($sample!==''){
            $settings=Database::connection()->query('SELECT source_timezone FROM pager_audio_settings WHERE id=1')->fetch();
            $appZone=(string)Config::get('app.timezone','America/New_York');
            $preview=FilenameProfiles::evaluate($sample,$profiles,(string)(($settings['source_timezone']??'')?:$appZone),$appZone);
            if($preview['parsed']){$all=Database::connection()->query('SELECT r.*,o.name organization_name FROM pager_mp3_rules r LEFT JOIN organizations o ON o.id=r.organization_id WHERE r.is_active=1')->fetchAll();$rules=FilenameProfiles::matchingRules($preview['parsed']['agency_key'],$all);}
        }
        if($action==='preview'){$this->render($profiles,$sample,$preview,$rules);return;}
        if($preview&&$preview['status']==='ambiguous')throw new HttpException(422,'The sample matches multiple enabled profiles. Resolve the overlap before saving.');
        Settings::set(FilenameProfiles::KEY,json_encode($profiles,JSON_THROW_ON_ERROR|JSON_UNESCAPED_SLASHES),(int)Auth::user()['id']);
        Audit::log('pager_audio.filename_profiles_updated','pager_audio_settings',1,['profiles'=>array_column($profiles,'name'),'enabled'=>count(array_filter($profiles,static fn($p)=>$p['enabled']))]);
        Session::flash('success','Filename profiles saved. Previously imported recordings are not reprocessed.');Url::redirect('admin/pager-audio/filename-profiles');
    }
    private function render(array $profiles,string $sample='',?array $preview=null,array $rules=[]):void{View::renderModule('pager-audio','filename-profiles',compact('profiles','sample','preview','rules'));}
}
