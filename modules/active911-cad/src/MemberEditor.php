<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class MemberEditor
{
    public static function save(\PDO $pdo,int $connection,int $id,string $key,string $name):void
    {
        $key=trim($key);$name=trim($name);
        if($key===''||$name===''||mb_strlen($key)>190||mb_strlen($name)>190)throw new \InvalidArgumentException('Enter a label value and display name, each up to 190 characters.');
        $q=$pdo->prepare('SELECT member_type FROM cad_connection_members WHERE id=? AND connection_id=?');$q->execute([$id,$connection]);$type=$q->fetchColumn();
        if(!$type)throw new \InvalidArgumentException('Reference label not found for this connection.');
        $q=$pdo->prepare('SELECT id FROM cad_connection_members WHERE connection_id=? AND member_type=? AND LOWER(external_key)=LOWER(?) AND id<>?');$q->execute([$connection,$type,$key,$id]);
        if($q->fetchColumn())throw new \InvalidArgumentException('Another label of this kind already uses that value. Edit that entry instead.');
        $pdo->prepare('UPDATE cad_connection_members SET external_key=?,display_name=?,updated_at=CURRENT_TIMESTAMP WHERE id=? AND connection_id=?')->execute([$key,$name,$id,$connection]);
    }
}
