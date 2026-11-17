<?php
declare(strict_types=1);
namespace App\Core {
 final class SingleAgencyMode {public static bool $single=false;public static function enabled():bool{return self::$single;}public static function organizationId():int{return 1;}public static function allowsOrganization(int $id):bool{return !self::$single||$id===1;}}
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Auth {public static bool $site=false;public static bool $allowed=true;public static function isSystemAdmin():bool{return self::$site;}public static function can(string $p):bool{return self::$allowed;}}
 final class AgencyScope {public static array $ids=[1];public static function organizationIds(?int $id=null,string $cap='view'):array{return self::$ids;}}
 final class View {public static function renderModulePartial(string $module,string $view,array $data):void{echo 'rendered';}}
}
namespace Modules\SituationalAwareness {
 final class SourceHealth {public static function hostAllowed(string $host):bool{return $host!=='blocked.example.invalid';}}
 final class RssFeed {public static int $calls=0;public static function tile(array $tile):array{self::$calls++;return ['source'=>$tile['sources'][0]['source_url']??null];}}
 final class OperationalMetrics {public static int $calls=0;public static function callVolume(?int $org):array{self::$calls++;return ['state'=>'restricted'];}public static function roadClosures(?int $org):array{self::$calls++;return ['state'=>'restricted'];}public static function agencyActivity(string $period,int $limit):array{self::$calls++;return ['state'=>'restricted'];}public static function activeUsers(?int $org,int $minutes):array{self::$calls++;return ['state'=>'restricted'];}}
 final class RiverMonitor {public static function current(?int $org,array $ids):array{return [];}public static function graph(?int $org,array $ids,int $hours):array{return [];}public static function selected(int $id):array{return [];}public static function hours(int $id):int{return 72;}}
}
namespace {
 use App\Core\{Auth,Database,HttpException};use Modules\SituationalAwareness\{DashboardRepository,OperationalMetrics,RssFeed};
 $root=dirname(__DIR__,2);require $root.'/app/Core/HttpException.php';require $root.'/app/Core/Request.php';require $root.'/modules/situational-awareness/src/DashboardRepository.php';require $root.'/modules/situational-awareness/src/Controllers/DashboardController.php';
 class CountedPDO extends PDO {public int $reads=0;public function prepare(string $query,array $options=[]):PDOStatement|false{++$this->reads;return parent::prepare($query,$options);}public function query(string $query,?int $fetchMode=null,mixed ...$args):PDOStatement|false{++$this->reads;return $fetchMode===null?parent::query($query):parent::query($query,$fetchMode,...$args);}}
 $admin=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$db='ema_smoke_dashboard_'.bin2hex(random_bytes(5));$admin->exec('CREATE DATABASE `'.$db.'`');$n=0;$check=static function(bool $ok,string $why)use(&$n):void{if(!$ok)throw new RuntimeException($why);++$n;};
 try {
  $pdo=new CountedPDO('mysql:host=127.0.0.1;port=33317;dbname='.$db,'root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);Database::$pdo=$pdo;
  $pdo->exec("CREATE TABLE situational_dashboards(id INT PRIMARY KEY,owner_organization_id INT NULL,is_enabled INT,name VARCHAR(100),slug VARCHAR(100),is_default INT DEFAULT 0,sharing_mode VARCHAR(20));INSERT INTO situational_dashboards VALUES(1,1,1,'Owned','owned',0,'agency'),(2,2,1,'Private','private',0,'agency'),(3,NULL,1,'Site','site',1,'site'),(4,2,0,'Disabled','disabled',0,'agency'),(5,2,1,'Shared','shared',0,'agency');
 CREATE TABLE situational_dashboard_agency_shares(dashboard_id INT,organization_id INT);INSERT INTO situational_dashboard_agency_shares VALUES(5,1);
 CREATE TABLE situational_dashboard_tiles(id INT PRIMARY KEY,dashboard_id INT,tile_type VARCHAR(40),is_enabled INT,position_number INT,organization_id INT NULL,metric_period VARCHAR(30),ranking_limit INT,active_minutes INT);
 CREATE TABLE situational_dashboard_sources(id INT PRIMARY KEY,tile_id INT,is_enabled INT,source_host VARCHAR(190),source_url TEXT,sort_order INT,source_type VARCHAR(30),label VARCHAR(190),last_checked_at DATETIME NULL);");
  $types=['rss_feed','call_volume','road_closures','agency_activity','active_users','wind_conditions','river_gauges','river_graph'];$methods=['rss','callVolume','roadClosures','agencyActivity','activeUsers','wind','riverGauges','riverGauges'];$tileInsert=$pdo->prepare('INSERT INTO situational_dashboard_tiles VALUES(?,?,?,?,?,?,?,3,15)');$sourceInsert=$pdo->prepare('INSERT INTO situational_dashboard_sources VALUES(?,?,1,?,?,?,\'rss\',\'Fixture\',NULL)');
  foreach([1,2,3,4,5,99] as $dashboard)foreach($types as $i=>$type){$id=$dashboard*100+$i;$tileInsert->execute([$id,$dashboard,$type,1,$i+1,$dashboard===5?2:1,'month']);if($type==='rss_feed')$sourceInsert->execute([$id,$id,'feed.example.invalid','https://feed.example.invalid/'.$dashboard,1]);}
  $controller=new Modules\SituationalAwareness\Controllers\DashboardController();
  $run=static function(string $method,int $id)use($controller):string{$_GET=['tile'=>$id];ob_start();try{$controller->$method();return ob_get_contents();}finally{ob_end_clean();}};
  foreach([2,4,99] as $dashboard)foreach($methods as $i=>$method){$before=RssFeed::$calls+OperationalMetrics::$calls;try{$run($method,$dashboard*100+$i);throw new RuntimeException('Unauthorized tile allowed');}catch(HttpException $e){$check($e->status===404,'Private/disabled/missing parent denied '.$method);}$check(RssFeed::$calls+OperationalMetrics::$calls===$before,'Denied request avoids provider/metrics');}
  foreach([1,3,5] as $dashboard){$result=json_decode($run('rss',$dashboard*100),true);$check($result['source']==='https://feed.example.invalid/'.$dashboard,'Owner/site/shared RSS retained');}
  Auth::$site=true;$check(json_decode($run('rss',200),true)['source']==='https://feed.example.invalid/2','Site Administrator RSS retained');Auth::$site=false;
  $pdo->exec('UPDATE situational_dashboard_tiles SET is_enabled=0 WHERE id=100');try{$run('rss',100);throw new RuntimeException('Disabled tile allowed');}catch(HttpException $e){$check($e->status===404,'Disabled tile denied');}$pdo->exec('UPDATE situational_dashboard_tiles SET is_enabled=1 WHERE id=100');
  try{$run('callVolume',100);throw new RuntimeException('Wrong tile type allowed');}catch(HttpException $e){$check($e->status===404,'Wrong type denied');}
  $check(json_decode($run('callVolume',501),true)['state']==='restricted','Shared dashboard does not bypass metric restriction');
  $sourceInsert->execute([999,100,'feed.example.invalid','https://feed.example.invalid/first',0]);$sourceInsert->execute([1000,100,'blocked.example.invalid','https://blocked.example.invalid/',-1]);$sourceInsert->execute([1001,100,'feed.example.invalid','https://feed.example.invalid/disabled',-2]);$pdo->exec('UPDATE situational_dashboard_sources SET is_enabled=0 WHERE id=1001');
  $pdo->reads=0;OperationalMetrics::$calls=0;$one=DashboardRepository::tileWithSources(100,true);$singleReads=$pdo->reads;$check(count($one['sources'])===2&&$one['sources'][0]['id']===999,'Enabled source ordering and host filtering retained');$check(OperationalMetrics::$calls===0,'Single RSS loads no unrelated metrics');$check($singleReads===3,'Single owned RSS uses three reads regardless of dashboard size');
  $pdo->reads=0;$all=DashboardRepository::tiles(1,true);$batchReads=$pdo->reads;$check($batchReads===2,'Full dashboard source hydration uses two reads');$check(count($all)===8&&count($all[0]['sources'])===2,'Batched tile/source ownership preserved');$check(OperationalMetrics::$calls===4,'Full dashboard still computes expected metrics');
  $pdo->reads=0;$check(DashboardRepository::tiles(888,true)===[]&&$pdo->reads===1,'Empty dashboard avoids source query');
  $adminTiles=DashboardRepository::tiles(1,false);$check(count($adminTiles[0]['sources'])===4,'Administrative hydration retains disabled and blocked sources');
  \App\Core\SingleAgencyMode::$single=true;
  $pdo->exec('UPDATE situational_dashboard_tiles SET organization_id=2 WHERE id IN (100,101)');
  OperationalMetrics::$calls=0;
  $singleAgencyTiles=DashboardRepository::tiles(1,true);
  $check(!array_intersect([100,101],array_column($singleAgencyTiles,'id')),'Initial dashboard hides legacy-agency external and metric tiles');
  $check(OperationalMetrics::$calls===3,'Initial dashboard does not compute metrics for excluded agency tiles');
  $check(count(DashboardRepository::tiles(1,false))===8,'Legacy tile records remain available to administration');
  echo "$n dashboard access and query-count checks passed. Eight-tile source hydration: 2 reads; single RSS: $singleReads reads, zero unrelated metric calls. No provider requests.\n";
 } finally {$admin->exec('DROP DATABASE `'.$db.'`');}
}
