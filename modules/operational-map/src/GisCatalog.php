<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
final class GisCatalog
{
    public const LAYERS=[
        'townships'=>['name'=>'Auglaize township boundaries','path'=>'Boundary/MapServer/17'],
        'roads'=>['name'=>'Auglaize road centerlines','path'=>'Roads/MapServer/1'],
        'parcels'=>['name'=>'Auglaize parcels','path'=>'Parcels/MapServer/0'],
    ];
    public static function url(string $key):string
    {
        if(!isset(self::LAYERS[$key]))throw new \InvalidArgumentException('Select a catalog layer.');
        return 'https://gis.auglaizecounty.org/arcgis/rest/services/ArcGISOnline/'.self::LAYERS[$key]['path'];
    }
}
