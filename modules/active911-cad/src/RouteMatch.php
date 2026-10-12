<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class RouteMatch
{
    public const LABELS=['agency'=>'Provider agency','pagegroup'=>'WS value in description','dispatch_label'=>'Bracketed dispatch label','unit'=>'Individual dispatched unit','details'=>'Phrase in description','cad_code'=>'Provider call type (legacy)','fallback'=>'All other calls'];

    public static function units(string $text):array
    {
        return array_values(array_unique(array_filter(array_map('trim',preg_split('/[,;\r\n]+/u',$text)?:[]),static fn($v)=>$v!=='')));
    }

    public static function matches(string $kind,string $expected,array $values):bool
    {
        $expected=trim($expected);if($expected==='')return false;
        if($kind==='unit'){
            foreach(self::units((string)($values['unit']??'')) as $unit)if(mb_strtolower($unit)===mb_strtolower($expected))return true;
            return false;
        }
        $details=(string)($values['details']??'');
        if($kind==='details')return mb_stripos($details,$expected)!==false;
        if($kind==='dispatch_label'){
            // Only a standalone bracketed heading, never a timestamped narrative.
            $expected=trim($expected,'[] ');
            return $expected!==''&&preg_match('/(?:^|[\r\n])\h*\['.preg_quote($expected,'/').'\]\h*(?=[\r\n]|$)/iu',$details)===1;
        }
        $actual=$values[$kind]??null;
        return $actual!==null&&mb_strtolower(trim((string)$actual))===mb_strtolower($expected);
    }
}
