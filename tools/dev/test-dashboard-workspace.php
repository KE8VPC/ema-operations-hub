<?php
declare(strict_types=1);
namespace App\Core {
 class Auth {public static function can(string $permission):bool{return false;}public static function isSystemAdmin():bool{return false;}}
 class Url {public static function to(string $path):string{return '/ema/'.$path;}}
 class View {public static function e(mixed $value):string{return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}public static function dateTime(?string $value):string{return (string)$value;}public static function incidentLabel(string $number,string $name):string{return $name;}}
}
namespace {
 $root=dirname(__DIR__,2);$metrics=['Active incidents'=>2,'Critical incidents'=>1];$metricLinks=['Active incidents'=>'incidents'];
 $attention=[['label'=>'1 GIS <snapshot> awaiting review','detail'=>'Review & approve.','url'=>'admin/operational-map/gis','level'=>'info']];
 $recent=[];$activeEoc=null;$formalStatus=null;$weatherFeed=['present'=>true,'state'=>'active','message'=>'4 active alerts.','count'=>4,'highest_severity'=>'Severe','alerts'=>[['event_name'=>'Do not show full details']],'can_open'=>true];$updateRequired=false;
 ob_start();require $root.'/app/Views/dashboard.php';$html=ob_get_clean();$count=0;
 function check(bool $value,string $label):void{global $count;if(!$value)throw new \RuntimeException($label);++$count;echo "PASS $label\n";}
 check(str_contains($html,'href="/ema/incidents"')&&str_contains($html,'aria-label="Active incidents: 2. Open details"'),'Linked metric preserves configurable base path');
 check(!str_contains($html,'aria-label="Critical incidents:')&&substr_count($html,'href="/ema/incidents"')===1,'Only authorized metric receives a link');
 check(!str_contains($html,'Quick actions')&&!str_contains($html,'/ema/incidents/create'),'Duplicate Quick Actions are removed');
 check(str_contains($html,'Weather alerts')&&str_contains($html,'4 active · Severe')&&str_contains($html,'/ema/weather-alerts'),'Compact weather status and base-path link render');
 check(!str_contains($html,'Do not show full details'),'Compact weather card omits alert detail rows');
 check(!str_contains($html,'GIS <snapshot>')&&str_contains($html,'GIS &lt;snapshot&gt;'),'Attention content is escaped');
 check(str_contains($html,'href="/ema/admin/operational-map/gis"'),'Attention link preserves configurable base path');
 $pdo=new \PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION]);$db='ema_dashboard_'.bin2hex(random_bytes(6));$pdo->exec('CREATE DATABASE `'.$db.'`');$pdo->exec('USE `'.$db.'`');
 try{$pdo->exec('CREATE TABLE changelog_releases(version VARCHAR(40) PRIMARY KEY,title TEXT,summary TEXT,status VARCHAR(30),release_date DATE,additions TEXT,improvements TEXT,fixes TEXT,security_notes TEXT,is_public INT,is_pinned INT,created_at DATETIME,updated_at DATETIME)');$sql=file_get_contents($root.'/database/migrations/057_condensed_home_dashboard.sql');for($i=0;$i<2;$i++)foreach(array_filter(array_map('trim',explode(';',$sql))) as $statement)$pdo->exec($statement);check((int)$pdo->query('SELECT COUNT(*) FROM changelog_releases')->fetchColumn()===1,'Core migration is repeatable');}finally{if(!preg_match('/\Aema_dashboard_[a-f0-9]{12}\z/',$db))throw new \RuntimeException('Unexpected fixture database');$pdo->exec('DROP DATABASE `'.$db.'`');}
 echo "$count dashboard workspace rendering checks passed.\n";
}
