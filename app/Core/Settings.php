<?php
declare(strict_types=1);
namespace App\Core;
final class Settings
{
 private static ?array $cache=null;
 public static function get(string $key,mixed $default=null):mixed{if(self::$cache===null){self::$cache=[];try{foreach(Database::connection()->query('SELECT setting_key,setting_value FROM app_settings')->fetchAll() as $row)self::$cache[$row['setting_key']]=$row['setting_value'];}catch(\Throwable){}}return self::$cache[$key]??$default;}
 public static function set(string $key,string $value,?int $userId):void{Database::connection()->prepare('INSERT INTO app_settings(setting_key,setting_value,updated_by,updated_at) VALUES(?,?,?,NOW()) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value),updated_by=VALUES(updated_by),updated_at=NOW()')->execute([$key,$value,$userId]);if(Database::connection()->inTransaction())self::$cache=null;elseif(self::$cache!==null)self::$cache[$key]=$value;}
}
