<?php
declare(strict_types=1);

namespace App\Core {
    final class DamageFixtureRedirect extends \RuntimeException {}
    final class Url {
        public static function to(string $path): string { return '/opshub/'.$path; }
        public static function redirect(string $path): never { throw new DamageFixtureRedirect($path); }
    }
}
namespace {
    use App\Core\{AgencyScope,Auth,Config,Csrf,DamageFixtureRedirect,Database,HttpException,ModuleRegistry,Session,Settings,SingleAgencyMode};
    use Modules\DamageAssessment\Controllers\DamageAssessmentController;

    if (PHP_SAPI !== 'cli' || !isset($argv[1])) throw new RuntimeException('Supply a disposable staged installation.');
    require $argv[1].'/app/bootstrap.php';
    set_exception_handler(static function (Throwable $error): never { fwrite(STDERR, (string)$error.PHP_EOL); exit(1); });
    if (Config::get('db.host') !== '127.0.0.1' || (int)Config::get('db.port') !== 33317 || !str_starts_with(Config::get('db.name'), 'ema_smoke_')) throw new RuntimeException('Disposable local MySQL installation required.');
    $pdo = Database::connection();
    ModuleRegistry::boot();
    $admin = $pdo->query('SELECT * FROM users WHERE id=1')->fetch();
    if (!$admin) throw new RuntimeException('Setup administrator missing.');
    if (SingleAgencyMode::organizationId() === 0) {
        $pdo->exec("INSERT INTO organizations(name,slug,created_at,updated_at) VALUES('Damage fixture agency','damage-fixture',NOW(),NOW())");
        Settings::set(SingleAgencyMode::KEY, (string)$pdo->lastInsertId(), 1);
    }
    $agency = SingleAgencyMode::organizationId();
    $pdo->prepare('UPDATE users SET organization_id=? WHERE id=1')->execute([$agency]);
    $admin['organization_id'] = $agency;
    (new ReflectionProperty(Auth::class, 'user'))->setValue(null, $admin);
    AgencyScope::resetCaches();
    Session::put('_csrf', 'damage-local-workflow');
    $checks = 0;
    $check = static function (bool $ok, string $label) use (&$checks): void { if (!$ok) throw new RuntimeException($label); ++$checks; };
    $value = static function (string $sql, array $args = []) use ($pdo): mixed { $q=$pdo->prepare($sql);$q->execute($args);return $q->fetchColumn(); };
    $post = static function (callable $action, array $input): void {
        $_GET=[];$_FILES=[];$_POST=['_csrf'=>'damage-local-workflow',...$input];
        try { $action(); } catch (DamageFixtureRedirect) { return; }
        throw new RuntimeException('Expected an action redirect.');
    };
    $deny = static function (callable $action, array $input, int $status) use ($post,$check,$pdo): void {
        try { $post($action,$input); } catch (HttpException $e) { $check($e->status===$status,'Expected rejection '.$status.', got '.$e->status);$check(!$pdo->inTransaction(),'Rejected action rolls back its transaction');return; }
        throw new RuntimeException('Invalid action unexpectedly succeeded.');
    };
    $tag=bin2hex(random_bytes(5));
    $pdo->prepare("INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,opened_at,created_by,updated_by,created_at,updated_at,record_classification) VALUES(?,?,?,(SELECT id FROM incident_types ORDER BY id LIMIT 1),(SELECT id FROM incident_statuses WHERE is_closed=0 ORDER BY id LIMIT 1),(SELECT id FROM incident_priorities ORDER BY id LIMIT 1),NOW(),1,1,NOW(),NOW(),'Test')")->execute([$agency,'DAMAGE-FIXTURE-'.$tag,'Fictional damage workflow '.$tag]);
    $incident=(int)$pdo->lastInsertId();
    $controller=new DamageAssessmentController();
    $input=['incident_id'=>$incident,'organization_id'=>$agency+999,'status'=>'submitted','assessment_type'=>'structure','severity'=>'major','address'=>'100 Fictional Fixture Street','latitude'=>'40.5','longitude'=>'-84.1','gps_accuracy_meters'=>'12.50','affected_units'=>'0','affected_people'=>'0','location_source'=>'manual','location_captured_at'=>'2026-11-17T10:00:00','field_notes'=>str_repeat("Fictional assessment acceptance paragraph. No real event or property is represented.\n\n",35)];
    $deny($controller->save(...),array_replace($input,['_csrf'=>'invalid']),419);
    $deny($controller->save(...),array_replace($input,['latitude'=>'91']),422);
    $post($controller->save(...),$input);
    $id=(int)$value('SELECT id FROM damage_assessments WHERE incident_id=?',[$incident]);
    $check($id>0,'Online assessment created');
    $check((int)$value('SELECT organization_id FROM damage_assessments WHERE id=?',[$id])===$agency,'Submitted organization cannot change ownership');
    $check((int)$value('SELECT record_version FROM damage_assessments WHERE id=?',[$id])===1,'New online record has initial version');
    $check((int)$value('SELECT affected_people FROM damage_assessments WHERE id=?',[$id])===0,'Explicit zero is retained');
    $edit=[...$input,'id'=>$id,'record_version'=>'1','field_notes'=>'First accepted online edit'];
    $post($controller->save(...),$edit);
    $check((int)$value('SELECT record_version FROM damage_assessments WHERE id=?',[$id])===2,'Current online edit advances version');
    $deny($controller->save(...),array_replace($edit,['field_notes'=>'Stale edit must not replace saved facts']),409);
    $check($value('SELECT field_notes FROM damage_assessments WHERE id=?',[$id])===$edit['field_notes'],'Stale edit preserves newer notes');
    foreach ([null,'','0','2.5',['2']] as $version) $deny($controller->save(...),array_replace($edit,['record_version'=>$version]),409);
    $review=['id'=>$id,'record_version'=>'2','status'=>'verified','verified_severity'=>'minor','review_notes'=>'Fictional reviewed facts'];
    $post($controller->review(...),$review);
    $check($value('SELECT status FROM damage_assessments WHERE id=?',[$id])==='verified','Review records verified status');
    $check((int)$value('SELECT record_version FROM damage_assessments WHERE id=?',[$id])===3,'Review advances record version');
    $check($value('SELECT verified_severity FROM damage_assessments WHERE id=?',[$id])==='minor','Reviewed severity is stored separately');
    $reviews=(int)$value('SELECT COUNT(*) FROM damage_assessment_reviews WHERE assessment_id=?',[$id]);
    $deny($controller->review(...),array_replace($review,['status'=>'needs_correction','review_notes'=>'Stale review must not replace a decision']),409);
    $check((int)$value('SELECT COUNT(*) FROM damage_assessment_reviews WHERE assessment_id=?',[$id])===$reviews,'Stale review adds no review history');
    $deny($controller->review(...),array_replace($review,['record_version'=>'3','status'=>'needs_correction','review_notes'=>'No']),422);
    $post($controller->save(...),[...$input,'id'=>$id,'record_version'=>'3']);
    $check($value('SELECT status FROM damage_assessments WHERE id=?',[$id])==='verified','Ordinary editing preserves existing reviewed workflow policy');
    $output=dirname(__DIR__,2).'/outputs/damage-workflow';if(!is_dir($output))mkdir($output,0700,true);
    foreach (['form'=>$controller->form(...),'report'=>$controller->report(...)] as $name=>$render) {
        $_POST=[];$_GET=['id'=>$id];ob_start();try{$render();$html=(string)ob_get_contents();}finally{ob_end_clean();}
        $check(str_contains($html,'100 Fictional Fixture Street'),'Populated '.$name.' renders saved assessment');
        if($name==='form')$check(substr_count($html,'name="record_version" value="4"')===2,'Edit and review forms carry current record version');
        file_put_contents($output.'/'.$name.'.html',$html);
    }
    $post($controller->delete(...),['id'=>$id,'delete_reason'=>'Fictional lifecycle acceptance']);
    $check($value('SELECT deleted_at FROM damage_assessments WHERE id=?',[$id])!==null,'Deletion preserves record in recovery');
    $deny($controller->save(...),[...$edit,'record_version'=>'5'],409);
    $deny($controller->review(...),[...$review,'record_version'=>'5'],404);
    $post($controller->restore(...),['id'=>$id]);
    $check($value('SELECT deleted_at FROM damage_assessments WHERE id=?',[$id])===null,'Recovery restores the same assessment');
    $check((int)$value('SELECT record_version FROM damage_assessments WHERE id=?',[$id])===6,'Delete and restore both advance version');
    $deny($controller->save(...),[...$edit,'record_version'=>'4'],409);
    $check((int)$value('SELECT COUNT(*) FROM damage_assessment_reviews WHERE assessment_id=?',[$id])===$reviews,'Recovery retains review evidence');
    $check((int)$value('SELECT COUNT(*) FROM audit_logs WHERE entity_type=? AND entity_id=?',['damage_assessment',$id])>=5,'Accepted lifecycle actions retain audit records');
    $pdo->exec("INSERT INTO organizations(name,slug,created_at,updated_at) VALUES('Other fixture','other-damage-$tag',NOW(),NOW())");$foreign=(int)$pdo->lastInsertId();
    $pdo->prepare("INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,opened_at,created_by,updated_by,created_at,updated_at) SELECT ?,?,name,type_id,status_id,priority_id,NOW(),1,1,NOW(),NOW() FROM incidents WHERE id=?")->execute([$foreign,'FOREIGN-DAMAGE-'.$tag,$incident]);$foreignIncident=(int)$pdo->lastInsertId();
    AgencyScope::resetCaches();$deny($controller->save(...),array_replace($input,['incident_id'=>$foreignIncident]),403);
    $check((int)$value('SELECT COUNT(*) FROM damage_assessments WHERE incident_id=?',[$foreignIncident])===0,'Foreign-incident request creates no assessment');
    echo "$checks damage assessment controller, version, review, report and recovery checks passed. Disposable MySQL; injected setup-administrator identity and intercepted redirects.\n";
}
