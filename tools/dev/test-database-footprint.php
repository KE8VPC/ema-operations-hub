<?php
declare(strict_types=1);
namespace App\Core { class Auth {public static bool $admin=true;public static function isSystemAdmin():bool{return self::$admin;}} }
namespace {
require dirname(__DIR__,2).'/app/Core/HttpException.php';require dirname(__DIR__,2).'/app/Core/DatabaseFootprint.php';
final class MetadataStatement extends PDOStatement {public array $rows=[];public function fetchAll(int $mode=PDO::FETCH_DEFAULT,mixed ...$args):array{return $this->rows;}}
final class MetadataConnection extends PDO {public int $queries=0;public string $sql='';public function __construct(){}public function query(string $query,?int $fetchMode=null,mixed ...$args):PDOStatement|false{$this->queries++;$this->sql=$query;$s=new MetadataStatement();$s->rows=[['TABLE_NAME'=>'small','ENGINE'=>'InnoDB','TABLE_ROWS'=>null,'DATA_LENGTH'=>1024,'INDEX_LENGTH'=>null],['TABLE_NAME'=>'large','ENGINE'=>'InnoDB','TABLE_ROWS'=>25000,'DATA_LENGTH'=>1048576,'INDEX_LENGTH'=>524288]];return $s;}}
$n=0;function check(bool $ok,string $message):void{global $n;if(!$ok)throw new RuntimeException($message);$n++;}
$p=new MetadataConnection();$r=App\Core\DatabaseFootprint::read($p);
check($p->queries===1,'One metadata query');check(str_contains($p->sql,'TABLE_SCHEMA=DATABASE()')&&str_contains($p->sql,"TABLE_TYPE='BASE TABLE'"),'Current schema only');check(!preg_match('/\b(DELETE|UPDATE|INSERT|ALTER|OPTIMIZE|COUNT)\b/i',$p->sql),'No mutations or row scans');
check($r['total']===1573888&&$r['data']===1049600&&$r['indexes']===524288,'Accurate arithmetic');check($r['tables'][0]['name']==='large','Largest first');check($r['tables'][1]['rows']===null,'Unknown row estimate preserved');check($r['tables'][0]['rows']===25000,'Row estimate numeric');
App\Core\Auth::$admin=false;$blocked=false;try{App\Core\DatabaseFootprint::read($p);}catch(App\Core\HttpException $e){$blocked=$e->status===403;}check($blocked&&$p->queries===1,'Agency blocked before query');
check(App\Core\DatabaseFootprint::summarize([])['total']===0,'Empty database supported');
if(in_array('--mysql',$argv,true)){
App\Core\Auth::$admin=true;$db=new PDO('mysql:host=127.0.0.1;port=33317;dbname=ema_smoke_final_all_88ebdb60b8','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);$r=App\Core\DatabaseFootprint::read($db);check(count($r['tables'])>20&&$r['total']>0,'Real MySQL metadata');check($r['total']===array_sum(array_column($r['tables'],'total')),'Real totals match');echo 'Local MySQL: '.count($r['tables']).' tables, '.number_format($r['total']/1048576,2)." MiB (local fixture, not hosted).\n";
}
echo "$n database footprint checks passed.\n";
}
