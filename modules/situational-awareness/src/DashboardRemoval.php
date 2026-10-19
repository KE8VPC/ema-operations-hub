<?php
declare(strict_types=1);
namespace Modules\SituationalAwareness;
use App\Core\{Auth,Audit,Database,HttpException,ModuleRegistry};
final class DashboardRemoval
{
    public static function guard():void
    {
        ModuleRegistry::requireActive('situational-awareness');
        if(!Auth::isSystemAdmin())throw new HttpException(403,'Site Administrator required.');
        Auth::requirePermission('situational_awareness.manage');
    }
    public static function preview(int $id):array
    {
        self::guard();$pdo=Database::connection();$q=$pdo->prepare('SELECT * FROM situational_dashboards WHERE id=?');$q->execute([$id]);$dashboard=$q->fetch();if(!$dashboard)throw new HttpException(404,'Dashboard not found.');self::guardAgencyScope($dashboard);
        $q=$pdo->prepare('SELECT * FROM situational_dashboard_tiles WHERE dashboard_id=? ORDER BY id');$q->execute([$id]);$tiles=$q->fetchAll();
        $q=$pdo->prepare('SELECT s.* FROM situational_dashboard_sources s JOIN situational_dashboard_tiles t ON t.id=s.tile_id WHERE t.dashboard_id=? ORDER BY s.id');$q->execute([$id]);$sources=$q->fetchAll();
        $q=$pdo->prepare('SELECT * FROM situational_dashboard_agency_shares WHERE dashboard_id=? ORDER BY organization_id');$q->execute([$id]);$shares=$q->fetchAll();
        $prefix='situational_awareness.dashboard.'.$id.'.';$q=$pdo->prepare('SELECT * FROM app_settings WHERE LEFT(setting_key,?)=? ORDER BY setting_key');$q->execute([strlen($prefix),$prefix]);$settings=$q->fetchAll();
        $owner='Site shared dashboard';if($dashboard['owner_organization_id']){$q=$pdo->prepare('SELECT name FROM organizations WHERE id=?');$q->execute([$dashboard['owner_organization_id']]);$owner=(string)($q->fetchColumn()?:'Unknown agency');}
        $unknown=[];$known=['situational_dashboards'=>['situational_dashboard_tiles.dashboard_id','situational_dashboard_agency_shares.dashboard_id'],'situational_dashboard_tiles'=>['situational_dashboard_sources.tile_id'],'situational_dashboard_sources'=>[]];
        foreach($known as $table=>$allowed){$q=$pdo->prepare('SELECT TABLE_NAME,COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME=?');$q->execute([$table]);foreach($q->fetchAll() as $ref)if(!in_array($ref['TABLE_NAME'].'.'.$ref['COLUMN_NAME'],$allowed,true))$unknown[]=$ref;}
        $fingerprint=hash('sha256',json_encode([$dashboard,$tiles,$sources,$shares,$settings],JSON_THROW_ON_ERROR));
        return ['dashboard'=>$dashboard,'owner'=>$owner,'tiles'=>count($tiles),'sources'=>count($sources),'shares'=>count($shares),'settings'=>count($settings),'unknown'=>$unknown,'fingerprint'=>$fingerprint];
    }
    public static function remove(int $id,string $fingerprint,string $confirmation,string $reason):void
    {
        self::guard();if($confirmation!=='DELETE')throw new HttpException(422,'Type DELETE to confirm.');$reason=trim($reason);if($reason===''||mb_strlen($reason)>1000)throw new HttpException(422,'Enter a reason, up to 1000 characters.');
        $pdo=Database::connection();$pdo->beginTransaction();
        try{
            $q=$pdo->prepare('SELECT * FROM situational_dashboards WHERE id=? FOR UPDATE');$q->execute([$id]);$dashboard=$q->fetch();if(!$dashboard)throw new HttpException(404,'Dashboard not found.');self::guardAgencyScope($dashboard);
            $q=$pdo->prepare('SELECT id FROM situational_dashboard_tiles WHERE dashboard_id=? ORDER BY id FOR UPDATE');$q->execute([$id]);$q->fetchAll();
            $q=$pdo->prepare('SELECT s.id FROM situational_dashboard_sources s JOIN situational_dashboard_tiles t ON t.id=s.tile_id WHERE t.dashboard_id=? ORDER BY s.id FOR UPDATE');$q->execute([$id]);$q->fetchAll();
            $q=$pdo->prepare('SELECT organization_id FROM situational_dashboard_agency_shares WHERE dashboard_id=? FOR UPDATE');$q->execute([$id]);$q->fetchAll();
            $prefix='situational_awareness.dashboard.'.$id.'.';$q=$pdo->prepare('SELECT setting_key FROM app_settings WHERE LEFT(setting_key,?)=? FOR UPDATE');$q->execute([strlen($prefix),$prefix]);$q->fetchAll();
            $p=self::preview($id);if($p['unknown'])throw new HttpException(409,'An additional dashboard dependency needs review. Nothing was deleted.');
            if(!hash_equals($p['fingerprint'],$fingerprint))throw new HttpException(409,'The dashboard changed. Refresh the deletion page and review it again.');
            $prefix='situational_awareness.dashboard.'.$id.'.';$q=$pdo->prepare('DELETE FROM app_settings WHERE LEFT(setting_key,?)=?');$q->execute([strlen($prefix),$prefix]);
            $pdo->prepare('DELETE FROM situational_dashboards WHERE id=?')->execute([$id]);
            Audit::log('situational_dashboard.administrative_deleted','situational_dashboard',$id,['name'=>$p['dashboard']['name'],'owner_organization_id'=>$p['dashboard']['owner_organization_id'],'tiles'=>$p['tiles'],'sources'=>$p['sources'],'shares'=>$p['shares'],'settings'=>$p['settings'],'reason'=>$reason]);$pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
    private static function guardAgencyScope(array $dashboard):void{if(\App\Core\SingleAgencyMode::enabled()){$org=\App\Core\SingleAgencyMode::organizationId();if(!empty($dashboard['owner_organization_id'])&&(int)$dashboard['owner_organization_id']!==$org)throw new HttpException(404,'Dashboard not found.');}}
}
