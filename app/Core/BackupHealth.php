<?php
declare(strict_types=1);
namespace App\Core;
final class BackupHealth
{
    public static function check(\PDO $pdo):array
    {
        if(!(bool)$pdo->query("SELECT 1 FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='core_backups'")->fetchColumn())return ['Latest site data backup','Apply backup migration 103',false];
        $row=$pdo->query("SELECT created_at,file_token,byte_size,summary_json FROM core_backups WHERE scope='site' AND organization_id IS NULL ORDER BY created_at DESC,id DESC LIMIT 1")->fetch();
        if(!$row)return ['Latest site data backup','No backup yet',false];
        $value=View::dateTime($row['created_at']);$path=ROOT_PATH.'/storage/backups/'.$row['file_token'].'.zip';
        if(!preg_match('/^[a-f0-9]{32}$/',$row['file_token'])||is_link($path)||!is_file($path)||filesize($path)!==(int)$row['byte_size'])return ['Latest site data backup',$value.' - stored copy missing or changed',false];
        $summary=json_decode($row['summary_json'],true)??[];
        if(!empty($summary['missing_files']))return ['Latest site data backup',$value.' - referenced files missing; review backup',false];
        $weekly=(bool)$pdo->query("SELECT is_enabled FROM scheduled_jobs WHERE job_key='core_weekly_backup'")->fetchColumn();
        if($weekly&&strtotime($row['created_at'])<time()-604800)return ['Latest site data backup',$value.' - weekly copy overdue',false];
        return ['Latest site data backup',$value.' - saved',true];
    }
}
