<?php
declare(strict_types=1);
namespace Modules\OperationalMap;

/** Public projection of an already authorized closure, saved in the caller's transaction. */
final class RoadClosurePublication
{
    public static function save(\PDO $pdo,int $featureId,bool $visible,array $data,int $userId):?string
    {
        \App\Core\Auth::requirePermission('mapping.public_closures.manage');
        $q=$pdo->prepare('SELECT * FROM operational_map_public_closures WHERE feature_id=?');$q->execute([$featureId]);$old=$q->fetch(\PDO::FETCH_ASSOC);
        if(!$visible){
            $q=$pdo->prepare("UPDATE operational_map_public_closures SET status='withdrawn',withdrawn_by=?,withdrawn_at=NOW(),updated_by=?,updated_at=NOW() WHERE feature_id=? AND status='published'");$q->execute([$userId,$userId,$featureId]);
            return $q->rowCount()>0?'withdrawn':null;
        }
        $sql="INSERT INTO operational_map_public_closures(feature_id,status,public_title,public_description,road_name,closure_limits,direction,reason_category,detour_text,effective_at,expected_reopen_at,expires_at,last_verified_at,geometry_json,published_by,published_at,updated_by,updated_at,withdrawn_by,withdrawn_at) VALUES(:feature_id,'published',:public_title,:public_description,:road_name,:closure_limits,:direction,:reason_category,:detour_text,:effective_at,:expected_reopen_at,:expires_at,NOW(),:geometry_json,:published_by,NOW(),:updated_by,NOW(),NULL,NULL) ON DUPLICATE KEY UPDATE status='published',public_title=VALUES(public_title),public_description=VALUES(public_description),road_name=VALUES(road_name),closure_limits=VALUES(closure_limits),direction=VALUES(direction),reason_category=VALUES(reason_category),detour_text=VALUES(detour_text),effective_at=VALUES(effective_at),expected_reopen_at=VALUES(expected_reopen_at),expires_at=VALUES(expires_at),last_verified_at=NOW(),geometry_json=VALUES(geometry_json),updated_by=VALUES(updated_by),updated_at=NOW(),withdrawn_by=NULL,withdrawn_at=NULL";
        $expires=$old['expires_at']??null;if($expires!==null&&strtotime($expires)<=max(time(),(int)strtotime($data['effective_at'])))$expires=null;
        $pdo->prepare($sql)->execute(['feature_id'=>$featureId,'public_title'=>$data['name'],'public_description'=>$data['public_description']?:null,'road_name'=>$data['name'],'closure_limits'=>$old['closure_limits']??null,'direction'=>$old['direction']??null,'reason_category'=>$data['reason_category'],'detour_text'=>$old['detour_text']??null,'effective_at'=>$data['effective_at'],'expected_reopen_at'=>$data['expected_reopen_at'],'expires_at'=>$expires,'geometry_json'=>$data['geometry_json'],'published_by'=>$userId,'updated_by'=>$userId]);
        return $old&&$old['status']==='published'?'updated':'published';
    }
}
