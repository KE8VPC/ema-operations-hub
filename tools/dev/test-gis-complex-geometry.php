<?php
 declare(strict_types=1);
 require __DIR__.'/../../modules/operational-map/src/GisProtocol.php';
 use Modules\OperationalMap\GisProtocol;
 function check(bool $ok,string $message):void{if(!$ok)throw new RuntimeException($message);}
 $ring=[];for($i=0;$i<128519;$i++)$ring[]=[-84.400000123+$i*.000000001,40.500000123];$ring[]=$ring[0];
 $feature=['type'=>'Feature','id'=>12,'properties'=>['OBJECTID'=>12],'geometry'=>['type'=>'Polygon','coordinates'=>[$ring]]];
 $json=GisProtocol::batch(['type'=>'FeatureCollection','features'=>[$feature]],[12],'OBJECTID')[12];
 check(strlen($json)>2*1024*1024,'Fixture exceeds old byte cap');check(json_decode($json,true)['geometry']===$feature['geometry'],'Detailed geometry preserved exactly');
 $bad=$feature;$bad['geometry']['coordinates']=[[[181,40],[0,0],[0,1],[181,40]]];
 try{GisProtocol::batch(['type'=>'FeatureCollection','features'=>[$bad]],[12],'OBJECTID');throw new LogicException('Invalid coordinate accepted');}catch(RuntimeException $e){check(str_contains($e->getMessage(),'Source record 12: Invalid WGS84'),'Coordinate diagnosis names source record');}
 $bad=$feature;$bad['geometry']['coordinates']=[array_fill(0,GisProtocol::MAX_VERTICES+1,[-84,40])];
 try{GisProtocol::batch(['type'=>'FeatureCollection','features'=>[$bad]],[12],'OBJECTID');throw new LogicException('Vertex cap bypassed');}catch(RuntimeException $e){check(str_contains($e->getMessage(),'250,000-point'),'Vertex cap diagnosis distinct');}
 unset($ring,$feature,$bad,$json);
 if(isset($argv[1])){$data=json_decode(file_get_contents($argv[1]),true,64,JSON_THROW_ON_ERROR);$ids=array_map(fn($f)=>$f['properties']['OBJECTID'],$data['features']);$original=hash('sha256',json_encode($data['features'][2]['geometry']));$result=GisProtocol::batch($data,$ids,'OBJECTID');unset($data);check(count($result)===9,'Live failing batch accepted');check(hash('sha256',json_encode(json_decode($result[12],true)['geometry']))===$original,'Live record 12 preserved exactly');}
 echo "Complex GIS geometry, byte cap and invalid coordinate checks passed.\n";
