<?php
declare(strict_types=1);

namespace App\Core {
    final class EocFixtureRedirect extends \RuntimeException {}
    final class Url {
        public static function to(string $path):string{return '/opshub/'.$path;}
        public static function redirect(string $path):never{throw new EocFixtureRedirect($path);}
    }
}

namespace {
    use App\Core\{Auth,Config,Csrf,Database,EocFixtureRedirect,HttpException,ModuleRegistry,Session,Settings,SingleAgencyMode};
    use Modules\EocCoordination\Controllers\{EocController,EocReportController,EocStatusController,SitrepController};

    if(PHP_SAPI!=='cli'||!isset($argv[1]))throw new RuntimeException('Supply a disposable staged installation.');
    require $argv[1].'/app/bootstrap.php';
    set_exception_handler(static function(Throwable $error):never{fwrite(STDERR,(string)$error.PHP_EOL);exit(1);});
    if(Config::get('db.host')!=='127.0.0.1'||(int)Config::get('db.port')!==33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local MySQL installation required.');
    $pdo=Database::connection();
    ModuleRegistry::boot();
    ModuleRegistry::requireActive('eoc-coordination');
    $admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();
    if(!$admin)throw new RuntimeException('Setup administrator missing.');
    if(SingleAgencyMode::organizationId()===0){
        $pdo->exec("INSERT INTO organizations(name,slug,created_at,updated_at) VALUES('EOC workflow fixture','eoc-workflow-fixture',NOW(),NOW())");
        $agency=(int)$pdo->lastInsertId();
        Settings::set(SingleAgencyMode::KEY,(string)$agency,1);
        $pdo->prepare('UPDATE users SET organization_id=? WHERE id=1')->execute([$agency]);
        $admin['organization_id']=$agency;
    }
    $agency=SingleAgencyMode::organizationId();
    (new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);
    Session::put('_csrf','eoc-local-workflow');
    $checks=0;
    $check=static function(bool $ok,string $label)use(&$checks):void{
        if(!$ok)throw new RuntimeException($label);
        $checks++;
    };
    $post=static function(callable $action,array $input):void{
        $_GET=[];$_POST=['_csrf'=>'eoc-local-workflow',...$input];
        try{$action();}catch(EocFixtureRedirect){return;}
        throw new RuntimeException('Expected a completed action and redirect.');
    };
    $deny=static function(callable $action,array $input,int $status)use($post,$check):void{
        try{$post($action,$input);}catch(HttpException $error){$check($error->status===$status,'Rejected request returns expected status '.$status);return;}
        throw new RuntimeException('Invalid action was accepted.');
    };
    $value=static function(string $sql,array $args=[])use($pdo):mixed{
        $query=$pdo->prepare($sql);$query->execute($args);return $query->fetchColumn();
    };
    $tag=bin2hex(random_bytes(5));
    $eoc=new EocController();
    $activationInput=['organization_id'=>$agency+999,'name'=>'Local EOC fixture '.$tag,'activation_level'=>'Monitoring','status'=>'Monitoring','record_classification'=>'Test','activated_at'=>'2026-11-17T08:00'];
    $deny($eoc->store(...),array_replace($activationInput,['_csrf'=>'invalid']),419);
    $post($eoc->store(...),$activationInput);
    $activation=(int)$value('SELECT id FROM eoc_activations WHERE name=?',[$activationInput['name']]);
    $check($activation>0,'Activation created through controller');
    $check((int)$value('SELECT organization_id FROM eoc_activations WHERE id=?',[$activation])===$agency,'Forged agency does not change activation ownership');
    $periodInput=['activation_id'=>$activation,'start_at'=>'2026-11-17T08:00','end_at'=>'2026-11-17T20:00'];
    $deny($eoc->addPeriod(...),array_replace($periodInput,['end_at'=>'2026-11-17T07:00']),422);
    $post($eoc->addPeriod(...),$periodInput);
    $period=(int)$value('SELECT id FROM operational_periods WHERE activation_id=? ORDER BY id DESC LIMIT 1',[$activation]);
    $check($period>0,'Operational period saved');
    $check((int)$value('SELECT period_number FROM operational_periods WHERE id=?',[$period])===1,'First period has activation-local number');
    $base=['activation_id'=>$activation,'operational_period_id'=>$period];
    $post($eoc->saveEei(...),[...$base,'category'=>'Operations','title'=>'Fixture essential information','current_value'=>'Awaiting a confirmed observation']);
    $check((int)$value('SELECT COUNT(*) FROM eoc_essential_information WHERE activation_id=?',[$activation])===1,'Essential information saved');
    $post($eoc->saveObjective(...),[...$base,'title'=>'Fixture operational objective']);
    $check((int)$value('SELECT COUNT(*) FROM eoc_operational_objectives WHERE activation_id=?',[$activation])===1,'Objective saved');
    $resource=[...$base,'resource_name'=>'Fixture equipment','quantity'=>'2','quantity_unit'=>'sets','requesting_organization_id'=>$agency+999];
    $deny($eoc->saveResourceRequest(...),array_replace($resource,['quantity'=>'-1']),422);
    $post($eoc->saveResourceRequest(...),$resource);
    $check((int)$value('SELECT requesting_organization_id FROM eoc_resource_requests WHERE activation_id=?',[$activation])===$agency,'Resource request retains configured agency');
    $post($eoc->saveLogEntry(...),[...$base,'summary'=>'Fixture activity entry','occurred_at'=>'2026-11-17T09:00']);
    $check((int)$value('SELECT COUNT(*) FROM eoc_log_entries WHERE activation_id=?',[$activation])===1,'Activity log saved');
    $post($eoc->saveStaffingAssignment(...),[...$base,'organization_id'=>$agency+999,'person_name'=>'Fixture external person','position_title'=>'Planning lead']);
    $check((int)$value('SELECT organization_id FROM eoc_staffing_assignments WHERE activation_id=?',[$activation])===$agency,'Staffing assignment retains configured agency');
    $check($value('SELECT user_id FROM eoc_staffing_assignments WHERE activation_id=?',[$activation])===null,'Manually entered person does not become an account');
    $post($eoc->saveHandoff(...),[...$base,'outgoing_supervisor'=>'Fixture outgoing','incoming_supervisor'=>'Fixture incoming','current_situation'=>'Fixture handoff content']);
    $handoff=(int)$value('SELECT id FROM eoc_operational_handoffs WHERE activation_id=?',[$activation]);
    $post($eoc->acknowledgeHandoff(...),['activation_id'=>$activation,'id'=>$handoff,'acknowledgement_notes'=>'Reviewed fixture']);
    $check($value('SELECT status FROM eoc_operational_handoffs WHERE id=?',[$handoff])==='acknowledged','Handoff acknowledgement saved');
    $deny($eoc->acknowledgeHandoff(...),['activation_id'=>$activation,'id'=>$handoff],409);
    $post($eoc->supersedeHandoff(...),['activation_id'=>$activation,'id'=>$handoff]);
    $check($value('SELECT current_situation FROM eoc_operational_handoffs WHERE id=?',[$handoff])==='Fixture handoff content','Superseding preserves handoff content');
    $sitrep=new SitrepController();
    $reportInput=['organization_id'=>$agency+999,'title'=>'Fixture SITREP '.$tag,'activation_id'=>$activation,'operational_period_id'=>$period,'record_classification'=>'Test','period_start'=>'2026-11-17T08:00','period_end'=>'2026-11-17T20:00','executive_summary'=>'Fixture summary','current_situation'=>'Fixture situation','actions_completed'=>'Fixture completed actions','planned_actions'=>'Fixture planned actions'];
    $post($sitrep->store(...),$reportInput);
    $report=(int)$value('SELECT id FROM situation_reports WHERE title=?',[$reportInput['title']]);
    $check($report>0&&(int)$value('SELECT organization_id FROM situation_reports WHERE id=?',[$report])===$agency,'SITREP uses configured agency and activation');
    $post($sitrep->workflow(...),['id'=>$report,'target'=>'review']);
    $post($sitrep->workflow(...),['id'=>$report,'target'=>'approved']);
    $check($value('SELECT workflow_status FROM situation_reports WHERE id=?',[$report])==='approved','SITREP review and approval complete');
    $deny($sitrep->update(...),[...$reportInput,'id'=>$report],409);
    $post($sitrep->workflow(...),['id'=>$report,'target'=>'draft','reason'=>'Fixture revised briefing']);
    $post($sitrep->update(...),[...$reportInput,'id'=>$report,'executive_summary'=>'Revised fixture summary','change_reason'=>'Fixture correction']);
    $check((int)$value('SELECT revision_number FROM situation_reports WHERE id=?',[$report])===2,'Returned draft creates next revision');
    $revision=$pdo->prepare('SELECT snapshot_json,snapshot_sha256 FROM situation_report_revisions WHERE situation_report_id=? ORDER BY revision_number LIMIT 1');$revision->execute([$report]);$saved=$revision->fetch();
    $check($saved&&hash('sha256',$saved['snapshot_json'])===$saved['snapshot_sha256'],'Prior report snapshot retains matching hash');
    $statusController=new EocStatusController();
    $level=$pdo->query('SELECT id,profile_id FROM eoc_status_levels WHERE is_active=1 ORDER BY id LIMIT 1')->fetch();
    $statusInput=['organization_id'=>$agency,'profile_id'=>$level['profile_id'],'level_id'=>$level['id'],'activation_id'=>$activation,'effective_at'=>'2026-11-17T08:00','change_reason'=>'Fixture internal status','public_mode'=>'hidden'];
    $post($statusController->save(...),$statusInput);
    $check(\App\Core\EocStatus::publicForOrganization($agency)===null,'Internal status remains unpublished');
    $deny($statusController->save(...),array_replace($statusInput,['organization_id'=>$agency+999]),403);
    $post($statusController->save(...),array_replace($statusInput,['public_mode'=>'manual','public_label'=>'Fixture public posture','public_summary'=>'Fixture approved public text']));
    $check(\App\Core\EocStatus::publicForOrganization($agency)['published_label']==='Fixture public posture','Explicit publication uses the approved public label');
    $post($statusController->save(...),$statusInput);
    $check((int)$value('SELECT COUNT(*) FROM eoc_status_history WHERE organization_id=?',[$agency])>=3,'Status changes preserve history');
    $prints=['activation'=>[(new EocReportController())->eoc(...),$activation],
        'staffing'=>[$eoc->staffingReport(...),$activation],
        'handoff'=>[$eoc->handoffReport(...),$activation],
        'activity'=>[$eoc->logReport(...),$activation],
        'sitrep'=>[$sitrep->print(...),$report]];
    $output=dirname(__DIR__,2).'/outputs/eoc-workflow';
    if(!is_dir($output))mkdir($output,0700,true);
    foreach($prints as $name=>[$render,$id]){
        $_POST=[];$_GET=['id'=>$id];ob_start();
        try{$render();$html=(string)ob_get_contents();}finally{ob_end_clean();}
        $check(str_contains($html,'<h1')&&!str_contains($html,'Something needs attention'),'Printable '.$name.' report renders');
        file_put_contents($output.'/'.$name.'.html',$html);
    }
    $check((int)$value('SELECT COUNT(*) FROM audit_logs WHERE entity_type=? AND entity_id=?',['eoc_activation',$activation])>0,'EOC actions retain audit records');
    (new ReflectionProperty(Auth::class,'systemAdmin'))->setValue(null,[1=>false]);
    (new ReflectionProperty(Auth::class,'permissions'))->setValue(null,['eoc.view'=>true,'sitreps.view'=>true]);
    $deny($eoc->store(...),$activationInput,403);
    $deny($sitrep->store(...),$reportInput,403);
    $deny($statusController->save(...),$statusInput,403);
    Auth::refresh();
    (new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);
    echo "$checks EOC/SITREP controller and MySQL workflow checks passed. Disposable data, intercepted redirects, and injected setup-administrator identity only.\n";
}
