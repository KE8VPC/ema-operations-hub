<?php
declare(strict_types=1);
namespace App\Core {
class Auth {public static function user():array{return ['id'=>1];}}
class HttpException extends \RuntimeException {public function __construct(public int $status,string $message){parent::__construct($message);}}
}
namespace {
require dirname(__DIR__,2).'/modules/neris-reporting/src/Controllers/NerisUnitController.php';
$p=new \PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION]);
$fixtureSchema='ema_active911_acceptance_'.bin2hex(random_bytes(6));$p->exec('CREATE DATABASE `'.$fixtureSchema.'`');$p->exec('USE `'.$fixtureSchema.'`');
try{
$p->exec('CREATE TEMPORARY TABLE neris_unit_responses(id BIGINT AUTO_INCREMENT PRIMARY KEY,neris_report_id INT,local_unit_key VARCHAR(64),neris_unit_key VARCHAR(64),data_json TEXT,revision INT DEFAULT 1,created_by INT,updated_by INT,created_at DATETIME,updated_at DATETIME)');
$source=['event_id'=>1,'unit'=>'TEST1','block'=>"[TEST1]\nDispatched: 14:02:17",'hash'=>'source-hash'];
$data=['unit'=>['reported_unit_id'=>'TEST1'],'active911_source'=>$source];
$controller=new \Modules\NerisReporting\Controllers\NerisUnitController();$write=new \ReflectionMethod($controller,'write');$id=$write->invoke($controller,$p,9,$data);$n=0;
function check(bool $ok):void{global $n;if(!$ok)throw new \RuntimeException('Unit source preservation failed');$n++;}
$get=fn()=>json_decode((string)$p->query('SELECT data_json FROM neris_unit_responses WHERE id='.$id)->fetchColumn(),true,32,JSON_THROW_ON_ERROR);
check($get()['active911_source']===$source);
$edited=['unit'=>['reported_unit_id'=>'TEST1','dispatch'=>'2026-10-11T14:02:18'],'unit_notes'=>'Reviewed time correction'];
$write->invoke($controller,$p,9,$edited,$id,1);check($get()['active911_source']===$source);check($get()['unit']['dispatch']==='2026-10-11T14:02:18');check((int)$p->query('SELECT revision FROM neris_unit_responses')->fetchColumn()===2);
foreach([[9,1],[10,2]] as [$report,$revision]){try{$write->invoke($controller,$p,$report,$edited,$id,$revision);throw new \RuntimeException('Expected stale/foreign denial');}catch(\App\Core\HttpException $e){check($e->status===409);}}
echo "$n source preservation, revision, and report-scope checks passed; temporary tables only.\n";

}finally{$p->exec('DROP DATABASE `'.$fixtureSchema.'`');}
}
