<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class RouteOrder
{
    public static function signature(array $rows):string
    {
        return hash('sha256',json_encode(array_map(static fn($r)=>[(int)$r['id'],(int)$r['priority']],$rows),JSON_THROW_ON_ERROR));
    }
    public static function save(\PDO $pdo,int $connection,array $ids,string $signature):void
    {
        if(count($ids)>1000||count($ids)!==count(array_unique($ids)))throw new \InvalidArgumentException('Submit each rule once.');
        foreach($ids as $id)if(!ctype_digit((string)$id)||(int)$id<1)throw new \InvalidArgumentException('Invalid rule order.');
        $pdo->beginTransaction();
        try{
            $lock=$pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)==='mysql'?' FOR UPDATE':'';
            $q=$pdo->prepare('SELECT id,priority FROM cad_connection_routes WHERE connection_id=? ORDER BY priority,id'.$lock);$q->execute([$connection]);$rows=$q->fetchAll(\PDO::FETCH_ASSOC);
            $actual=array_map('intval',array_column($rows,'id'));$submitted=array_map('intval',$ids);$a=$actual;$b=$submitted;sort($a);sort($b);
            if($a!==$b||!hash_equals(self::signature($rows),$signature))throw new \InvalidArgumentException('Rules changed since this page opened. Refresh and reorder again.');
            $update=$pdo->prepare('UPDATE cad_connection_routes SET priority=?,updated_at=CURRENT_TIMESTAMP WHERE connection_id=? AND id=?');
            foreach($submitted as $position=>$id)$update->execute([$position+1,$connection,$id]);
            $pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
}
