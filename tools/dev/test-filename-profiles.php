<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/plugins/pager-audio/src/FilenameDecoder.php';
require dirname(__DIR__,2).'/plugins/pager-audio/src/FilenameProfiles.php';
use Plugins\PagerAudio\FilenameProfiles as P;
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
function evaluate(string $name,array $p):array{return P::evaluate($name,P::validate($p),'America/New_York','America/New_York');}
$name='Wapak_FD_EMS_2026-09-11_22-37-53_Laptop2_980c0f.mp3';
$p=P::defaults();check(evaluate($name,$p)['status']==='unmatched','Tone Sentry opt-in default');
check(evaluate('Wapak_FD_EMS_2026_09_11_22_37_53.mp3',$p)['status']==='matched','Legacy enabled default');
$p[1]['enabled']=1;check(evaluate($name,$p)['parsed']['receiver']==='Laptop2','Enabled Tone Sentry exact example');
$p[1]['receiver']='Laptop3';check(evaluate($name,$p)['status']==='unmatched','Receiver filter enforced');
$p[1]['receiver']='laptop2';check(evaluate($name,$p)['status']==='matched','Receiver filter case-insensitive');
$p[1]['timezone']='UTC';check(evaluate($name,$p)['parsed']['paged_at']->format('H:i:s')==='18:37:53','Per-profile timezone used');
$custom=['name'=>'Custom receiver','format'=>'custom','template'=>'{receiver}-{agency}-{year}{month}{day}-{hour}{minute}{second}-{id}.mp3','receiver'=>'Laptop2','timezone'=>'America/New_York','enabled'=>1];
$r=evaluate('Laptop2-Wapak_FD_EMS-20260911-223753-abcd.mp3',[$custom]);check($r['status']==='matched'&&$r['parsed']['agency_name']==='Wapak FD EMS','Custom declarative template');
$custom['template']='{agency}_{year}-{month}-{day}_{hour}-{minute}-{second}_{receiver}_{id}.mp3';
$p[1]['timezone']='';$p[1]['receiver']='';check(evaluate($name,[$p[1],$custom])['status']==='ambiguous','Overlapping profiles never first-match');
check(evaluate('FD_2026-11-01_01-30-00.mp3',[$p[1]])['status']==='ambiguous_time','Repeated DST hour requires review');
check(evaluate('FD_2026-03-08_02-30-00.mp3',[$p[1]])['status']==='unmatched','Nonexistent DST time rejected');
check(evaluate($name,[])['status']==='unmatched','All-disabled/empty configuration fails closed');
$rules=[['id'=>1,'filename_key'=>'Wapak_FD_EMS'],['id'=>2,'filename_key'=>'Wapak FD EMS'],['id'=>3,'filename_key'=>'Other']];
check(count(P::matchingRules('wapak__fd ems',$rules))===2,'Normalized duplicate rules detected');
check(count(P::matchingRules('Other',$rules))===1,'Unique agency matching');
foreach(['{agency}_{year}.mp3','{agency}_{year}{month}{day}{hour}{minute}{second}_{agency}.mp3','../{agency}_{year}{month}{day}{hour}{minute}{second}.mp3','{agency}_{year}{month}{day}{hour}{minute}{second}_{code}.mp3'] as $bad){$caught=false;try{P::pattern($bad);}catch(InvalidArgumentException){$caught=true;}check($caught,'Invalid template rejected');}
$duplicate=$p[1];$duplicate['name']='Duplicate';$caught=false;try{P::validate([$p[1],$duplicate]);}catch(InvalidArgumentException){$caught=true;}check($caught,'Identical enabled profiles rejected');
$controller=file_get_contents(dirname(__DIR__,2).'/plugins/pager-audio/src/Controllers/FilenameProfileController.php');
check(str_contains($controller,'Auth::isSystemAdmin()')&&str_contains($controller,'Csrf::verify()'),'Controller has admin and CSRF gates');
check(strpos($controller,"if(\$action==='preview')")<strpos($controller,'Settings::set('),'Preview returns before settings mutation');
