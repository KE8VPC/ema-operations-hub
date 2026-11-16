<?php
declare(strict_types=1);
namespace App\Updates;

/** Filesystem state machine. All adapters are fixed server-side, never read from releases. */
final class Engine
{
    public function __construct(private string $root,private string $directory,private \Closure $backup,private \Closure $migrate,private \Closure $health){}
    public function identity():array{return Trust::json((string)file_get_contents($this->root.'/app/release.json'));}
    public function runPath(string $id):string
    {
        if(!preg_match('/^[a-f0-9]{32}$/D',$id))throw new \RuntimeException('Invalid update run.');$path=$this->directory.'/'.$id;if(is_link($path))throw new \RuntimeException('Linked update directory.');return $path;
    }
    public function state(string $id):array{return Trust::json((string)file_get_contents($this->runPath($id).'/state.json'));}
    public static function write(string $file,array $data):void
    {
        if(is_link($file)||is_link($file.'.tmp'))throw new \RuntimeException('Linked update journal.');$raw=json_encode($data,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);$temp=$file.'.tmp';
        if(file_put_contents($temp,$raw,LOCK_EX)!==strlen($raw))throw new \RuntimeException('Update journal write failed.');chmod($temp,0600);if(!rename($temp,$file))throw new \RuntimeException('Update journal commit failed.');
    }
    private function save(array $state):array{self::write($this->runPath($state['id']).'/state.json',$state);return $state;}
    public function stage(string $archive,array $offer,string $key,array $modules,bool $automatic=false):array
    {
        $identity=$this->identity();if(($identity['build']??null)!==$offer['base_build'])throw new \RuntimeException('This release does not start from the installed build.');
        $manifest=Package::inspect($archive,$key,$offer);if(version_compare($manifest['version'],$identity['version'],'<'))throw new \RuntimeException('Application version downgrades require a manual recovery workflow.');if(version_compare(PHP_VERSION,$manifest['min_php'],'<'))throw new \RuntimeException('This release requires a newer PHP version.');
        foreach($manifest['files'] as $file){$dest=Package::destination($this->root,$file['path']);if(!Package::matches($dest,$file['previous_sha256']))throw new \RuntimeException('Local file conflicts with release baseline: '.$file['path']);$parent=dirname($dest);while(!is_dir($parent))$parent=dirname($parent);if(!is_writable($parent)||is_file($dest)&&!is_writable($dest))throw new \RuntimeException('Release destination is not writable: '.$file['path']);}
        $space=disk_free_space($this->directory);if($space===false||$space<max(50*1024*1024,$offer['package_bytes']*4))throw new \RuntimeException('Not enough update staging space.');
        $id=bin2hex(random_bytes(16));$dir=$this->runPath($id);if(!mkdir($dir,0700))throw new \RuntimeException('Could not create update run.');
        if(!copy($archive,$dir.'/release.zip'))throw new \RuntimeException('Could not stage release.');chmod($dir.'/release.zip',0600);
        $migrations=[];foreach($manifest['files'] as $file){$path=$file['path'];if(preg_match('#^database/migrations/[^/]+\.sql$#D',$path))$migrations[]=$path;elseif(preg_match('#^(?:modules|plugins)/([a-z0-9-]+)/migrations/[^/]+\.sql$#D',$path,$match)&&in_array($match[1],$modules,true))$migrations[]=$path;}
        usort($migrations,static function($a,$b)use($modules):int{$rank=static function($p)use($modules):int{if(str_starts_with($p,'database/'))return -1;preg_match('#^(?:modules|plugins)/([^/]+)/#',$p,$m);return (int)array_search($m[1],$modules,true);};return $rank($a)<=>$rank($b)?:strcmp($a,$b);});
        $state=['id'=>$id,'phase'=>'staged','offer'=>$offer,'manifest'=>$manifest,'modules'=>$modules,'migrations'=>$migrations,'migration_index'=>0,'inflight'=>null,'copy_index'=>0,'owner'=>null,'backups'=>null,'error'=>null,'created'=>time(),'automatic'=>$automatic];
        return $this->save($state);
    }
    public function begin(string $id,int $owner,string $key):array
    {
        $state=$this->state($id);if($state['phase']!=='staged')throw new \RuntimeException('This release is not awaiting approval.');
        if($state['offer']['expires']<time())throw new \RuntimeException('Prepared release offer expired; cancel and check again.');
        Package::inspect($this->runPath($id).'/release.zip',$key,$state['offer']);if($this->identity()['build']!==$state['offer']['base_build'])throw new \RuntimeException('Installed build changed.');
        foreach($state['manifest']['files'] as $file)if(!Package::matches(Package::destination($this->root,$file['path']),$file['previous_sha256']))throw new \RuntimeException('Installation changed since preview: '.$file['path']);
        $state['owner']=$owner;$state['approved_at']=time();$state['phase']='backup';return $this->save($state);
    }
    public function step(string $id,string $key):array
    {
        $state=$this->state($id);$dir=$this->runPath($id);
        if(!in_array($state['phase'],['backup','copy','migrate','health'],true))throw new \RuntimeException('No automatic update step is available in this state.');
        try{
            // Never trust the staged file across requests just because an earlier check passed.
            if(Package::inspect($dir.'/release.zip',$key,$state['offer'])!==$state['manifest'])throw new \RuntimeException('Update journal does not match the signed manifest.');
            $signedSql=array_column(array_filter($state['manifest']['files'],static fn($entry)=>str_ends_with($entry['path'],'.sql')),'sha256','path');foreach($state['migrations'] as $path)if(!isset($signedSql[$path]))throw new \RuntimeException('Migration plan contains an unsigned path.');
            if($state['phase']==='backup'){
                $state['backups']=($this->backup)($dir,(int)$state['owner']);
                if(!is_array($state['backups'])||empty($state['backups']['verified']))throw new \RuntimeException('Required backups did not verify.');
                if(!mkdir($dir.'/before',0700))throw new \RuntimeException('Recovery directory unavailable.');
                foreach($state['manifest']['files'] as $index=>$file){$dest=Package::destination($this->root,$file['path']);if(!Package::matches($dest,$file['previous_sha256']))throw new \RuntimeException('File changed during backup.');if($file['previous_sha256']!==null){$backup=$dir.'/before/'.$index;if(!copy($dest,$backup)||!Package::matches($backup,$file['previous_sha256']))throw new \RuntimeException('Code recovery copy failed.');chmod($backup,0600);}}
                $state['phase']='copy';return $this->save($state);
            }
            if(empty($state['backups']['verified']))throw new \RuntimeException('Verified backup checkpoint missing.');
            $this->verifyBackups($dir,$state);
            if($state['phase']==='copy'){
                $files=$state['manifest']['files'];$start=microtime(true);$copied=0;
                while($state['copy_index']<count($files)&&$copied<20&&microtime(true)-$start<2){$index=$state['copy_index'];$file=$files[$index];if($file['path']!=='app/release.json')$this->replace($dir,$file,$id);$state['copy_index']++;$copied++;$this->save($state);}
                if($state['copy_index']===count($files))$state['phase']='migrate';return $this->save($state);
            }
            if($state['phase']==='migrate'){
                if($state['inflight']!==null)throw new \RuntimeException('A migration may have been interrupted. Manual reconciliation or database recovery is required.');
                $path=$state['migrations'][$state['migration_index']]??null;
                if($path!==null){if(!Package::matches(Package::destination($this->root,$path),$signedSql[$path]))throw new \RuntimeException('Migration file differs from the signed release.');$state['inflight']=$path;$this->save($state);($this->migrate)($path,(int)$state['owner']);$state['inflight']=null;$state['migration_index']++;return $this->save($state);}
                $state['phase']='health';return $this->save($state);
            }
            foreach($state['manifest']['files'] as $file)if($file['path']!=='app/release.json'&&!Package::matches(Package::destination($this->root,$file['path']),$file['sha256']))throw new \RuntimeException('Post-install file verification failed.');
            ($this->health)($state);
            foreach($state['manifest']['files'] as $file)if($file['path']==='app/release.json')$this->replace($dir,$file,$id);
            $state['phase']='complete';$state['completed']=time();return $this->save($state);
        }catch(\Throwable $error){$state['error']=$error->getMessage();$state['failed_phase']=$state['phase'];$state['phase']='recovery_required';$this->save($state);throw $error;}
    }
    private function verifyBackups(string $dir,array $state):void
    {
        $full=$state['phase']==='health'||$state['phase']==='copy'&&$state['copy_index']===0||$state['phase']==='migrate'&&$state['migration_index']===0;
        foreach(['database'=>'database-recovery.zip','site'=>'site-before.zip'] as $prefix=>$name){$path=$dir.'/'.$name;$hash=$state['backups'][$prefix.'_sha256']??'';$size=$state['backups'][$prefix.'_bytes']??0;clearstatcache(true,$path);
            if(!is_string($hash)||!preg_match('/^[a-f0-9]{64}$/D',$hash)||!is_int($size)||$size<1||!is_file($path)||is_link($path)||filesize($path)!==$size||$full&&!hash_equals($hash,hash_file('sha256',$path)))throw new \RuntimeException('A verified recovery backup is missing or changed.');
        }
    }
    private function replace(string $dir,array $file,string $id):void
    {
        $dest=Package::destination($this->root,$file['path']);if(Package::matches($dest,$file['sha256']))return;
        if(!Package::matches($dest,$file['previous_sha256']))throw new \RuntimeException('Destination was modified: '.$file['path']);
        $parent=dirname($dest);if(!is_dir($parent)&&!mkdir($parent,0755,true))throw new \RuntimeException('Could not create application directory.');Package::destination($this->root,$file['path']);
        $temp=$parent.'/.opshub-update-'.$id;if(is_link($temp))throw new \RuntimeException('Linked application staging file.');
        $zip=new \ZipArchive();if($zip->open($dir.'/release.zip',\ZipArchive::RDONLY)!==true)throw new \RuntimeException('Staged ZIP unavailable.');
        try{$data=$zip->getFromName('payload/'.$file['path']);if(!is_string($data)||!hash_equals($file['sha256'],hash('sha256',$data))||file_put_contents($temp,$data,LOCK_EX)!==strlen($data))throw new \RuntimeException('Application file write failed.');
            chmod($temp,is_file($dest)?fileperms($dest)&0777:0644);if(!rename($temp,$dest))throw new \RuntimeException('Application file replacement failed.');if(function_exists('opcache_invalidate'))opcache_invalidate($dest,true);
        }finally{$zip->close();}
    }
    public function cancel(string $id):array
    {
        $state=$this->state($id);if($state['phase']!=='staged')throw new \RuntimeException('An approved or failed installation requires recovery, not cancellation.');$state['phase']='cancelled';return $this->save($state);
    }
}
