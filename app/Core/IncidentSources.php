<?php
declare(strict_types=1);
namespace App\Core;

final class IncidentSources
{
    /** Optional integrations may be disabled or never installed. Do not query absent tables. */
    public static function expressions(\PDO $pdo):array
    {
        $names=['pager_audio_files','cad_incident_links','cad_events','cad_provider_profiles'];
        $marks=implode(',',array_fill(0,count($names),'?'));
        $sql=$pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)==='sqlite'
            ?"SELECT name FROM sqlite_master WHERE type='table' AND name IN ($marks)"
            :"SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ($marks)";
        $q=$pdo->prepare($sql);$q->execute($names);$tables=$q->fetchAll(\PDO::FETCH_COLUMN);
        $audio="i.incident_number LIKE 'PAGER-%'";
        if(in_array('pager_audio_files',$tables,true))$audio="($audio OR EXISTS(SELECT 1 FROM pager_audio_files audio_source WHERE audio_source.incident_id=i.id AND audio_source.status IN ('created','linked')))";
        $active='0=1';
        if(count(array_intersect(['cad_incident_links','cad_events','cad_provider_profiles'],$tables))===3)$active="EXISTS(SELECT 1 FROM cad_incident_links cad_source JOIN cad_events cad_event ON cad_event.id=cad_source.cad_event_id JOIN cad_provider_profiles cad_provider ON cad_provider.id=cad_event.provider_profile_id WHERE cad_source.incident_id=i.id AND cad_source.unlinked_at IS NULL AND cad_provider.provider_key='active911')";
        return [$audio,$active];
    }
    public static function filter(string $source,string $audio,string $active):string
    {
        return match($source){'audio'=>"($audio)",'active911'=>"($active)",default=>'1=1'};
    }
}
