<?php
declare(strict_types=1);
define('ROOT_PATH',dirname(__DIR__,2));
require ROOT_PATH.'/app/Core/HttpException.php';
require ROOT_PATH.'/modules/operational-map/src/MapData.php';
require ROOT_PATH.'/modules/operational-map/src/KmlParser.php';
require ROOT_PATH.'/modules/cocorahs/src/CoCoRaHSImporter.php';
require ROOT_PATH.'/modules/utility-outages/src/Providers.php';
use Modules\OperationalMap\KmlParser;
use Modules\CoCoRaHS\CoCoRaHSImporter;
use Modules\UtilityOutages\Providers;
$checks=0;$loads=[];
$check=static function(bool $ok,string $label)use(&$checks):void{if(!$ok)throw new RuntimeException($label);$checks++;};
$previous=libxml_get_external_entity_loader();
libxml_set_external_entity_loader(static function($public,$system,$context)use(&$loads){$loads[]=$system;return null;});
$kml=static function(string $body):array{$path=tempnam(sys_get_temp_dir(),'opshub-xml-');try{file_put_contents($path,$body);return (new KmlParser())->parse($path);}finally{if(is_file($path))unlink($path);}};
$reject=static function(callable $parse,string $body)use($check):void{$rejected=false;try{$parse($body);}catch(App\Core\HttpException|InvalidArgumentException|RuntimeException){$rejected=true;}$check($rejected,'Unsafe input rejected');};
try{
 $ordinary='<kml xmlns="http://www.opengis.net/kml/2.2"><Document><Placemark><name>Control</name><Point><coordinates>1,1</coordinates></Point></Placemark></Document></kml>';
 $check($kml($ordinary)['feature_count']===1,'Ordinary KML still parses');
 $check(CoCoRaHSImporter::parse('<Cocorahs><DailyPrecipReports/></Cocorahs>','ZZ','AA')===[],'Empty valid CoCoRaHS report remains empty');
 $parsers=[$kml,static fn($body)=>CoCoRaHSImporter::parse($body,'ZZ','AA'),static fn($body)=>Providers::parse('aes',$body)];
 foreach($parsers as $parse){
  foreach(['<!DOCTYPE x [<!ENTITY e SYSTEM "file:///never-read-opshub-secret">]><x>&e;</x>','<!DOCTYPE x SYSTEM "https://never-connect.example.invalid/dtd"><x/>','<!DOCTYPE x [<!ENTITY a "expanded"><!ENTITY b "&a;&a;&a;">]><x>&b;</x>'] as $body)$reject($parse,$body);
  $reject($parse,str_repeat('x',5242881));
 }
 // UTF-16 can evade byte-oriented declaration scans. Without entity expansion,
 // libxml must still never invoke an external loader or return the entity body.
 $encoded='<?xml version="1.0" encoding="UTF-16"?><!DOCTYPE kml [<!ENTITY e SYSTEM "file:///never-read-opshub-secret">]><kml xmlns="http://www.opengis.net/kml/2.2"><Document><Placemark><name>&e;</name><Point><coordinates>1,1</coordinates></Point></Placemark></Document></kml>';
 $body="\xFF\xFE".mb_convert_encoding($encoded,'UTF-16LE','UTF-8');
 try{$result=$kml($body);$check(!str_contains(json_encode($result,JSON_THROW_ON_ERROR),'never-read-opshub-secret'),'Encoded entity does not become imported data');}catch(App\Core\HttpException){$check(true,'Encoded input safely rejected');}
 $check($loads===[],'No external entity loader invoked');
}finally{libxml_set_external_entity_loader($previous);}
echo "$checks XML import security checks passed through actual parsers; no external reads/provider requests.\n";
