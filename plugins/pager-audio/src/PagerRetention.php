<?php
declare(strict_types=1);
namespace Plugins\PagerAudio;

use App\Core\Audit;
use App\Core\Database;

final class PagerRetention
{
    public function eligibleCount(): int
    {
        [$sql, $arguments] = $this->eligibleQuery(true);
        if ($sql === '') return 0;
        $statement = Database::connection()->prepare($sql);
        $statement->execute($arguments);
        return (int) $statement->fetchColumn();
    }

    public function purge(): array
    {
        $pdo = Database::connection();
        $settings = $pdo->query('SELECT * FROM pager_audio_settings WHERE id=1')->fetch();
        if (!$settings || ($settings['retention_policy'] ?? 'disabled') === 'disabled') return ['eligible'=>0,'deleted'=>0,'missing'=>0,'errors'=>0,'message'=>'Pager Audio retention is disabled.'];
        [$sql, $arguments] = $this->eligibleQuery(false, $settings);
        $statement = $pdo->prepare($sql);$statement->execute($arguments);$records = $statement->fetchAll();
        $result = ['eligible'=>count($records),'deleted'=>0,'missing'=>0,'errors'=>0,'message'=>'Retention purge completed.'];
        $root = realpath((string) $settings['audio_path']);
        if (!$root || !is_dir($root) || !is_writable($root)) throw new \RuntimeException('The Pager Audio source folder must exist and be writable before retention can run.');
        foreach ($records as $record) {
            try {
                $name=(string)$record['file_name'];
                if ($name!==basename($name) || strtolower(pathinfo($name,PATHINFO_EXTENSION))!=='mp3') throw new \RuntimeException('Unsafe Pager Audio filename in retention queue.');
                $candidate=$root.DIRECTORY_SEPARATOR.$name;
                if (is_link($candidate)) throw new \RuntimeException('Retention will not delete symbolic links.');
                $wasMissing=!file_exists($candidate);
                if ($wasMissing) {$result['missing']++;$reason='Source file was already missing when retention ran.';}
                else {
                    $resolved=realpath($candidate);
                    if (!$resolved || dirname($resolved)!==$root || !is_file($resolved)) throw new \RuntimeException('Retention target is outside the configured Pager Audio folder.');
                    if (!unlink($resolved)) throw new \RuntimeException('The source recording could not be deleted.');
                    $result['deleted']++;
                    $reason=$settings['retention_policy']==='fixed_age'?'Deleted by fixed-age retention after '.(int)$settings['retention_days'].' days.':'Deleted after linked incident was closed for '.(int)$settings['retention_days'].' days.';
                }
                $pdo->prepare('UPDATE pager_audio_files SET source_deleted_at=NOW(),source_delete_reason=?,updated_at=NOW() WHERE id=? AND source_deleted_at IS NULL')->execute([$reason,$record['id']]);
                Audit::log('pager_audio.source_purged','pager_audio',(int)$record['id'],['policy'=>$settings['retention_policy'],'missing'=>$wasMissing]);
            } catch (\Throwable $error) {$result['errors']++;\App\Core\ErrorHandler::log($error,'pager-audio-retention');}
        }
        $pdo->prepare('UPDATE pager_audio_settings SET last_purge_completed_at=NOW(),last_purge_result=? WHERE id=1')->execute([json_encode($result,JSON_UNESCAPED_SLASHES)]);
        return $result;
    }

    private function eligibleQuery(bool $count, ?array $settings=null): array
    {
        $settings ??= Database::connection()->query('SELECT * FROM pager_audio_settings WHERE id=1')->fetch() ?: [];
        $policy=(string)($settings['retention_policy']??'disabled');
        if (!in_array($policy,['fixed_age','incident_closed'],true)) return ['',[]];
        $days=min(3650,max(1,(int)($settings['retention_days']??90)));$select=$count?'COUNT(*)':'p.id,p.file_name';
        $where=$policy==='fixed_age'?"p.file_modified_at < DATE_SUB(NOW(),INTERVAL $days DAY)":"p.incident_id IS NOT NULL AND s.is_closed=1 AND COALESCE(i.closed_at,i.updated_at) < DATE_SUB(NOW(),INTERVAL $days DAY)";
        $join=$policy==='incident_closed'?' JOIN incidents i ON i.id=p.incident_id JOIN incident_statuses s ON s.id=i.status_id':'';
        $limit=$count?'':' ORDER BY p.id LIMIT '.min(1000,max(1,(int)($settings['retention_limit']??100)));
        return ["SELECT $select FROM pager_audio_files p$join WHERE p.source_deleted_at IS NULL AND $where$limit",[]];
    }
}
