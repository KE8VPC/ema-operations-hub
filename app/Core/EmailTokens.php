<?php
declare(strict_types=1);
namespace App\Core;

final class EmailTokens
{
    private const PURPOSES=['invitation','verification','recovery'];

    public static function issue(int $userId,string $purpose,int $minutes,?int $createdBy=null,?string $expectedEmail=null):string
    {
        if(!in_array($purpose,self::PURPOSES,true))throw new \InvalidArgumentException('Invalid email token purpose.');
        $pdo=Database::connection();$ownTransaction=!$pdo->inTransaction();
        if($ownTransaction)$pdo->beginTransaction();
        try{
            $user=self::account($userId,$purpose,true);
            if(!$user||($expectedEmail!==null&&strcasecmp(trim($expectedEmail),trim((string)$user['email']))!==0))throw new HttpException(409,'Account details changed or the account is unavailable. Request a fresh link.');
            $selector=bin2hex(random_bytes(16));$token=bin2hex(random_bytes(32));
            $pdo->prepare('UPDATE email_tokens SET used_at=NOW() WHERE user_id=? AND purpose=? AND used_at IS NULL')->execute([$userId,$purpose]);
            $pdo->prepare('INSERT INTO email_tokens(user_id,purpose,selector,token_hash,expires_at,created_by,requested_ip,created_at) VALUES(?,?,?,?,DATE_ADD(NOW(),INTERVAL ? MINUTE),?,?,NOW())')->execute([$userId,$purpose,$selector,self::digest($token,$purpose,$user),max(5,$minutes),$createdBy,$_SERVER['REMOTE_ADDR']??null]);
            if($ownTransaction)$pdo->commit();
            return $selector.'.'.$token;
        }catch(\Throwable $e){if($ownTransaction&&$pdo->inTransaction())$pdo->rollBack();throw $e;}
    }

    public static function find(string $combined,string $purpose,bool $lock=false):?array
    {
        if(!in_array($purpose,self::PURPOSES,true))return null;
        [$selector,$token]=array_pad(explode('.',$combined,2),2,'');
        if(!preg_match('/^[a-f0-9]{32}$/D',$selector)||!preg_match('/^[a-f0-9]{64}$/D',$token))return null;
        $pdo=Database::connection();
        if($lock&&!$pdo->inTransaction())throw new \LogicException('Locked token validation requires a transaction.');
        // Discover identity without a token lock; mutation paths lock the account first.
        $q=$pdo->prepare('SELECT user_id FROM email_tokens WHERE selector=? AND purpose=?');$q->execute([$selector,$purpose]);$userId=$q->fetchColumn();
        if(!$userId||!($user=self::account((int)$userId,$purpose,$lock)))return null;
        $q=$pdo->prepare('SELECT * FROM email_tokens WHERE selector=? AND purpose=? AND user_id=? AND used_at IS NULL AND expires_at>NOW()'.($lock?' FOR UPDATE':''));
        $q->execute([$selector,$purpose,$userId]);$row=$q->fetch();
        if(!$row||!hash_equals((string)$row['token_hash'],self::digest($token,$purpose,$user)))return null;
        // Never return the credential material used to bind the link.
        return $row+array_intersect_key($user,array_flip(['email','name','is_active']));
    }

    private static function account(int $id,string $purpose,bool $lock):?array
    {
        $pdo=Database::connection();$q=$pdo->prepare('SELECT id,email,name,password_hash,is_active,email_verified_at FROM users WHERE id=?'.($lock?' FOR UPDATE':''));$q->execute([$id]);$user=$q->fetch();
        if(!$user)return null;
        $q=$pdo->prepare('SELECT user_id FROM deleted_users WHERE user_id=?'.($lock?' FOR UPDATE':''));$q->execute([$id]);
        if($q->fetchColumn()||($purpose==='invitation'?(bool)$user['is_active']:!$user['is_active'])||($purpose==='recovery'&&!$user['email_verified_at']))return null;
        return $user;
    }

    private static function digest(string $token,string $purpose,array $user):string
    {
        // v2 deliberately rejects legacy unbound links without changing storage.
        return hash('sha256',json_encode(['opshub-email-token-v2',(int)$user['id'],$purpose,strtolower(trim((string)$user['email'])),(string)$user['password_hash'],$token],JSON_THROW_ON_ERROR));
    }

    public static function revokeUser(int $id):void
    {
        Database::connection()->prepare('UPDATE email_tokens SET used_at=NOW() WHERE user_id=? AND used_at IS NULL')->execute([$id]);
    }

    public static function consume(int $id):void{Database::connection()->prepare('UPDATE email_tokens SET used_at=NOW() WHERE id=? AND used_at IS NULL')->execute([$id]);}
}
