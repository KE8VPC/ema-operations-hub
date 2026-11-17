<?php
declare(strict_types=1);
namespace App\Core {
    final class NerisFixtureRedirect extends \RuntimeException {}
    final class Url {
        public static function to(string $path):string{return '/opshub/'.$path;}
        public static function redirect(string $path):never{throw new NerisFixtureRedirect($path);}
    }
}
namespace {
    use App\Core\{AgencyScope,Auth,Config,Database,HttpException,ModuleRegistry,NerisFixtureRedirect,Session,Settings,SingleAgencyMode};
    use Modules\NerisReporting\Controllers\NerisReportController;
    use Modules\NerisReporting\Core\NerisDraftVersion;

    if(PHP_SAPI!=='cli'||!isset($argv[1]))throw new RuntimeException('Supply a disposable staged installation.');
    require $argv[1].'/app/bootstrap.php';
    set_exception_handler(static function(Throwable $e):never{fwrite(STDERR,(string)$e.PHP_EOL);exit(1);});
    if(Config::get('db.host')!=='127.0.0.1'||(int)Config::get('db.port')!==33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local MySQL installation required.');
    $pdo=Database::connection();ModuleRegistry::boot();ModuleRegistry::requireActive('neris-reporting');
    if(SingleAgencyMode::organizationId()===0){$pdo->exec("INSERT INTO organizations(name,slug,created_at,updated_at) VALUES('Fictional reporting agency','neris-main-fixture',NOW(),NOW())");Settings::set(SingleAgencyMode::KEY,(string)$pdo->lastInsertId(),1);}
    $agency=SingleAgencyMode::organizationId();$admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();if(!$admin)throw new RuntimeException('Setup administrator missing.');
    $pdo->prepare('UPDATE users SET organization_id=? WHERE id=1')->execute([$agency]);$admin['organization_id']=$agency;(new ReflectionProperty(Auth::class,'user'))->setValue(null,$admin);AgencyScope::resetCaches();Session::put('_csrf','neris-main-fixture');
    $controller=new NerisReportController();
    $input=static fn(int $incident):array=>['incident_id'=>$incident,'organization_id'=>$agency,'agency_response_present'=>'1','dispatch_details_present'=>'1','response_details_present'=>'1','neris_types_present'=>'1','neris_types'=>[],'neris_primary'=>'0','schema_version'=>'unverified-current','reportability'=>'not_evaluated','dispatch_timezone'=>'America/New_York','response_timezone'=>'America/New_York','action_status'=>'','aid_status'=>'none'];
    $post=static function(array $values)use($controller):void{$_GET=[];$_POST=['_csrf'=>'neris-main-fixture',...$values];try{$controller->save();}catch(NerisFixtureRedirect){return;}throw new RuntimeException('Expected a saved draft redirect.');};
    if(($argv[2]??'')==='race'){
        $incident=(int)$argv[3];$sync=$argv[4];$worker=(int)$argv[5];
        $real=realpath($sync);if(!$real||!str_starts_with($real,realpath(sys_get_temp_dir()).DIRECTORY_SEPARATOR.'opshub-neris-race-'))throw new RuntimeException('Unsafe synchronization directory.');
        file_put_contents($sync.'/ready-'.$worker,'ready');$until=microtime(true)+15;while(!is_file($sync.'/go')){if(microtime(true)>$until)throw new RuntimeException('Race barrier timed out.');usleep(10000);}
        try{$post([...$input($incident),'draft_version'=>NerisDraftVersion::fingerprint(null),'actions_tactics_text'=>'Fictional concurrent writer '.$worker]);echo "201\n";}catch(HttpException $e){if($e->status!==409)throw $e;echo "409\n";}
        exit;
    }
    $checks=0;$check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);++$checks;};
    $deny=static function(array $values,int $status)use($post,$check,$pdo):void{try{$post($values);}catch(HttpException $e){$check($e->status===$status,'Expected rejection '.$status);$check(!$pdo->inTransaction(),'Rejected draft releases its transaction');return;}throw new RuntimeException('Unexpected successful write.');};
    $createIncident=static function()use($pdo,$agency):int{$tag=bin2hex(random_bytes(5));$pdo->prepare("INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,opened_at,created_by,updated_by,created_at,updated_at,record_classification) VALUES(?,?,?,(SELECT id FROM incident_types ORDER BY id LIMIT 1),(SELECT id FROM incident_statuses WHERE is_closed=0 ORDER BY id LIMIT 1),(SELECT id FROM incident_priorities ORDER BY id LIMIT 1),NOW(),1,1,NOW(),NOW(),'Test')")->execute([$agency,'NERIS-MAIN-'.$tag,'Fictional reporting fixture '.$tag]);return (int)$pdo->lastInsertId();};
    $incident=$createIncident();$read=static function()use($pdo,$incident,$agency):?array{$q=$pdo->prepare('SELECT * FROM neris_reports WHERE incident_id=? AND organization_id=?');$q->execute([$incident,$agency]);return $q->fetch()?:null;};
    $base=$input($incident);$empty=NerisDraftVersion::fingerprint(null);$deny([...$base,'draft_version'=>$empty,'_csrf'=>'invalid'],419);
    $post([...$base,'draft_version'=>$empty,'actions_tactics_text'=>'Fictional initial summary']);$saved=$read();$check($saved!==null,'New report created');
    $version=NerisDraftVersion::fingerprint($saved);$post([...$base,'draft_version'=>$version,'actions_tactics_text'=>'Fictional current summary']);$newer=$read();$check($newer['actions_tactics_text']==='Fictional current summary','Current main form saves');
    $deny([...$base,'draft_version'=>$version,'actions_tactics_text'=>'Stale writer'],409);$check($read()===$newer,'Stale main form cannot overwrite current facts');
    $deny([...$base,'draft_version'=>$empty,'actions_tactics_text'=>'Old blank form'],409);$check($read()===$newer,'Another new-report tab cannot overwrite a created report');
    $deny([...$base,'draft_version'=>NerisDraftVersion::fingerprint($newer),'organization_id'=>$agency+999],404);$check($read()===$newer,'Forged reporting owner leaves the draft intact');
    foreach([null,'bad',[]] as $invalid)$deny([...$base,'draft_version'=>$invalid],409);
    $post([...$base,'draft_version'=>NerisDraftVersion::fingerprint($newer),'actions_tactics_text'=>'Fictional reopened summary']);$check($read()['actions_tactics_text']==='Fictional reopened summary','Freshly reopened form saves');
    $_POST=[];$_GET=['incident_id'=>$incident,'organization_id'=>$agency];ob_start();try{$controller->form();$html=(string)ob_get_contents();}finally{ob_end_clean();}
    $check(str_contains($html,'name="draft_version" value="'.NerisDraftVersion::fingerprint($read()).'"'),'Real form contains its current version');
    $output=dirname(__DIR__,2).'/outputs/neris-main';if(!is_dir($output))mkdir($output,0700,true);file_put_contents($output.'/form.html',$html);
    for($round=0;$round<3;$round++){
        $raceIncident=$createIncident();$sync=sys_get_temp_dir().'/opshub-neris-race-'.bin2hex(random_bytes(6));mkdir($sync,0700);$children=[];
        try{
            foreach([1,2] as $worker){$command=[PHP_BINARY,'-d','extension=pdo_mysql','-d','extension=mbstring','-d','extension=sodium',__FILE__,$argv[1],'race',(string)$raceIncident,$sync,(string)$worker];$pipes=[];$process=proc_open($command,[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($process))throw new RuntimeException('Unable to start concurrency worker.');fclose($pipes[0]);$children[]=[$process,$pipes];}
            $until=microtime(true)+15;while(!is_file($sync.'/ready-1')||!is_file($sync.'/ready-2')){if(microtime(true)>$until)throw new RuntimeException('Concurrency workers did not become ready.');usleep(10000);}file_put_contents($sync.'/go','go');
            $statuses=[];foreach($children as [$process,$pipes]){$stdout=stream_get_contents($pipes[1]);$stderr=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);$exit=proc_close($process);$check($exit===0&&trim($stderr)==='','Concurrency worker completed cleanly: '.$stderr);$statuses[]=trim($stdout);}$children=[];sort($statuses);$check($statuses===['201','409'],'Exactly one simultaneous new-report form wins');
            $q=$pdo->prepare('SELECT actions_tactics_text FROM neris_reports WHERE incident_id=? AND organization_id=?');$q->execute([$raceIncident,$agency]);$rows=$q->fetchAll(PDO::FETCH_COLUMN);$check(count($rows)===1&&in_array($rows[0],['Fictional concurrent writer 1','Fictional concurrent writer 2'],true),'Race retains exactly one complete draft');
        }finally{foreach($children as [$process,$pipes]){proc_terminate($process);foreach($pipes as $pipe)if(is_resource($pipe))fclose($pipe);proc_close($process);}foreach(['ready-1','ready-2','go'] as $file)if(is_file($sync.'/'.$file))unlink($sync.'/'.$file);rmdir($sync);}
    }
    echo "$checks NERIS main-form controller and native MySQL concurrency checks passed. Disposable records, injected administrator identity and intercepted redirects; no provider calls.\n";
}
