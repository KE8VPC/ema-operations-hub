<?php
declare(strict_types=1);
namespace App\Updates;
use App\Core\{Audit,Database,Settings};

/** One-time host-local paths only. Trust keys and release hosts never come from a form. */
final class Setup
{
    public static function plan(string $documentRoot):array
    {
        $public=realpath($documentRoot);$root=realpath(ROOT_PATH);
        $normal=static fn(string $path):string=>strtolower(str_replace('\\','/',rtrim($path,'/\\'))).'/';
        if(!$public||!$root||!str_starts_with($normal($root),$normal($public)))throw new \RuntimeException('The public document root could not be verified. Configure the private folder manually.');
        $parent=realpath(dirname($public));
        if(!$parent||$parent===$public||!is_writable($parent))throw new \RuntimeException('The hosting account cannot create storage outside the public website. An operator must configure a private folder.');
        $bucket=$parent.'/.opshub-updates';$directory=$bucket.'/'.substr(hash('sha256',$root),0,20);
        foreach([$bucket,$directory] as $path){
            if(str_starts_with($normal($path),$normal($public))||str_starts_with($normal($path),$normal($root))||is_link($path)||file_exists($path)&&!is_dir($path))throw new \RuntimeException('The proposed private update folder is unsafe.');
        }
        return ['public_root'=>$public,'bucket'=>$bucket,'work_dir'=>$directory];
    }

    public static function prepare(int $owner):array
    {
        if(Gate::maintenance()||Service::configured())throw new \RuntimeException('Update storage is already configured or an update is active.');
        if(Service::mode()==='disabled')throw new \RuntimeException('Set updates.mode to local or server in the local configuration.');
        Service::key();
        if(DIRECTORY_SEPARATOR==='\\')throw new \RuntimeException('On Windows, an operator must create the private folder with restricted NTFS permissions and configure its paths manually.');
        $plan=self::plan((string)($_SERVER['DOCUMENT_ROOT']??''));
        foreach([$plan['bucket'],$plan['work_dir']] as $path){
            if(is_link($path))throw new \RuntimeException('Linked update storage is not allowed.');
            if(!is_dir($path)&&!mkdir($path,0700))throw new \RuntimeException('Private update storage could not be created.');
            if(is_link($path)||!is_dir($path)||!is_writable($path)||(fileperms($path)&0077)!==0)throw new \RuntimeException('Private update storage must be writable with permissions 0700.');
        }
        Service::validateDirectory($plan['work_dir'],$plan['public_root']);
        $pdo=Database::connection();$pdo->beginTransaction();
        try{
            Settings::set('application_updates.work_dir',$plan['work_dir'],$owner);
            Settings::set('application_updates.public_root',$plan['public_root'],$owner);
            Audit::log('application_update.storage_prepared','application_update',null,['mode'=>Service::mode()]);
            $pdo->commit();
        }catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        return $plan;
    }
}
