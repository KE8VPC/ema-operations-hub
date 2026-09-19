<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static bool $allowed=true;public static function can($p){return self::$allowed;}}
 class AgencyScope {public static function incidentSql($a){return ['i.organization_id IN (?,?)',[1,2]];} public static function canViewRestricted($id){return $id===1;}}
 class Database {public static bool $fail=false;public static string $sql='';public static function connection(){if(self::$fail)throw new \RuntimeException('fixture');return new self;} public function prepare($sql){self::$sql=$sql;return new self;}public function execute($args){if($args!==[1,2])throw new \RuntimeException('Scope arguments missing');}public function fetchAll(){return [['organization_id'=>1,'is_restricted'=>0,'active_count'=>2,'total_count'=>4],['organization_id'=>1,'is_restricted'=>1,'active_count'=>1,'total_count'=>2],['organization_id'=>2,'is_restricted'=>1,'active_count'=>99,'total_count'=>99]];}}
 class ErrorHandler {public static function log($e,$context){}}
}
namespace {
 require dirname(__DIR__,2).'/modules/situational-awareness/src/IncidentSummary.php';
 function check($ok,$label){if(!$ok)throw new \RuntimeException($label);echo "PASS $label\n";}
 foreach(\Modules\SituationalAwareness\IncidentSummary::TYPES as $type=>$label){$r=\Modules\SituationalAwareness\IncidentSummary::current($type);check($r['active']===3&&$r['total']===6,'Restricted rows excluded: '.$type);check(str_contains(\App\Core\Database::$sql,'i.voided_at IS NULL')&&str_contains(\App\Core\Database::$sql,'i.organization_id IN (?,?)'),'Scope and deletion filter: '.$type);}
 \App\Core\Auth::$allowed=false;\App\Core\Database::$fail=true;
 check(\Modules\SituationalAwareness\IncidentSummary::current('incidents_today')['state']==='restricted','No query for denied viewer');
 \App\Core\Auth::$allowed=true;
 $r=\Modules\SituationalAwareness\IncidentSummary::current('incidents_today');check($r['state']==='unavailable'&&$r['total']===null,'Failure not false zero');
 $rejected=false;try{\Modules\SituationalAwareness\IncidentSummary::current('injected');}catch(\InvalidArgumentException){$rejected=true;}check($rejected,'Reject unknown period');
 echo "11 isolated checks passed; real database and hosted acceptance pending.\n";
}
