<?php
declare(strict_types=1);
namespace App\Core {
 class SingleAgencyMode {public static bool $single=false;public static function enabled():bool{return self::$single;}public static function organizationId():int{return 1;}public static function allowsOrganization(int $id):bool{return !self::$single||$id===1;}}
 final class Database {public static \PDO $pdo;public static function connection():\PDO{return self::$pdo;}}
 final class Auth {public static bool $site=false;public static function isSystemAdmin():bool{return self::$site;}}
 final class AgencyScope {public static array $ids=[1];public static function organizationIds(?int $id=null,string $mode='view'):array{return self::$ids;}}
}
namespace {
 use App\Core\{AgencyScope,Auth,Database};use Modules\SituationalAwareness\DashboardRepository;
 require dirname(__DIR__,2).'/modules/situational-awareness/src/DashboardRepository.php';
 $pdo=new PDO('sqlite::memory:',null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);Database::$pdo=$pdo;
 $pdo->exec('CREATE TABLE situational_dashboards(id INT PRIMARY KEY,owner_organization_id INT,is_enabled INT,is_default INT DEFAULT 0,name TEXT DEFAULT "Fixture");INSERT INTO situational_dashboards(id,owner_organization_id,is_enabled) VALUES(1,1,1),(2,2,1),(3,NULL,1),(4,2,1),(5,1,0);CREATE TABLE situational_dashboard_agency_shares(dashboard_id INT,organization_id INT);INSERT INTO situational_dashboard_agency_shares VALUES(4,1);CREATE TABLE situational_dashboard_tiles(id INT PRIMARY KEY,dashboard_id INT,is_enabled INT,organization_id INT);INSERT INTO situational_dashboard_tiles(id,dashboard_id,is_enabled) VALUES(11,1,1),(22,2,1),(33,3,1),(44,4,1),(55,5,1),(66,99,1),(77,1,0)');
 $n=0;$check=static function(bool $ok,string $why)use(&$n):void{if(!$ok)throw new RuntimeException($why);$n++;};
 foreach([11,33,44] as $id)$check(DashboardRepository::readableTile($id)!==null,'Owner/site/shared tile readable');
 foreach([22,55,66,77,999] as $id)$check(DashboardRepository::readableTile($id)===null,'Private/disabled/missing tile or parent denied');
 $pdo->exec('DELETE FROM situational_dashboard_agency_shares');$check(DashboardRepository::readableTile(44)===null,'Revoked dashboard share denied immediately');
 AgencyScope::$ids=[2];$check(DashboardRepository::readableTile(22)!==null,'Second agency retains owned tile');$check(DashboardRepository::readableTile(11)===null,'Changed agency scope cannot retain first agency access');
 AgencyScope::$ids=[];foreach([11,22,44] as $id)$check(DashboardRepository::readableTile($id)===null,'No agency membership denies agency tiles');$check(DashboardRepository::readableTile(33)!==null,'Site dashboard remains available without agency membership');
 Auth::$site=true;foreach([11,22,44] as $id)$check(DashboardRepository::readableTile($id)!==null,'Site administrator can read enabled agency dashboard');foreach([55,66,77] as $id)$check(DashboardRepository::readableTile($id)===null,'Site administrator still respects disabled/missing records');
 App\Core\SingleAgencyMode::$single=true;AgencyScope::$ids=[1];$pdo->exec('INSERT INTO situational_dashboard_agency_shares VALUES(2,1)');
 foreach([22,44] as $id)$check(DashboardRepository::readableTile($id)===null,'Solo mode ignores legacy cross-agency dashboard shares');
 foreach([11,33] as $id)$check(DashboardRepository::readableTile($id)!==null,'Solo agency/site dashboard readable');
 $check(array_diff(array_column(DashboardRepository::all(),'id'),[1,3,5])===[],'Solo admin directory hides other agency dashboards');
 $pdo->exec('UPDATE situational_dashboard_tiles SET organization_id=2 WHERE id=11');$check(DashboardRepository::readableTile(11)===null,'Legacy tile cannot target another agency');
 echo "$n dashboard tile read-boundary checks passed (real repository and SQLite; identity/agency scope adapters; no feed requests).\n";
}
