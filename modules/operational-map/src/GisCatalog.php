<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
final class GisCatalog
{
    public const DEFAULT_SOURCES=[
        'townships'=>['name'=>'Auglaize township boundaries','url'=>'https://gis.auglaizecounty.org/arcgis/rest/services/ArcGISOnline/Boundary/MapServer/17'],
        'roads'=>['name'=>'Auglaize road centerlines','url'=>'https://gis.auglaizecounty.org/arcgis/rest/services/ArcGISOnline/Roads/MapServer/1'],
        'parcels'=>['name'=>'Auglaize parcels','url'=>'https://gis.auglaizecounty.org/arcgis/rest/services/ArcGISOnline/Parcels/MapServer/0'],
    ];
    public static function normalizeDiscoveryUrl(string $url):string
    {
        $parts=parse_url(trim($url));$host=strtolower((string)($parts['host']??''));
        if(!is_array($parts)||($parts['scheme']??'')!=='https'||!preg_match('/^[a-z0-9.-]+$/',$host)||!str_contains($host,'.')||$host==='localhost'||filter_var($host,FILTER_VALIDATE_IP)!==false||isset($parts['user'])||isset($parts['pass'])||isset($parts['port'])||isset($parts['query'])||isset($parts['fragment']))throw new \InvalidArgumentException('Use a public HTTPS ArcGIS services URL without query parameters or credentials.');
        $path='/'.trim((string)($parts['path']??''),'/');
        if(!preg_match('#^(?:/[A-Za-z0-9_-]+)+/rest/services(?:/[A-Za-z0-9_.%~-]+)*$#i',$path))throw new \InvalidArgumentException('Enter an ArcGIS services directory, folder, service, or layer URL.');
        foreach(explode('/',$path) as $segment){$decoded=rawurldecode($segment);if(in_array($decoded,['.','..'],true)||str_contains($decoded,'/')||str_contains($decoded,chr(92))||preg_match('/[\x00-\x1f]/',$decoded))throw new \InvalidArgumentException('Invalid ArcGIS URL path.');}
        return 'https://'.$host.$path;
    }
    public static function normalizeServiceUrl(string $url):string
    {
        $url=self::normalizeDiscoveryUrl($url);
        if(!preg_match('#/(?:MapServer|FeatureServer)/[0-9]+$#',$url))throw new \InvalidArgumentException('Use a specific public ArcGIS MapServer or FeatureServer layer URL.');
        return $url;
    }
}
