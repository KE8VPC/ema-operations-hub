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
    public static function normalizeServiceUrl(string $url):string
    {
        $url=trim($url);$parts=parse_url($url);
        if(!is_array($parts)||($parts['scheme']??'')!=='https'||strtolower((string)($parts['host']??''))!=='gis.auglaizecounty.org'||isset($parts['user'])||isset($parts['pass'])||isset($parts['port'])||isset($parts['query'])||isset($parts['fragment']))throw new \InvalidArgumentException('Use an HTTPS layer URL from gis.auglaizecounty.org.');
        $path='/'.trim((string)($parts['path']??''),'/');
        if(!preg_match('#^/arcgis/rest/services/(?:[A-Za-z0-9_.-]+/)*(?:MapServer|FeatureServer)/[0-9]+$#',$path))throw new \InvalidArgumentException('Use a specific public ArcGIS MapServer or FeatureServer layer URL.');
        return 'https://gis.auglaizecounty.org'.$path;
    }
}
