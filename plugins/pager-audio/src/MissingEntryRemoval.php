<?php
declare(strict_types=1);
namespace Plugins\PagerAudio;
use App\Core\HttpException;
final class MissingEntryRemoval
{
    public static function available(\PDO $pdo):bool
    {
        return (bool)$pdo->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='pager_audio_removed_entries'")->fetchColumn();
    }
    public static function change(\PDO $pdo,int $id,int $userId,bool $restore):bool
    {
        $pdo->beginTransaction();
        try{
            $stmt=$pdo->prepare('SELECT status,incident_id,source_deleted_at FROM pager_audio_files WHERE id=? FOR UPDATE');$stmt->execute([$id]);$record=$stmt->fetch(\PDO::FETCH_ASSOC);$stmt->closeCursor();
            if(!$record)throw new HttpException(404,'Recording entry not found.');
            if($restore){$stmt=$pdo->prepare('DELETE FROM pager_audio_removed_entries WHERE audio_id=?');$stmt->execute([$id]);}
            else{
                if($record['status']!=='missing'||$record['source_deleted_at']===null||$record['incident_id']!==null)throw new HttpException(409,'Only confirmed missing recordings with no incident link can be removed. Run missing-file reconciliation first if needed.');
                $stmt=$pdo->prepare('INSERT IGNORE INTO pager_audio_removed_entries(audio_id,removed_by,removed_at) VALUES(?,?,NOW())');$stmt->execute([$id,$userId]);
            }
            $changed=$stmt->rowCount()===1;$pdo->commit();return $changed;
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
    }
}
