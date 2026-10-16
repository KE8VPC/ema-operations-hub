<?php
declare(strict_types=1);
namespace App\Core {
 final class Auth {public static function check():bool{return false;}}
 final class ModuleRegistry {public static function enabled():array{return [];}public static function available():array{return [];}}
 final class Url {public static function to(string $path):string{return '/ema/'.$path;}}
 final class View {public static function e(mixed $value):string{return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}}
}
namespace {
 $root=dirname(__DIR__,2);$count=0;
 function check(bool $condition,string $label):void{global $count;if(!$condition)throw new \RuntimeException($label);++$count;echo "PASS $label\n";}
 $values=['enabled'=>'1','title'=>'EMA public information','eyebrow'=>'Public information','introduction'=>'Current public information','notice_title'=>'','notice_text'=>'','show_eoc'=>'0','eoc_level'=>'','eoc_summary'=>'','eoc_color'=>'#000000','eoc_verified_at'=>'','show_weather'=>'0','weather_location'=>'','weather_summary'=>'','weather_updated_at'=>'','contact_phone'=>'','contact_email'=>'','contact_website'=>'','preparedness_url'=>''];
 $branding=null;$formalPublicStatus=null;$formalStatusConfigured=false;
 $weatherFeed=['enabled'=>true,'message'=>'','alerts'=>[['severity'=>'Severe','event_name'=>'Severe Thunderstorm Warning','headline'=>'Storm warning','area_description'=>'Auglaize County','ends_at'=>null,'expires_at'=>'2026-09-19 18:00:00','description'=>"* WHAT...Flash flooding caused by excessive rainfall continues to be\n\npossible.\n\n* WHERE...Portions of northern Indiana, including the following\n\nareas. <script>alert('x')</script>",'instruction'=>"Move indoors & stay away\n\nfrom windows.",'source_url'=>'https://api.weather.gov/alerts/urn:oid:test']]];
 ob_start();require $root.'/app/Views/public-home.php';$html=ob_get_clean();
 check(str_contains($html,'>Show details</summary>'),'Public alert exposes an in-page details control');
 check(str_contains($html,'<h4 class="h6">Description</h4>')&&str_contains($html,'* WHAT...Flash flooding caused by excessive rainfall continues to be possible.'),'Hard-wrapped NWS description is reflowed');
 check(str_contains($html,'</p><p class="mb-2">* WHERE...'),'Labeled NWS sections remain separate paragraphs');
 check(str_contains($html,'Safety instructions')&&str_contains($html,'Move indoors &amp; stay away'),'NWS safety instructions are displayed and escaped');
 check(!str_contains($html,"<script>alert('x')</script>")&&str_contains($html,'&lt;script&gt;'),'Provider markup cannot execute');
 check(!str_contains($html,'api.weather.gov/alerts/urn:oid:test'),'Raw per-alert API URL is not exposed publicly');
 check(str_contains($html,'https://www.weather.gov/alerts')&&str_contains($html,'View active alerts on Weather.gov'),'Human-readable official alerts link is provided');
 check(!str_contains($html,'<br'),'Source line breaks do not force narrow browser wrapping');
 echo "$count public weather-alert detail checks passed.\n";
}
