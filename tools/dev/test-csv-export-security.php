<?php
declare(strict_types=1);
// Exercises real exporter wrappers and PHP CSV serialization, not spreadsheet execution.
$root=dirname(__DIR__,2);
require $root.'/app/Core/Csv.php';
$sourceRoot=$argv[1]??$root;
$controllers=[
 ['reports-analytics','ReportController','ReportsAnalytics',false],
 ['eoc-coordination','EocController','EocCoordination',false],
 ['damage-assessment','DamageAssessmentController','DamageAssessment',true],
 ['emergency-response-guidebook','ErgController','EmergencyResponseGuidebook',true],
 ['safety-references','SafetyReferenceController','SafetyReferences',true],
];
$checks=0;$failures=[];
$dangerous=['=1+1','+SUM(1,2)','-SUM(1,2)','@SUM(1,2)',"\t=1+1","\r=1+1","\n=1+1"," \t-84","\t123","  =1+1","\x01=1+1","\x7f@SUM(1,2)","\x00\x01 =1+1",'＝1+1','＋1+1','－1+1','＠SUM(1,2)'," =\xff", "\tjust text"];
$ordinary=[null,'','Normal text','Station 1017','Line one'."\n".'Line two','Road, intersection','Quoted "name"',"Already 'quoted",'Rivière',"\xfftext",0,12.5];
$numbers=['-84.3772546','+12','-1e3','  -12.5  '];
foreach($controllers as [$module,$name,$namespace,$numeric]){
 require $sourceRoot.'/modules/'.$module.'/src/Controllers/'.$name.'.php';
 $class='Modules\\'.$namespace.'\\Controllers\\'.$name;
 $object=(new ReflectionClass($class))->newInstanceWithoutConstructor();$method=new ReflectionMethod($class,'csvCell');
 foreach([...array_map(fn($v)=>[$v,"'".$v],$dangerous),...array_map(fn($v)=>[$v,(string)($v??'')],$ordinary),...array_map(fn($v)=>[$v,$numeric?$v:"'".$v],$numbers)] as [$value,$expected]){
  $actual=$method->invoke($object,$value);$checks++;
  if($actual!==$expected)$failures[]=$name.' input '.bin2hex((string)$value);
  $stream=fopen('php://temp','w+b');fputcsv($stream,[$actual,'neighbor, "quoted"'],',','"','');rewind($stream);$row=fgetcsv($stream,null,',','"','');fclose($stream);$checks++;
  if($row!==[$expected,'neighbor, "quoted"'])$failures[]=$name.' CSV round trip '.bin2hex((string)$value);
 }
}
if($failures){fwrite(STDERR,count($failures)." CSV checks failed of $checks: ".implode('; ',array_slice($failures,0,8))."\n");exit(1);}
echo "$checks CSV exporter wrapper and serialization checks passed. Spreadsheet application execution not tested.\n";
