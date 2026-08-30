<?php
declare(strict_types=1);
namespace App\Core;
final class ModuleMigrator
{
 public static function pending(array $module):array{$files=glob($module['path'].'/migrations/*.sql')?:[];sort($files);$available=[];foreach($files as $file)$available[basename($file)]=$file;$applied=[];try{$s=Database::connection()->prepare('SELECT migration,checksum FROM module_migrations WHERE module_id=?');$s->execute([$module['id']]);foreach($s->fetchAll() as $row)$applied[$row['migration']]=$row['checksum'];}catch(\Throwable){}foreach($applied as $name=>$checksum){if(!isset($available[$name]))throw new HttpException(409,'Applied module migration is missing from disk: '.$name);if(!hash_equals($checksum,hash_file('sha256',$available[$name])))throw new HttpException(409,'Applied module migration checksum changed: '.$name);}return array_values(array_filter($files,fn($file)=>!isset($applied[basename($file)])));}
 public static function apply(array $module,int $userId):array{$done=[];foreach(self::pending($module) as $file){$sql=file_get_contents($file);Database::executeScript(Database::connection(),(string)$sql);Database::connection()->prepare('INSERT INTO module_migrations(module_id,migration,checksum,applied_by,applied_at) VALUES(?,?,?,?,NOW())')->execute([$module['id'],basename($file),hash_file('sha256',$file),$userId]);$done[]=basename($file);Audit::log('module.migration_applied','module',null,['module_id'=>$module['id'],'migration'=>basename($file)]);}return $done;}
}
