<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {public static function user():?array{global $argv;return (int)$argv[1]>0?['id'=>(int)$argv[1],'organization_id'=>(int)$argv[2]]:null;}public static function can(string $p):bool{return true;}}
 final class Config {public static function get(string $key,mixed $default=null):mixed{return ['app.key'=>'fixture-key','app.base_path'=>'/fixture'][$key]??$default;}}
 final class Url {public static function to(string $path):string{global $argv;return $argv[3].'/fixture/'.$path;}}
 final class Csrf {public static function field():string{return '<input type="hidden" name="_csrf" value="fixture">';}}
 final class ModuleRegistry {public static function available():array{return [];}}
}
namespace {
 if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
 define('ROOT_PATH',dirname(__DIR__,3));require ROOT_PATH.'/app/Core/View.php';require ROOT_PATH.'/app/Core/FieldBrowserContext.php';
 echo '<!doctype html><html><head><meta charset="utf-8">';require ROOT_PATH.'/app/Views/partials/field-browser-context.php';echo '</head><body>';
 if((int)$argv[1]>0){$incidents=[['id'=>123,'incident_number'=>'FIXTURE','name'=>'Fictional field incident','organization_name'=>'Fixture agency']];$devices=[['device_uuid'=>'device-'.$argv[1].'-'.$argv[2],'label'=>'Fixture device','offline_authorized_until'=>'2099-01-01']];require ROOT_PATH.'/modules/damage-assessment/Views/field.php';}else echo '<h1>Signed out fixture</h1>';
 echo '</body></html>';
}
