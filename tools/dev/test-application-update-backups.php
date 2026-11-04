<?php
declare(strict_types=1);
namespace App\Core {
    class BackupVault {
        public const MAX_BYTES=1024;public static bool $missing=false;public static ?bool $retained=null;
        public static function password($org):string{return 'synthetic-only';}
        public static function path($token):string{return ROOT_PATH.'/storage/backups/database.zip';}
        public static function create($org,$user,$retain=true):array{self::$retained=$retain;$zip=new \ZipArchive();$zip->open(self::path(''),\ZipArchive::CREATE|\ZipArchive::OVERWRITE);$zip->addFromString('database.sql','-- synthetic database only');$zip->setEncryptionName('database.sql',\ZipArchive::EM_AES_256,self::password(null));$zip->close();return ['id'=>7,'missing'=>self::$missing?1:0];}
    }
    class Database {public static function connection(){return new class {public function prepare($sql){return new class {public function execute($a){}public function fetch(){return ['file_token'=>'fixture','sha256'=>hash_file('sha256',BackupVault::path(''))];}};}};}}
}
namespace {
    if(PHP_SAPI!=='cli')exit(2);$source=dirname(__DIR__,2);$temp=sys_get_temp_dir().'/opshub-fullbackup-test-'.bin2hex(random_bytes(6));mkdir($temp,0700);define('ROOT_PATH',$temp.'/site');foreach(['site','site/config','site/storage','site/storage/uploads','site/storage/backups','site/outputs','private'] as $dir)mkdir($temp.'/'.$dir,0700);
    file_put_contents(ROOT_PATH.'/config/app.php','synthetic configuration');file_put_contents(ROOT_PATH.'/storage/uploads/fixture.txt','synthetic evidence');file_put_contents(ROOT_PATH.'/storage/backups/old.zip','retained earlier backup');file_put_contents(ROOT_PATH.'/outputs/omit.txt','development-only');
    foreach(['Engine','Backups'] as $class)require $source.'/app/Updates/'.$class.'.php';$count=0;
    try{
        mkdir($temp.'/private/first',0700);$result=App\Updates\Backups::create($temp.'/private/first',1);if(!$result['verified']||App\Core\BackupVault::$retained!==false)throw new RuntimeException('Update must not prune old backups.');$count++;
        $zip=new ZipArchive();$zip->open($temp.'/private/first/site-before.zip');$zip->setPassword('synthetic-only');if($zip->getFromName('config/app.php')!=='synthetic configuration'||$zip->getFromName('storage/uploads/fixture.txt')!=='synthetic evidence')throw new RuntimeException('Full site recovery content missing.');$count++;
        if($zip->locateName('storage/backups/old.zip')!==false||$zip->locateName('outputs/omit.txt')!==false)throw new RuntimeException('Recursive/development backup content included.');$zip->close();$count++;
        if(!is_file(ROOT_PATH.'/storage/backups/old.zip'))throw new RuntimeException('Old recovery archive removed.');$count++;
        App\Core\BackupVault::$missing=true;mkdir($temp.'/private/missing',0700);$failed=false;try{App\Updates\Backups::create($temp.'/private/missing',1);}catch(Throwable){$failed=true;}if(!$failed||is_file($temp.'/private/missing/site-before.zip'))throw new RuntimeException('Missing database/file evidence should stop backup.');$count++;
        App\Core\BackupVault::$missing=false;file_put_contents(ROOT_PATH.'/storage/uploads/too-large.txt',str_repeat('x',2048));mkdir($temp.'/private/large',0700);$failed=false;try{App\Updates\Backups::create($temp.'/private/large',1);}catch(Throwable){$failed=true;}if(!$failed)throw new RuntimeException('Backup size limit failed.');$count++;
        echo "PASS $count actual encrypted site-backup adapter checks with synthetic database export, originals and existing backups preserved. Native database export remains separate.\n";
    }finally{$real=realpath($temp);if($real&&str_starts_with($real,realpath(sys_get_temp_dir()).DIRECTORY_SEPARATOR.'opshub-fullbackup-test-')){$items=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($real,FilesystemIterator::SKIP_DOTS),RecursiveIteratorIterator::CHILD_FIRST);foreach($items as $item){if($item->isDir()&&!$item->isLink())rmdir($item->getPathname());else unlink($item->getPathname());}rmdir($real);}}
}
