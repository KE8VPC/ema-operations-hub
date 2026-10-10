<?php
declare(strict_types=1);
namespace Modules\OperationalMap;

final class GisStorageInventory
{
    public static function read(\PDO $pdo):array
    {
        $rows=$pdo->query("SELECT r.id,r.state,r.stored_bytes,r.created_at,r.completed_at,s.display_name,s.active_run_id,s.previous_run_id,COALESCE(f.feature_count,0) feature_count,COALESCE(o.override_count,0) override_count FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id LEFT JOIN (SELECT run_id,COUNT(*) feature_count FROM gis_snapshot_features GROUP BY run_id) f ON f.run_id=r.id LEFT JOIN (SELECT run_id,COUNT(*) override_count FROM gis_snapshot_feature_label_overrides GROUP BY run_id) o ON o.run_id=r.id ORDER BY r.stored_bytes DESC,r.id DESC")->fetchAll(\PDO::FETCH_ASSOC);
        return self::summarize($rows);
    }
    /** Caller holds the GIS advisory lock and a transaction. Recheck stale previews. */
    public static function assertCandidate(\PDO $pdo,int $id):void
    {
        $q=$pdo->prepare("SELECT r.id,r.state,r.stored_bytes,s.active_run_id,s.previous_run_id,(SELECT COUNT(*) FROM gis_snapshot_feature_label_overrides o WHERE o.run_id=r.id) override_count FROM gis_snapshot_runs r JOIN gis_snapshot_sources s ON s.id=r.source_id WHERE r.id=? FOR UPDATE");$q->execute([$id]);$row=$q->fetch(\PDO::FETCH_ASSOC);
        if(!$row||!self::summarize([$row+['feature_count'=>0]])['runs'][0]['candidate'])throw new \RuntimeException('This run is no longer an eligible cancelled import. Refresh and review the inventory.');
    }
    public static function summarize(array $rows):array
    {
        $total=0;$cancelled=0;$features=0;
        foreach($rows as &$row){
            $active=(int)$row['id']===(int)$row['active_run_id'];$previous=(int)$row['id']===(int)$row['previous_run_id'];
            $overrides=(int)$row['override_count'];
            $row['status']=$active?'Active map snapshot':($previous?'Rollback snapshot':($overrides>0?'Has saved label edits':match($row['state']){'cancelled'=>'Cancelled import - cleanup candidate','approved'=>'Historical approved snapshot - review before deleting','review'=>'Awaiting approval - keep for review',default=>'Unfinished import - keep or cancel first'}));
            $row['candidate']=!$active&&!$previous&&$overrides===0&&$row['state']==='cancelled';
            $total+=(int)$row['stored_bytes'];$features+=(int)$row['feature_count'];if($row['candidate'])$cancelled+=(int)$row['stored_bytes'];
        }unset($row);
        return ['runs'=>$rows,'stored_bytes'=>$total,'feature_count'=>$features,'candidate_bytes'=>$cancelled];
    }
}
