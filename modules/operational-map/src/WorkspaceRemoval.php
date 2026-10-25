<?php
declare(strict_types=1);
namespace Modules\OperationalMap;
use App\Core\{Auth,Audit,Database,HttpException,ModuleRegistry};
final class WorkspaceRemoval
{
    private const CHILDREN=['operational_map_workspace_shares','operational_map_workspace_events','operational_map_workspace_features','operational_map_workspace_references','operational_map_workspace_imports'];
    public static function guard():void{ModuleRegistry::requireActive('operational-map');if(!Auth::isSystemAdmin())throw new HttpException(403,'Site Administrator required.');Auth::requirePermission('mapping.workspaces.create');}
    public static function preview(int $id,bool $lock=false):array
    {
        self::guard();$pdo=Database::connection();$q=$pdo->prepare('SELECT w.*,o.name owner_name FROM operational_map_workspaces w JOIN organizations o ON o.id=w.owner_organization_id WHERE w.id=?'.($lock?' FOR UPDATE':''));$q->execute([$id]);$workspace=$q->fetch();if(!$workspace)throw new HttpException(404,'Agency map not found.');\App\Core\SingleAgencyMode::requireOrganization((int)$workspace['owner_organization_id']);
        $hash=hash_init('sha256');hash_update($hash,json_encode($workspace,JSON_THROW_ON_ERROR));$counts=[];
        foreach(self::CHILDREN as $table){$q=$pdo->prepare('SELECT * FROM '.$table.' WHERE workspace_id=? ORDER BY id'.($lock?' FOR UPDATE':''));$q->execute([$id]);$counts[$table]=0;while($row=$q->fetch()){hash_update($hash,json_encode([$table,$row],JSON_THROW_ON_ERROR));$counts[$table]++;}}
        $q=$pdo->prepare('SELECT r.* FROM operational_map_workspace_import_rows r JOIN operational_map_workspace_imports i ON i.id=r.import_id WHERE i.workspace_id=? ORDER BY r.id'.($lock?' FOR UPDATE':''));$q->execute([$id]);$counts['operational_map_workspace_import_rows']=0;while($row=$q->fetch()){hash_update($hash,json_encode(['rows',$row],JSON_THROW_ON_ERROR));$counts['operational_map_workspace_import_rows']++;}
        $known=['operational_map_workspaces'=>array_map(static fn(string $table):string=>$table.'.workspace_id',self::CHILDREN),'operational_map_workspace_features'=>['operational_map_workspace_import_rows.workspace_feature_id'],'operational_map_workspace_imports'=>['operational_map_workspace_import_rows.import_id'],'operational_map_workspace_import_rows'=>[],'operational_map_workspace_shares'=>[],'operational_map_workspace_events'=>[],'operational_map_workspace_references'=>[]];$unknown=[];
        foreach($known as $table=>$allowed){$q=$pdo->prepare('SELECT TABLE_NAME,COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME=?');$q->execute([$table]);foreach($q->fetchAll() as $ref)if(!in_array($ref['TABLE_NAME'].'.'.$ref['COLUMN_NAME'],$allowed,true))$unknown[]=$ref;}
        $q=$pdo->prepare('SELECT COUNT(*) FROM operational_map_workspace_import_rows r JOIN operational_map_workspace_imports i ON i.id=r.import_id JOIN operational_map_workspace_features f ON f.id=r.workspace_feature_id WHERE f.workspace_id=? AND i.workspace_id<>?');$q->execute([$id,$id]);$externalReferences=(int)$q->fetchColumn();
        return ['workspace'=>$workspace,'counts'=>$counts,'unknown'=>$unknown,'external_references'=>$externalReferences,'fingerprint'=>hash_final($hash)];
    }
    public static function remove(int $id,string $fingerprint,string $confirmation,string $reason):void
    {
        self::guard();if($confirmation!=='DELETE')throw new HttpException(422,'Type DELETE to confirm.');$reason=trim($reason);if($reason===''||mb_strlen($reason)>1000)throw new HttpException(422,'Enter a reason, up to 1000 characters.');
        $pdo=Database::connection();$pdo->beginTransaction();try{$p=self::preview($id,true);if($p['unknown']||$p['external_references'])throw new HttpException(409,'Additional map references need review. Nothing was deleted.');if(!hash_equals($p['fingerprint'],$fingerprint))throw new HttpException(409,'The map changed. Refresh the deletion page and review again.');$pdo->prepare('DELETE FROM operational_map_workspaces WHERE id=?')->execute([$id]);Audit::log('mapping.workspace_administrative_deleted','operational_map_workspace',$id,['name'=>$p['workspace']['name'],'owner_organization_id'=>$p['workspace']['owner_organization_id'],'counts'=>$p['counts'],'reason'=>$reason]);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
}
