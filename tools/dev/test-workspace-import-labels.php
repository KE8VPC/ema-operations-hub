<?php
declare(strict_types=1);
require __DIR__.'/../../app/Core/HttpException.php';
require __DIR__.'/../../modules/operational-map/src/ImportLabelReview.php';
use Modules\OperationalMap\ImportLabelReview as Review;
function check(bool $ok,string $message):void { if(!$ok)throw new RuntimeException($message); }
$row=['name'=>'Original point','properties_json'=>json_encode(['ROAD'=>'Main St','EMPTY'=>null,'ZERO'=>0,'BOOL'=>false,'nested'=>['value'=>'keep']])];
check(in_array('EMPTY',Review::fields([$row]),true),'Null-valued fields must be selectable');
check(!in_array('nested',Review::fields([$row]),true),'Nested objects must not become labels');
$result=Review::apply($row,'ROAD','ZERO','','',[]);
check($result['name']==='Main St'&&$result['detail']==='0','Source labels and zero must display');
$result=Review::apply($row,'EMPTY','BOOL','Manual point','Manual detail',[['key'=>'Entrance','value'=>'North']]);
check($result['name']==='Manual point'&&$result['detail']==="Manual detail\nEntrance: North",'Manual fields must display');
check($result['provenance']['source_properties']['nested']['value']==='keep','Original nested data must remain');
check(Review::apply($row,'EMPTY','','','',[])['name']==='Original point','Missing source label must fall back');
foreach([[['key'=>'Only name','value'=>'']],[['key'=>'Same','value'=>'a'],['key'=>'Same','value'=>'b']]] as $extra){
    $rejected=false;try{Review::apply($row,'ROAD','','','',$extra);}catch(\App\Core\HttpException){$rejected=true;}check($rejected,'Incomplete or duplicate extra fields must fail');
}
$rejected=false;try{Review::apply($row,'ROAD','',str_repeat('a',191),'',[]);}catch(\App\Core\HttpException){$rejected=true;}check($rejected,'Overlong manual label must fail');
check(Review::apply(['name'=>'Original','properties_json'=>'{}'],'__source_name','',str_repeat('é',190),'',[])['name']===str_repeat('é',190),'Unicode label must remain valid');
echo "Workspace import label checks passed.\n";
