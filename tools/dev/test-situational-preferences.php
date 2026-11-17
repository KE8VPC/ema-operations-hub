<?php
declare(strict_types=1);
namespace App\Core {
 class Url {public static function to(string $path):string{return '/hub/'.$path;}}
 class Settings {public static function get(string $key,mixed $default=null):mixed{return $default;}}
 class View {public static array $partials=[];public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}public static function dateTime(?string $v):string{return (string)$v;}public static function renderModulePartial(string $module,string $view,array $data=[]):void{self::$partials[]=[$module,$view,$data];}}
}
namespace Modules\SituationalAwareness {class SourceHealth {public static function staleMinutes():int{return 60;}} class IncidentSummary {public const TYPES=[];}}
namespace {
 $root=dirname(__DIR__,2);define('ROOT_PATH',$root);$wallboard=false;
 $source=['id'=>1,'check_status'=>'available','check_age_seconds'=>7200,'check_message'=>'Available','source_type'=>'image','source_url'=>'https://example.gov/a.png','label'=>'Test','source_host'=>'example.gov','attribution'=>'Official'];
 $tile=['id'=>1,'title'=>'Stream','tile_type'=>'external','fit_mode'=>'contain','rotation_seconds'=>30,'refresh_seconds'=>60,'sources'=>[$source]];
 $render=static function(array $settings)use($root,$tile,$wallboard):string{$dashboard=array_merge(['id'=>1,'grid_columns'=>2,'tiles'=>[$tile]],$settings);\App\Core\View::$partials=[];ob_start();require $root.'/modules/situational-awareness/Views/grid.php';return ob_get_clean();};
 $count=0;function check(bool $ok,string $label):void{global $count;if(!$ok)throw new \RuntimeException($label);++$count;echo "PASS $label\n";}
 $hidden=$render(['show_stale_notices'=>0,'auto_refresh_enabled'=>0]);
 check(str_contains($hidden,'Auto refresh off')&&str_contains($hidden,'data-saw-auto-refresh="0"'),'Per-dashboard refresh disabled state renders');
 check(preg_match('/data-saw-state hidden>.*data-status="stale"/s',$hidden)===1,'Stale notice can be hidden without changing stale state');
 check(str_contains($hidden,'data-saw-manual-refresh')&&str_contains($hidden,"if(autoRefresh&&sources.length)setInterval"),'Manual refresh retained and automatic media reload gated');
 $incidentPartial=array_values(array_filter(\App\Core\View::$partials,fn($p)=>$p[1]==='incident-refresh'))[0]??null;check($incidentPartial!==null&&$incidentPartial[2]['autoRefresh']===false,'Incident-summary refresh disabled with dashboard');
 $shown=$render(['show_stale_notices'=>1,'auto_refresh_enabled'=>1]);
 check(str_contains($shown,'Auto refresh on')&&str_contains($shown,'data-saw-auto-refresh="1"'),'Per-dashboard refresh enabled state renders');
 check(preg_match('/data-saw-state >.*data-status="stale"/s',$shown)===1&&str_contains($shown,'Source check is older than 60 minutes.'),'Stale notice displays when enabled');
 $incidentPartial=array_values(array_filter(\App\Core\View::$partials,fn($p)=>$p[1]==='incident-refresh'))[0]??null;check($incidentPartial!==null&&$incidentPartial[2]['autoRefresh']===true,'Incident-summary refresh enabled with dashboard');
 $pdo=new \PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION]);$db='ema_saw_pref_'.bin2hex(random_bytes(6));$pdo->exec('CREATE DATABASE `'.$db.'`');$pdo->exec('USE `'.$db.'`');
 try{$pdo->exec('CREATE TABLE users(id BIGINT UNSIGNED PRIMARY KEY) ENGINE=InnoDB');$pdo->exec('CREATE TABLE changelog_releases(version VARCHAR(40) PRIMARY KEY,title TEXT,summary TEXT,status VARCHAR(30),release_date DATE,additions TEXT,improvements TEXT,fixes TEXT,security_notes TEXT,is_public INT,is_pinned INT,created_at DATETIME,updated_at DATETIME)');require $root.'/app/Core/Database.php';\App\Core\Database::executeScript($pdo,file_get_contents($root.'/modules/situational-awareness/migrations/001_dashboard_configuration.sql'));for($i=0;$i<2;$i++)\App\Core\Database::executeScript($pdo,file_get_contents($root.'/modules/situational-awareness/migrations/004_dashboard_display_preferences.sql'));$cols=(int)$pdo->query("SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='situational_dashboards' AND COLUMN_NAME IN ('show_stale_notices','auto_refresh_enabled')")->fetchColumn();check($cols===2,'Preference migration creates both columns once');check((int)$pdo->query("SELECT COUNT(*) FROM changelog_releases WHERE version='Situational Awareness 0.5.1-alpha'")->fetchColumn()===1,'Preference migration changelog is repeatable');}finally{if(!preg_match('/\Aema_saw_pref_[a-f0-9]{12}\z/',$db))throw new \RuntimeException('Unexpected fixture database');$pdo->exec('DROP DATABASE `'.$db.'`');}
 echo "$count Situational Awareness preference checks passed. Synthetic rendering and disposable database only.\n";
}
