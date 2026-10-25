<?php
declare(strict_types=1);
namespace App\Core {
class Csrf{public static function field():string{return '<input name="csrf" value="fixture" type="hidden">';}}
class Url{public static function to(string $path):string{return 'http://file-review.test/'.$path;}}
class View{public static function e(mixed $v):string{return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}}
class Auth{public static function can(string $p):bool{return false;}}
class ModuleRegistry{public static function enabled():array{return [];}public static function available():array{return [];}}
}
namespace {
require __DIR__.'/../../app/Core/HttpException.php';require __DIR__.'/../../modules/operational-map/src/MapData.php';require __DIR__.'/../../modules/operational-map/src/ImportLabelReview.php';
$rows=[];foreach([[-84.5,-84.4],[-84.4,-84.3]] as $i=>$extent){$rows[]=['id'=>34+$i,'source_row_number'=>$i+1,'name'=>$i?'Boundary B':'Opaque record 34','status'=>'pending','geometry_type'=>'Polygon','geometry_json'=>json_encode(['type'=>'Polygon','coordinates'=>[[[$extent[0],40.5],[$extent[1],40.5],[$extent[1],40.6],[$extent[0],40.6],[$extent[0],40.5]]]]),'properties_json'=>json_encode(['NAME'=>$i?'Township B':'Township A','ZERO'=>0,'BOOL'=>false,'missing'=>null,'malicious'=>'</script><script>alert(99)</script>']),'vertex_count'=>5,'folder_path'=>null,'error_message'=>null];}
$collection=$rows[0];$collection['id']=36;$collection['source_row_number']=3;$collection['name']='Mixed geometry';$collection['geometry_type']='GeometryCollection';$collection['geometry_json']=json_encode(['type'=>'GeometryCollection','geometries'=>[['type'=>'Point','coordinates'=>[-84.35,40.55]],['type'=>'LineString','coordinates'=>[[-84.35,40.55],[-84.34,40.56]]]]]);$rows[]=$collection;
$import=['id'=>1,'workspace_id'=>1,'workspace_name'=>'Test map','owner_name'=>'Agency A','source_name'=>'boundaries.geojson','status'=>'staged','reviewed_at'=>null,'error_count'=>0,'destination_type'=>'layer','document_name'=>'Test boundaries','organization_name'=>'Agency A','incident_id'=>null,'incident_number'=>null,'visibility'=>'organization','default_category'=>'reference'];
$categories=['reference'=>'Reference'];$visibilities=\Modules\OperationalMap\MapData::visibilities();$labelFields=['__source_name','NAME','ZERO','BOOL','missing'];$organizations=[];
foreach(['workspace-import-review','import-review'] as $template){$categories=$template==='workspace-import-review'?['reference'=>'Reference']:['reference'=>['label'=>'Reference','color'=>'#0d6efd']];ob_start();require __DIR__.'/../../modules/operational-map/Views/'.$template.'.php';$html=ob_get_clean();if(!str_contains($html,'file-review-map')||str_contains($html,'</script><script>alert(99)'))throw new RuntimeException('Missing preview or unsafe inline JSON');file_put_contents(__DIR__.'/../../outputs/'.$template.'-fixture.html','<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"><main class="container">'.$html.'</main>');}
$validRows=array_fill(0,501,$rows[0]);ob_start();require __DIR__.'/../../modules/operational-map/Views/file-review-map.php';$bounded=ob_get_clean();if(count($previewFeatures)!==500||$previewSkipped!==1)throw new RuntimeException('Unbounded preview');
$validRows=[['id'=>1,'source_row_number'=>1,'name'=>'Invalid geometry','geometry_json'=>'{}','properties_json'=>'{}']];ob_start();require __DIR__.'/../../modules/operational-map/Views/file-review-map.php';ob_end_clean();if(count($previewFeatures)!==0||$previewSkipped!==1)throw new RuntimeException('Invalid geometry not skipped');
echo "File review rendering, safe embedded data, feature cap and invalid geometry checks passed.\n";
}
