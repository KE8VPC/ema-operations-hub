<?php
declare(strict_types=1);
namespace App\Core;
final class ThemeRegistry
{
 public static function active():array{$id=(string)Config::get('app.theme','default');if(!preg_match('/^[a-z][a-z0-9-]{1,99}$/',$id))$id='default';$file=ROOT_PATH.'/themes/'.$id.'/theme.json';if(!is_file($file))return self::fallback('Configured theme was not found.');try{$data=json_decode((string)file_get_contents($file),true,16,JSON_THROW_ON_ERROR);if(($data['id']??null)!==$id||empty($data['name'])||empty($data['version']))throw new \RuntimeException('Theme manifest is invalid.');$min=$data['minimum_core_version']??'0.0.0';$max=$data['maximum_core_version']??null;if(!version_compare(Migrations::APP_VERSION,$min,'>=')||($max&&version_compare(Migrations::APP_VERSION,$max,'>')))throw new \RuntimeException('Theme is incompatible with this Core version.');$data['path']=dirname($file);$data['compatible']=true;return $data;}catch(\Throwable $e){ErrorHandler::log($e,'theme-'.$id);return self::fallback($e->getMessage());}}
 private static function fallback(string $error):array{return ['id'=>'core-fallback','name'=>'Core fallback','version'=>Migrations::APP_VERSION,'path'=>ROOT_PATH.'/app/Views/layouts','compatible'=>true,'error'=>$error];}
}
