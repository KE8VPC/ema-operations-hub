<?php
declare(strict_types=1);
namespace App\Core;

final class SiteIdentity
{
    public static function name():string
    {
        $name=trim((string)Config::get('app.name','OPSHUB'));
        return $name!==''?$name:'OPSHUB';
    }
    /** Replace only untouched legacy defaults; explicit agency/site branding stays intact. */
    public static function legacyLabel(string $value):string
    {
        return in_array(trim($value),['EMA Operations Hub','Operations Hub'],true)?self::name():$value;
    }
}
