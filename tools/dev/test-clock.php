<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/app/Core/Clock.php';
use App\Core\Clock;
function expect(bool $ok,string $label):void { if(!$ok)throw new RuntimeException($label); echo "PASS $label\n"; }
foreach([
 ['America/New_York','2026-01-15T12:00:00Z','-05:00'],
 ['America/New_York','2026-07-15T12:00:00Z','-04:00'],
 ['America/New_York','2026-03-08T06:59:59Z','-05:00'],
 ['America/New_York','2026-03-08T07:00:00Z','-04:00'],
 ['America/New_York','2026-11-01T05:59:59Z','-04:00'],
 ['America/New_York','2026-11-01T06:00:00Z','-05:00'],
 ['America/Phoenix','2026-07-15T12:00:00Z','-07:00'],
 ['Asia/Kathmandu','2026-07-15T12:00:00Z','+05:45'],
 ['Australia/Adelaide','2026-01-15T12:00:00Z','+10:30'],
 ['Pacific/Kiritimati','2026-01-15T12:00:00Z','+14:00'],
 ['UTC','2026-07-15T12:00:00Z','+00:00'],
] as [$name,$date,$offset]) expect(Clock::offset($name,new DateTimeImmutable($date))===$offset,"$name $date $offset");
foreach(['invalid','-04:00','EST',''] as $bad){$rejected=false;try{Clock::timezone($bad);}catch(InvalidArgumentException){$rejected=true;}expect($rejected,'Reject timezone '.$bad);}
require dirname(__DIR__,2).'/app/Core/Config.php';
App\Core\Config::merge(['app'=>['timezone'=>'America/New_York']]);
require dirname(__DIR__,2).'/plugins/pager-audio/src/PagerScanner.php';
$scanner=new Plugins\PagerAudio\PagerScanner();
$parse=new ReflectionMethod($scanner,'parse');
$parsed=$parse->invoke($scanner,'Minster_FD_2026_08_21_16_08_33.mp3','America/New_York');
expect($parsed['paged_at']->format('Y-m-d H:i:s')==='2026-08-21 16:08:33','Filename event time retained');
$other=$parse->invoke($scanner,'Minster_FD_2026_08_21_13_08_33.mp3','America/Los_Angeles');
expect($other['paged_at']->format('Y-m-d H:i:s')==='2026-08-21 16:08:33','Recorder timezone converted to application timezone');
expect($parse->invoke($scanner,'Minster_FD_2026_02_30_13_08_33.mp3','America/New_York')===null,'Invalid filename date rejected');
