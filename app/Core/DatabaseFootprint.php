<?php
declare(strict_types=1);
namespace App\Core;

final class DatabaseFootprint
{
    public static function read(\PDO $pdo):array
    {
        if(!Auth::isSystemAdmin())throw new HttpException(403,'Database size details require Site Administrator access.');
        // Metadata only: no COUNT scans, table maintenance, deletion, or other schemas.
        $rows=$pdo->query("SELECT TABLE_NAME,ENGINE,TABLE_ROWS,DATA_LENGTH,INDEX_LENGTH FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_TYPE='BASE TABLE' ORDER BY (COALESCE(DATA_LENGTH,0)+COALESCE(INDEX_LENGTH,0)) DESC,TABLE_NAME")->fetchAll(\PDO::FETCH_ASSOC);
        return self::summarize($rows);
    }
    public static function summarize(array $rows):array
    {
        $tables=[];$data=0;$indexes=0;
        foreach($rows as $row){
            $d=max(0,(int)($row['DATA_LENGTH']??0));$i=max(0,(int)($row['INDEX_LENGTH']??0));
            $tables[]=['name'=>(string)$row['TABLE_NAME'],'engine'=>(string)($row['ENGINE']??''),'rows'=>$row['TABLE_ROWS']===null?null:max(0,(int)$row['TABLE_ROWS']),'data'=>$d,'indexes'=>$i,'total'=>$d+$i];
            $data+=$d;$indexes+=$i;
        }
        usort($tables,static fn($a,$b)=>($b['total']<=>$a['total'])?:strcmp($a['name'],$b['name']));
        return ['tables'=>$tables,'data'=>$data,'indexes'=>$indexes,'total'=>$data+$indexes];
    }
}
