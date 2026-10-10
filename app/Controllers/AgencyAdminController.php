<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\{Audit,Auth,Csrf,Database,HttpException,Request,Session,Url,View};

final class AgencyAdminController
{
    public function index():void
    {
        Auth::requirePermission('agency_admin.manage');$organization=$this->organization();$pdo=Database::connection();
        $counts=['maps'=>0,'documents'=>0,'connections'=>0];
        foreach(['operational_map_workspaces'=>['maps','owner_organization_id'],'help_local_procedures'=>['documents','organization_id'],'cad_provider_connections'=>['connections','organization_id']] as $table=>[$key,$organizationColumn]){try{$q=$pdo->prepare("SELECT COUNT(*) FROM $table WHERE $organizationColumn=?");$q->execute([(int)$organization['id']]);$counts[$key]=(int)$q->fetchColumn();}catch(\Throwable){}}
        $q=$pdo->prepare("SELECT external_entity_id,enrollment_status,reporting_enabled FROM reporting_system_entities WHERE organization_id=? AND reporting_system='neris'");$q->execute([(int)$organization['id']]);$nerisIdentity=$q->fetch()?:null;
        $nerisModuleEnabled=isset(\App\Core\ModuleRegistry::available()['neris-reporting']);$epcrModuleEnabled=isset(\App\Core\ModuleRegistry::available()['epcr']);
        $q=$pdo->prepare("SELECT state_reporting_id FROM reporting_system_entities WHERE organization_id=? AND reporting_system='epcr'");$q->execute([(int)$organization['id']]);$epcrAgencyId=(string)($q->fetchColumn()?:'');
        View::render('admin/agency-administration',compact('organization','counts','nerisIdentity','nerisModuleEnabled','epcrModuleEnabled','epcrAgencyId'));
    }
    public function suggestions():void
    {
        Auth::requirePermission('agency_admin.manage');Auth::requirePermission('neris_reports.view');\App\Core\ModuleRegistry::requireActive('neris-reporting');$organization=$this->organization();$pdo=Database::connection();$suggestionsAvailable=\App\Core\NerisTypeSuggestions::available($pdo);$nerisSuggestions=[];$localTypes=[];
        if($suggestionsAvailable){$q=$pdo->prepare('SELECT m.*,t.name local_type_name,t.is_active FROM neris_type_suggestions m JOIN incident_types t ON t.id=m.local_type_id WHERE m.organization_id=? ORDER BY t.name');$q->execute([(int)$organization['id']]);$nerisSuggestions=$q->fetchAll();$localTypes=$pdo->query('SELECT id,name FROM incident_types WHERE is_active=1 ORDER BY sort_order,name')->fetchAll();}
        View::renderModule('neris-reporting','suggestions',compact('organization','suggestionsAvailable','nerisSuggestions','localTypes'));
    }
    public function save():void
    {
        Auth::requirePermission('agency_admin.manage');Csrf::verify();$organization=$this->organization();
        if(Request::input('action')==='save-neris-suggestion'){
            if(!isset(\App\Core\ModuleRegistry::available()['neris-reporting']))throw new HttpException(404,'NERIS Reporting is disabled.');
            \App\Core\NerisTypeSuggestions::save(Database::connection(),(int)$organization['id'],(int)Auth::user()['id'],(int)Request::input('local_type_id'),trim((string)Request::input('neris_suggested_type')));
            Session::flash('success','Reporting suggestion saved. Existing incidents and dispatch settings are unchanged.');Url::redirect('neris-reports/suggestions');
        }
        if(Request::input('action')==='save-epcr-identity'){
            \App\Core\ModuleRegistry::requireActive('epcr');\App\Core\AgencyModules::requireForUser('epcr');$id=trim((string)Request::input('epcr_agency_id',''));if(mb_strlen($id)>100||preg_match('/[\x00-\x1F\x7F]/u',$id))throw new HttpException(422,'Enter an ePCR agency ID up to 100 characters, without control characters.');
            $user=(int)Auth::user()['id'];Database::connection()->prepare("INSERT INTO reporting_system_entities(organization_id,reporting_system,state_reporting_id,created_by,updated_by,created_at,updated_at) VALUES(?,'epcr',?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE state_reporting_id=VALUES(state_reporting_id),updated_by=VALUES(updated_by),updated_at=NOW()")->execute([(int)$organization['id'],$id?:null,$user,$user]);
            Audit::log('agency.epcr_identity_saved','organization',(int)$organization['id']);Session::flash('success','ePCR agency identifier saved locally. No information was sent to an ePCR provider.');Url::redirect('agency-admin');
        }
        if(Request::input('action')==='save-reporting-identity'){
            if(!isset(\App\Core\ModuleRegistry::available()['neris-reporting']))throw new HttpException(404,'NERIS Reporting is disabled.');
            \App\Core\NerisAgencyIdentity::save(Database::connection(),$organization,(int)Auth::user()['id'],Request::post());
            Session::flash('success','Agency reporting identifiers saved. No information was sent to NERIS.');Url::redirect('agency-admin');
        }
        $abbreviation=trim((string)Request::input('abbreviation'));$contact=trim((string)Request::input('contact_name'));$phone=trim((string)Request::input('non_emergency_phone'));$dispatch=trim((string)Request::input('dispatch_phone'));$email=trim((string)Request::input('contact_email'));$website=trim((string)Request::input('website'));$mailing=trim((string)Request::input('mailing_address'));$physical=trim((string)Request::input('physical_address'));$county=trim((string)Request::input('county'));$state=trim((string)Request::input('state'));
        if(mb_strlen($abbreviation)>40||mb_strlen($contact)>150||mb_strlen($phone)>50||mb_strlen($dispatch)>50||mb_strlen($email)>190||mb_strlen($website)>255||mb_strlen($mailing)>500||mb_strlen($physical)>500||mb_strlen($county)>100||mb_strlen($state)>40)throw new HttpException(422,'Keep agency details within the displayed field limits.');if($email!==''&&!filter_var($email,FILTER_VALIDATE_EMAIL))throw new HttpException(422,'Enter a valid agency contact email.');if($website!==''&&!filter_var($website,FILTER_VALIDATE_URL))throw new HttpException(422,'Enter a complete website URL, including https://.');
        Database::connection()->prepare('UPDATE organizations SET abbreviation=?,contact_name=?,non_emergency_phone=?,dispatch_phone=?,contact_email=?,website=?,mailing_address=?,physical_address=?,county=?,state=?,allow_shared_dispatch_incident_creation=?,updated_at=NOW() WHERE id=?')->execute([$abbreviation?:null,$contact?:null,$phone?:null,$dispatch?:null,$email?:null,$website?:null,$mailing?:null,$physical?:null,$county?:null,$state?:null,Request::input('allow_shared_dispatch_incident_creation')==='1'?1:0,(int)$organization['id']]);
        Audit::log('agency_administration.profile_saved','organization',(int)$organization['id']);Session::flash('success','Agency details saved.');Url::redirect('agency-admin');
    }
    private function organization():array
    {
        $user=Auth::user();$id=(int)($user['organization_id']??0);$q=Database::connection()->prepare('SELECT * FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);$organization=$q->fetch();if(!$organization)throw new HttpException(403,'Your account does not have an active owning agency.');if(!Auth::isSystemAdmin()){$membership=Database::connection()->prepare('SELECT 1 FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1 AND can_manage_users=1');$membership->execute([(int)$user['id'],$id]);if(!$membership->fetchColumn())throw new HttpException(403,'Your active agency membership does not permit agency administration.');}return $organization;
    }
}
