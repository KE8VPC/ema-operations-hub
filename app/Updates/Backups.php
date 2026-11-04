<?php
declare(strict_types=1);
namespace App\Updates;
use App\Core\{BackupVault,Config,Database};

final class Backups
{
    public static function create(string $directory,int $owner):array
    {
        // BackupVault's restore SQL is the existing application recovery format.
        $database=BackupVault::create(null,$owner,false);
        if($database['missing']!==0)throw new \RuntimeException('The database/data backup reports missing files. Update stopped.');
        $q=Database::connection()->prepare('SELECT file_token,sha256 FROM core_backups WHERE id=?');$q->execute([$database['id']]);$row=$q->fetch();
        if(!$row)throw new \RuntimeException('Database recovery archive was not registered.');$dbPath=BackupVault::path($row['file_token']);
        if(!hash_equals($row['sha256'],hash_file('sha256',$dbPath)))throw new \RuntimeException('Database recovery archive digest failed.');
        if(!copy($dbPath,$directory.'/database-recovery.zip'))throw new \RuntimeException('Cannot retain the database recovery archive.');chmod($directory.'/database-recovery.zip',0600);
        $password=BackupVault::password(null);self::verify($directory.'/database-recovery.zip',$password);
        $zip=new \ZipArchive();$path=$directory.'/site-before.zip';if($zip->open($path,\ZipArchive::CREATE|\ZipArchive::EXCL)!==true)throw new \RuntimeException('Site backup could not start.');
        $bytes=0;$count=0;$root=realpath(ROOT_PATH);
        try{
            $items=new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root,\FilesystemIterator::SKIP_DOTS));
            foreach($items as $item){$relative=str_replace('\\','/',substr($item->getPathname(),strlen($root)+1));
                if(preg_match('#^(?:\.git|\.codex|\.codex-remote-attachments|outputs|updates|archive|output-archive[^/]*)(?:/|$)|^storage/backups(?:/|$)#',$relative))continue;
                if($item->isLink())throw new \RuntimeException('Site backup encountered a symbolic link; hosting-level backup is required.');if(!$item->isFile())continue;
                if(($bytes+=$item->getSize())>BackupVault::MAX_BYTES)throw new \RuntimeException('Site backup exceeds 512 MiB; use a hosting-level update workflow.');
                if(!$zip->addFile($item->getPathname(),$relative)||!$zip->setEncryptionName($relative,\ZipArchive::EM_AES_256,$password))throw new \RuntimeException('A site backup entry failed.');$count++;
            }
            if(!$zip->close())throw new \RuntimeException('Site backup could not be finalized.');chmod($path,0600);
        }catch(\Throwable $error){try{$zip->close();}catch(\Throwable){}throw $error;}
        self::verify($path,$password);
        $result=['verified'=>true,'database_backup_id'=>$database['id'],'database_sha256'=>hash_file('sha256',$directory.'/database-recovery.zip'),'database_bytes'=>filesize($directory.'/database-recovery.zip'),'site_sha256'=>hash_file('sha256',$path),'site_bytes'=>filesize($path),'site_files'=>$count,'scope'=>'Application database tables/data plus site files; previous backup vault and development artifacts excluded.'];
        Engine::write($directory.'/backups.json',$result);return $result;
    }
    public static function verify(string $path,string $password):void
    {
        $zip=new \ZipArchive();if($zip->open($path,\ZipArchive::RDONLY|\ZipArchive::CHECKCONS)!==true||!$zip->setPassword($password))throw new \RuntimeException('Encrypted recovery archive is invalid.');
        try{if($zip->numFiles<1)throw new \RuntimeException('Empty recovery archive.');for($i=0;$i<$zip->numFiles;$i++){$stat=$zip->statIndex($i);$stream=$zip->getStreamIndex($i);if(!$stream)throw new \RuntimeException('Recovery archive cannot be decrypted.');$bytes=0;$crc=hash_init('crc32b');while(!feof($stream)){$chunk=fread($stream,65536);if($chunk===false)throw new \RuntimeException('Recovery archive read failed.');$bytes+=strlen($chunk);hash_update($crc,$chunk);}fclose($stream);if($bytes!==$stat['size']||($stat['crc']!==0||($stat['encryption_method']??0)===\ZipArchive::EM_NONE)&&strtolower(hash_final($crc))!==sprintf('%08x',$stat['crc']))throw new \RuntimeException('Recovery archive entry failed verification.');}}
        finally{$zip->close();}
    }
}
