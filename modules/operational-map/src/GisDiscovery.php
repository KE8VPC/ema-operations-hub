<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
final class GisDiscovery
{
    public static function entries(string $url,array $data):array
    {
        $url=GisCatalog::normalizeDiscoveryUrl($url);$root=preg_replace('#(/rest/services).*$#i','$1',$url);$entries=[];
        $add=static function(string $name,string $link,string $kind,bool $layer=false)use(&$entries):void{$link=GisCatalog::normalizeDiscoveryUrl($link);$entries[]=['name'=>$name,'url'=>$link,'kind'=>$kind,'layer'=>$layer];};
        foreach($data['folders']??[] as $folder)if(is_string($folder)&&$folder!=='')$add($folder,$url.'/'.rawurlencode($folder),'Folder');
        foreach($data['services']??[] as $service)if(in_array($service['type']??'',['MapServer','FeatureServer'],true)){
            $name=(string)$service['name'];$path=implode('/',array_map('rawurlencode',explode('/',$name)));$add($name,$root.'/'.$path.'/'.$service['type'],'Service');
        }
        foreach($data['layers']??[] as $layer){$id=$layer['id']??null;if(!is_int($id)||$id<0)continue;$group=!empty($layer['subLayerIds'])||($layer['type']??'')==='Group Layer';$add((string)($layer['name']??'Layer '.$id),$url.'/'.$id,$group?'Group layer':'Data layer',!$group);}
        if(preg_match('#/(MapServer|FeatureServer)/[0-9]+$#',$url)&&isset($data['fields']))$add((string)($data['name']??'Selected layer'),$url,'Data layer',true);
        return $entries;
    }
}
