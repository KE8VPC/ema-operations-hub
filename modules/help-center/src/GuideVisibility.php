<?php
declare(strict_types=1);
namespace Modules\HelpCenter;
use App\Core\{Auth,ModuleRegistry};
final class GuideVisibility
{
    public static function available(array $guide,array $enabled):bool
    {
        $permission=(string)($guide['permission']??'');if($permission!==''&&!Auth::can($permission))return false;
        if(isset($guide['module']))return isset($enabled[$guide['module']]);
        if(isset($guide['modules_any'])){foreach($guide['modules_any'] as $id=>$required)if(isset($enabled[$id])&&Auth::can($required))return true;return false;}
        foreach(['cocorahs.'=>'cocorahs','gpims.'=>'gpims','wind.'=>'wind-conditions','incidents.'=>'incidents','incident_activity.'=>'incidents','incident_narratives.'=>'incidents','incident_config.'=>'incidents','river_gauges.'=>'river-gauges','epcr.'=>'epcr','neris_reports.'=>'neris-reporting','eoc.'=>'eoc-coordination','eoc_status.'=>'eoc-coordination','sitreps.'=>'eoc-coordination','pager_audio.'=>'pager-audio','pager_config.'=>'pager-audio','mapping.'=>'operational-map','weather_alerts.'=>'weather-alerts','damage_assessment.'=>'damage-assessment','active911.'=>'active911-cad','situational_awareness.'=>'situational-awareness','reports.'=>'reports-analytics','procedures.'=>'agency-procedures'] as $prefix=>$id)if(str_starts_with($permission,$prefix))return isset($enabled[$id]);
        return true;
    }
}
