<?php
declare(strict_types=1);
namespace App\Core;

final class EmailTokens
{
    public static function issue(int $userId,string $purpose,int $minutes,?int $createdBy=null):string
    {
        if(!in_array($purpose,['invitation','verification','recovery'],true))throw new \InvalidArgumentException('Invalid email token purpose.');
        $selector=bin2hex(random_bytes(16));$token=bin2hex(random_bytes(32));$pdo=Database::connection();
        $pdo->prepare('UPDATE email_tokens SET used_at=NOW() WHERE user_id=? AND purpose=? AND used_at IS NULL')->execute([$userId,$purpose]);
        $pdo->prepare('INSERT INTO email_tokens(user_id,purpose,selector,token_hash,expires_at,created_by,requested_ip,created_at) VALUES(?,?,?,?,DATE_ADD(NOW(),INTERVAL ? MINUTE),?,?,NOW())')->execute([$userId,$purpose,$selector,hash('sha256',$token),max(5,$minutes),$createdBy,$_SERVER['REMOTE_ADDR']??null]);
        return $selector.'.'.$token;
    }
    public static function find(string $combined,string $purpose,bool $lock=false):?array
    {
        [$selector,$token]=array_pad(explode('.',$combined,2),2,'');if(!preg_match('/^[a-f0-9]{32}$/',$selector)||!preg_match('/^[a-f0-9]{64}$/',$token))return null;
        $sql='SELECT t.*,u.email,u.name,u.is_active FROM email_tokens t JOIN users u ON u.id=t.user_id WHERE t.selector=? AND t.purpose=? AND t.used_at IS NULL AND t.expires_at>NOW()'.($lock?' FOR UPDATE':'');$stmt=Database::connection()->prepare($sql);$stmt->execute([$selector,$purpose]);$row=$stmt->fetch();return $row&&hash_equals($row['token_hash'],hash('sha256',$token))?$row:null;
    }
    public static function consume(int $id):void{Database::connection()->prepare('UPDATE email_tokens SET used_at=NOW() WHERE id=? AND used_at IS NULL')->execute([$id]);}
}
