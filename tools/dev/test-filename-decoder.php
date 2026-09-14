<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/plugins/pager-audio/src/FilenameDecoder.php';
use Plugins\PagerAudio\FilenameDecoder;
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
function decode(string $name):?array{return FilenameDecoder::decode($name,'America/New_York','America/New_York');}
$name='Wapak_FD_EMS_2026-09-11_22-37-53_Laptop2_980c0f.mp3';
$result=decode($name);
check($result!==null && $result['format']==='tone-sentry','Exact Tone Sentry example recognized');
check($result['agency_name']==='Wapak FD EMS' && $result['agency_key']==='Wapak_FD_EMS','Agency extraction and normalization');
check($result['receiver']==='Laptop2' && $result['recording_id']==='980c0f','Receiver and short ID separated');
check($result['paged_at']->format('Y-m-d H:i:s P')==='2026-09-11 22:37:53 -04:00','Configured recording time retained');
check($result['file_name']===$name,'Original filename preserved');
$legacy=decode('Wapak_FD_EMS_2026_09_11_22_37_53.mp3');
check($legacy!==null && $legacy['format']==='twotonedetect' && $legacy['paged_at']==$result['paged_at'],'Legacy format compatibility');
$uuid=decode('Minster EMS_2026-09-10_20-36-08_664c71c3-9b20-4159-803c-85eff57ee8d3.mp3');
check($uuid!==null && $uuid['receiver']===null && $uuid['recording_id']==='664c71c3-9b20-4159-803c-85eff57ee8d3','UUID without receiver');
$plain=decode('Minster EMS_2026-09-10_20-36-08.mp3');
check($plain!==null && $plain['recording_id']===null,'Timestamp-only filename');
check(FilenameDecoder::normalizeAgency(' Minster__EMS ')==='Minster EMS','Underscore and whitespace equivalence');
check(decode('FD_2024-02-29_12-00-00.MP3')!==null,'Valid leap date and uppercase extension');
foreach(['FD_2026-02-29_12-00-00.mp3','FD_2026-09-11_24-00-00.mp3','FD_2026-03-08_02-30-00.mp3','FD_2026-13-11_12-00-00.mp3','FD_2026-09-11_22-37-53_extra_receiver_id.mp3','../'.$name,$name."\n",'___2026-09-11_22-37-53.mp3',$name.'.php'] as $bad){check(decode($bad)===null,'Reject invalid/unsupported filename: '.json_encode($bad));}
$utc=FilenameDecoder::decode($name,'America/New_York','UTC');
check($utc['paged_at']->format('Y-m-d H:i:s')==='2026-09-12 02:37:53','Source to application timezone conversion');
$thrown=false;try{FilenameDecoder::decode($name,'Not/AZone','UTC');}catch(Throwable){$thrown=true;}check($thrown,'Invalid timezone is explicit');
