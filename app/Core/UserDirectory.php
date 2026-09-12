<?php
declare(strict_types=1);
namespace App\Core;
final class UserDirectory
{
    /** Presentation filters operate on already-authorized rows, never expand their scope. */
    public static function page(array $users, mixed $query, mixed $status, mixed $role, mixed $page): array
    {
        $query=is_string($query)?mb_substr(trim($query),0,190):'';
        $status=is_string($status)&&in_array($status,['active','inactive'],true)?$status:'';
        $role=is_string($role)?$role:'';
        $roleOptions=array_values(array_unique(array_filter(array_column($users,'roles'))));
        natcasesort($roleOptions);$roleOptions=array_values($roleOptions);
        if(!in_array($role,$roleOptions,true))$role='';
        $filtered=array_values(array_filter($users,static function(array $u) use($query,$status,$role):bool {
            if($status!==''&&(bool)$u['is_active']!==($status==='active'))return false;
            if($role!==''&&(string)$u['roles']!==$role)return false;
            $text=implode(' ',array_map(static fn($v)=>(string)($v??''),[$u['name'],$u['email'],$u['organization_name'],$u['membership_names'],$u['roles']]));
            return $query===''||mb_stripos($text,$query)!==false;
        }));
        usort($filtered,static fn($a,$b)=>strnatcasecmp($a['name'],$b['name'])?:((int)$a['id']<=>(int)$b['id']));
        $total=count($filtered);$lastPage=max(1,(int)ceil($total/25));
        $page=is_scalar($page)?max(1,min($lastPage,(int)$page)):1;
        return ['users'=>array_slice($filtered,($page-1)*25,25),'query'=>$query,'status'=>$status,'roleFilter'=>$role,'roleOptions'=>$roleOptions,'page'=>$page,'lastPage'=>$lastPage,'total'=>$total,'from'=>$total?($page-1)*25+1:0,'to'=>min($page*25,$total)];
    }
}
