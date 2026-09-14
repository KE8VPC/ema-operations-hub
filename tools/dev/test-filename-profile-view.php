<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/app/bootstrap.php';
require ROOT_PATH.'/plugins/pager-audio/src/FilenameDecoder.php';
require ROOT_PATH.'/plugins/pager-audio/src/FilenameProfiles.php';
use Plugins\PagerAudio\FilenameProfiles;
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
App\Core\Config::merge(['app'=>['base_url'=>'https://example.invalid/EOCHUB','base_path'=>'/EOCHUB']]);
$profiles=FilenameProfiles::defaults();$profiles[1]['enabled']=1;$profiles[1]['name']='<script>alert(1)</script>';
$sample='Wapak_FD_EMS_2026-09-11_22-37-53_Laptop2_980c0f.mp3';
$preview=FilenameProfiles::evaluate($sample,$profiles,'America/New_York','America/New_York');$rules=[];
ob_start();require ROOT_PATH.'/plugins/pager-audio/Views/filename-profiles.php';$html=ob_get_clean();
check(str_contains($html,'&lt;script&gt;')&&!str_contains($html,'<script>alert'),'Profile label escaped');
check(str_contains($html,'https://example.invalid/EOCHUB/admin/pager-audio/filename-profiles'),'Form retains configured installation path');
check(str_contains($html,'name="_csrf"')&&str_contains($html,'Preview filename')&&str_contains($html,'Save profiles'),'CSRF and distinct preview/save controls');
check(str_contains($html,'Wapak FD EMS')&&str_contains($html,'Laptop2')&&str_contains($html,'980c0f'),'Decoded fields rendered');
check(str_contains($html,'pending agency mapping'),'Unmapped preview is explicit');
$preview=['status'=>'ambiguous_time','parsed'=>null,'matches'=>['Tone Sentry']];
ob_start();require ROOT_PATH.'/plugins/pager-audio/Views/filename-profiles.php';$html=ob_get_clean();
check(str_contains($html,'Repeated daylight-saving hour'),'Ambiguous timestamp preview explains review');
