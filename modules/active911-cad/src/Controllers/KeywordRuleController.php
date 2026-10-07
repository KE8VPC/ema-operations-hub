<?php
declare(strict_types=1);
namespace Modules\Active911Cad\Controllers;
use App\Core\{Auth,Audit,Csrf,Database,HttpException,Request,Session,Url,View};
use Modules\Active911Cad\{EventScope,KeywordClassifier};

final class KeywordRuleController
{
    private function text(string $key,string $default=''):string
    {
        $v=Request::input($key,$default);if(!is_string($v)||!mb_check_encoding($v,'UTF-8'))throw new HttpException(422,'Enter a valid form value.');return trim($v);
    }
    private function number(string $key,int $default=0):int
    {
        $v=$this->text($key,(string)$default);if(!ctype_digit($v)||strlen($v)>10)throw new HttpException(422,'Choose a valid number.');return (int)$v;
    }
    private function organization():?array
    {
        $pdo=Database::connection();$id=$this->number('organization_id');
        if(Auth::isSystemAdmin()){Auth::requirePermission('active911.manage');if(!$id)return null;}
        else{
            Auth::requirePermission('agency_admin.manage');$user=Auth::user();$own=(int)($user['organization_id']??0);
            if(!$own||($id&&$id!==$own))throw new HttpException(403,'Keyword rules can be managed only for your own agency.');$id=$own;
            $q=$pdo->prepare('SELECT 1 FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1 AND can_manage_users=1');$q->execute([(int)$user['id'],$id]);if(!$q->fetchColumn())throw new HttpException(403,'Your active agency membership does not permit agency administration.');
        }
        $q=$pdo->prepare('SELECT id,name FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);$organization=$q->fetch();if(!$organization)throw new HttpException(404,'Active agency not found.');return $organization;
    }
    private function requireReady():void{if(!KeywordClassifier::ready())throw new HttpException(409,'Apply Active911 module migration 014_keyword_classification.sql before saving or testing keyword rules.');}
    public function index():void{$organization=$this->organization();$this->render($organization);}
    private function render(?array $organization,?array $preview=null,?array $testedCall=null):void
    {
        $pdo=Database::connection();$ready=KeywordClassifier::ready();$organizations=Auth::isSystemAdmin()?$pdo->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll():[];
        $rules=$organization?KeywordClassifier::rules((int)$organization['id']):[];$types=$pdo->query('SELECT id,name FROM incident_types WHERE is_active=1 ORDER BY sort_order,name')->fetchAll();$editing=null;$id=$this->number('edit_id');
        if($id){foreach($rules as $rule)if((int)$rule['id']===$id)$editing=$rule;if(!$editing)throw new HttpException(404,'Keyword rule not found for this agency.');}
        $calls=[];if($organization&&Auth::can('active911.view')){[$scope,$args]=EventScope::sql('e');$q=$pdo->prepare("SELECT e.id,e.provider_event_id,e.event_type,e.address,e.city,e.dispatched_at FROM cad_events e WHERE e.organization_id=? AND $scope ORDER BY COALESCE(e.dispatched_at,e.last_seen_at) DESC,e.id DESC LIMIT 100");$q->execute([(int)$organization['id'],...$args]);$calls=$q->fetchAll();}
        View::renderModule('active911-cad','keyword-rules',compact('organization','organizations','rules','types','editing','ready','calls','preview','testedCall'));
    }
    private function phrases(string $key,bool $required):array
    {
        $text=$this->text($key);if(mb_strlen($text)>5000)throw new HttpException(422,'Use up to 30 short phrases per box.');$phrases=[];$seen=[];
        foreach(preg_split('/\R/u',$text)?:[] as $line){$line=trim($line);if($line==='')continue;$normalized=KeywordClassifier::normalize($line);if($normalized===''||mb_strlen($line)>120)throw new HttpException(422,'Each phrase must contain a word or number and be no more than 120 characters.');if(isset($seen[$normalized]))continue;$seen[$normalized]=true;$phrases[]=$line;}
        if(count($phrases)>30||($required&&!$phrases))throw new HttpException(422,'Enter 1 to 30 matching phrases, one per line. Exclusions may be empty.');return $phrases;
    }
    public function save():void
    {
        $organization=$this->organization();Csrf::verify();$this->requireReady();if(!$organization)throw new HttpException(422,'Choose the agency first.');$id=$this->number('id');$name=$this->text('name');$field=$this->text('search_field');$mode=$this->text('action_mode');$priority=$this->number('priority',100);$type=$this->number('incident_type_id');$enabled=$this->text('is_active')==='1';
        if($name===''||mb_strlen($name)>190||!in_array($field,['details','call_type','both'],true)||!in_array($mode,['suggestion','automatic'],true)||$priority>9999)throw new HttpException(422,'Enter a rule name, search choice, action, and order from 0 to 9999.');$matches=$this->phrases('match_phrases',true);$excludes=$this->phrases('exclude_phrases',false);
        $pdo=Database::connection();$q=$pdo->prepare('SELECT id FROM incident_types WHERE id=? AND is_active=1');$q->execute([$type]);if(!$q->fetchColumn())throw new HttpException(422,'Choose an active incident type.');
        $pdo->beginTransaction();try{
            $lock=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1 FOR UPDATE');$lock->execute([$organization['id']]);if(!$lock->fetchColumn())throw new HttpException(409,'This agency is no longer active.');
            $args=[$name,json_encode($matches,JSON_THROW_ON_ERROR),json_encode($excludes,JSON_THROW_ON_ERROR),$field,$type,$mode,$priority,$enabled?1:0,Auth::user()['id']];
            if($id){$q=$pdo->prepare('SELECT id FROM cad_keyword_rules WHERE id=? AND organization_id=? FOR UPDATE');$q->execute([$id,$organization['id']]);if(!$q->fetchColumn())throw new HttpException(404,'Keyword rule not found for this agency.');$pdo->prepare('UPDATE cad_keyword_rules SET name=?,match_phrases_json=?,exclude_phrases_json=?,search_field=?,incident_type_id=?,action_mode=?,priority=?,is_active=?,updated_by=?,updated_at=NOW() WHERE id=? AND organization_id=?')->execute([...$args,$id,$organization['id']]);}
            else{$q=$pdo->prepare('SELECT COUNT(*) FROM cad_keyword_rules WHERE organization_id=?');$q->execute([$organization['id']]);if((int)$q->fetchColumn()>=200)throw new HttpException(422,'This agency already has 200 rules. Remove unused rules first.');$pdo->prepare('INSERT INTO cad_keyword_rules(name,match_phrases_json,exclude_phrases_json,search_field,incident_type_id,action_mode,priority,is_active,updated_by,organization_id,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([...$args,$organization['id']]);$id=(int)$pdo->lastInsertId();}
            $pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
        Audit::log('active911.keyword_rule_saved','cad_keyword_rule',$id,['organization_id'=>(int)$organization['id'],'mode'=>$mode,'priority'=>$priority,'enabled'=>$enabled]);Session::flash('success','Keyword rule saved. Test it against a saved call before using automatic classification.');Url::redirect('cad-intake/keyword-rules?organization_id='.$organization['id']);
    }
    public function delete():void
    {
        $organization=$this->organization();Csrf::verify();$this->requireReady();if(!$organization)throw new HttpException(422,'Choose the agency first.');$id=$this->number('id');$q=Database::connection()->prepare('DELETE FROM cad_keyword_rules WHERE id=? AND organization_id=?');$q->execute([$id,$organization['id']]);if($q->rowCount()!==1)throw new HttpException(404,'Keyword rule not found for this agency.');Audit::log('active911.keyword_rule_deleted','cad_keyword_rule',$id,['organization_id'=>(int)$organization['id']]);Session::flash('success','Rule deleted. Existing incidents and their classification explanations are retained.');Url::redirect('cad-intake/keyword-rules?organization_id='.$organization['id']);
    }
    public function preview():void
    {
        $organization=$this->organization();Auth::requirePermission('active911.view');Csrf::verify();$this->requireReady();if(!$organization)throw new HttpException(422,'Choose the agency first.');$id=$this->number('event_id');$pdo=Database::connection();[$scope,$args]=EventScope::sql('e');$q=$pdo->prepare("SELECT e.* FROM cad_events e WHERE e.id=? AND e.organization_id=? AND $scope");$q->execute([$id,$organization['id'],...$args]);$event=$q->fetch();if(!$event)throw new HttpException(404,'Saved call not found for this agency.');
        $q=$pdo->prepare('SELECT r.default_incident_type_id FROM cad_event_routing_decisions d JOIN cad_connection_routes r ON r.id=d.matched_route_id WHERE d.cad_event_id=? AND d.organization_id=? AND r.organization_id=? AND r.is_active=1 ORDER BY d.id DESC LIMIT 1');$q->execute([$id,$organization['id'],$organization['id']]);$routeType=(int)$q->fetchColumn();$preview=KeywordClassifier::automaticType($pdo,(int)$organization['id'],$event,$routeType);$this->render($organization,$preview,$event);
    }
}
