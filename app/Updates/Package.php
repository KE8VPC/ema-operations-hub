<?php
declare(strict_types=1);
namespace App\Updates;

final class Package
{
    public static function path(string $name):bool
    {
        if(strlen($name)>240||!preg_match('/^(?:[A-Za-z0-9_-]+\/)*[A-Za-z0-9_-][A-Za-z0-9_.-]*$/D',$name)||str_contains($name,'..'))return false;
        foreach(explode('/',strtolower($name)) as $part)if(preg_match('/^(?:con|prn|aux|nul|com[0-9]|lpt[0-9])(?:\.|$)/',$part)||str_ends_with($part,'.')||in_array($part,['storage','config','uploads','backups','logs'],true))return false;
        // Bootstrap/runner/trust changes require a separately reviewed manual update in v1.
        if(str_starts_with(strtolower($name),'app/updates/')||in_array(strtolower($name),['app/bootstrap.php','tools/recover-application-update.php'],true))return false;
        return (bool)preg_match('#^(?:app/|modules/|plugins/|public/|themes/|database/migrations/)|^(?:index\.php|robots\.txt|site\.webmanifest)$#D',$name);
    }
    public static function inspect(string $path,string $key,array $offer):array
    {
        if(!is_file($path)||is_link($path)||filesize($path)!==$offer['package_bytes']||!hash_equals($offer['package_sha256'],hash_file('sha256',$path)))throw new \RuntimeException('Downloaded package does not match the approved release.');
        $zip=new \ZipArchive();if($zip->open($path,\ZipArchive::RDONLY|\ZipArchive::CHECKCONS)!==true)throw new \RuntimeException('Invalid release ZIP.');
        try{
            if($zip->numFiles<3||$zip->numFiles>5002)throw new \RuntimeException('Invalid release file count.');
            $inventory=[];$seen=[];$total=0;
            for($i=0;$i<$zip->numFiles;$i++){$s=$zip->statIndex($i);$os=0;$attrs=0;if(!$s||!$zip->getExternalAttributesIndex($i,$os,$attrs))throw new \RuntimeException('Unreadable release entry.');$name=$s['name'];$type=($attrs>>16)&0170000;
                if(isset($seen[strtolower($name)])||!in_array($os,[\ZipArchive::OPSYS_DOS,\ZipArchive::OPSYS_UNIX],true)||$os===\ZipArchive::OPSYS_UNIX&&$type!==0100000||($attrs&0x10)||($s['encryption_method']??-1)!==\ZipArchive::EM_NONE||!in_array($s['comp_method'],[\ZipArchive::CM_STORE,\ZipArchive::CM_DEFLATE],true)||$s['size']>20*1024*1024||$s['size']>max(1,$s['comp_size'])*200)throw new \RuntimeException('Duplicate, linked, encrypted or oversized release entry.');
                if(!in_array($name,['manifest.json','manifest.sig'],true)&&(!str_starts_with($name,'payload/')||!self::path(substr($name,8))))throw new \RuntimeException('Protected or unsafe release path.');
                $total+=$s['size'];if($total>100*1024*1024)throw new \RuntimeException('Expanded release exceeds limit.');$seen[strtolower($name)]=true;$inventory[$name]=$s;
            }
            if(!isset($inventory['manifest.json'],$inventory['manifest.sig'])||$inventory['manifest.json']['size']>1048576||$inventory['manifest.sig']['size']!==64)throw new \RuntimeException('Signed release manifest missing.');
            $raw=$zip->getFromName('manifest.json');if(!is_string($raw)||!hash_equals($offer['manifest_sha256'],hash('sha256',$raw)))throw new \RuntimeException('Release manifest differs from the offer.');
            $manifest=Trust::signed($raw,$zip->getFromName('manifest.sig'),$key);
            foreach(['base_build','build','version'] as $f)if(($manifest[$f]??null)!==$offer[$f])throw new \RuntimeException('Release identity mismatch.');
            if(($manifest['format']??'')!=='opshub-release-v1'||!is_string($manifest['min_php']??null)||!is_string($manifest['min_mysql']??null)||!preg_match('/^\d+\.\d+(?:\.\d+)?$/D',$manifest['min_php'])||!preg_match('/^\d+\.\d+(?:\.\d+)?$/D',$manifest['min_mysql'])||!is_array($manifest['files']??null)||!array_is_list($manifest['files'])||!$manifest['files']||count($manifest['files'])+2!==$zip->numFiles)throw new \RuntimeException('Invalid release contract.');
            $files=[];
            foreach($manifest['files'] as $f){$name=$f['path']??'';
                if(!is_string($name)||!self::path($name)||isset($files[strtolower($name)])||!is_int($f['size']??null)||$f['size']<0||!preg_match('/^[a-f0-9]{64}$/D',(string)($f['sha256']??''))||!array_key_exists('previous_sha256',$f)||$f['previous_sha256']!==null&&!preg_match('/^[a-f0-9]{64}$/D',(string)$f['previous_sha256']))throw new \RuntimeException('Invalid release file description.');
                $entry=$inventory['payload/'.$name]??null;if(!$entry||$entry['size']!==$f['size'])throw new \RuntimeException('Release payload inventory mismatch.');
                $stream=$zip->getStream('payload/'.$name);if(!$stream)throw new \RuntimeException('Unreadable release payload.');$hash=hash_init('sha256');$read=hash_update_stream($hash,$stream);fclose($stream);if($read!==$f['size'])throw new \RuntimeException('Release stream byte count mismatch.');if(!hash_equals($f['sha256'],hash_final($hash)))throw new \RuntimeException('Release payload digest mismatch.');$files[strtolower($name)]=$f;
                if(str_ends_with($name,'.sql')){if(!preg_match('#^(?:database/migrations/|(?:modules|plugins)/[a-z0-9-]+/migrations/)[A-Za-z0-9_.-]+\.sql$#D',$name)||$f['previous_sha256']!==null)throw new \RuntimeException('Existing migrations cannot be modified.');$sql=$zip->getFromName('payload/'.$name);if(preg_match('/\b(?:DROP|TRUNCATE|DELETE|REPLACE|MODIFY|CHANGE|RENAME|TRIGGER|PROCEDURE|FUNCTION|EVENT|GRANT|REVOKE|OUTFILE|DUMPFILE|LOAD|CALL)\b/i',$sql))throw new \RuntimeException('This migration needs a separately reviewed manual update.');}
            }
            if(!isset($files['app/release.json']))throw new \RuntimeException('Release identity file missing.');
            $identity=Trust::json($zip->getFromName('payload/app/release.json'));if($identity!==['build'=>$manifest['build'],'version'=>$manifest['version']])throw new \RuntimeException('Invalid installed release identity.');
            if(($manifest['migrations_reviewed_additive']??false)!==true&&array_filter($manifest['files'],static fn($f)=>str_ends_with($f['path'],'.sql')))throw new \RuntimeException('Migrations require publisher review.');
            return $manifest;
        }finally{$zip->close();}
    }
    public static function localOffer(string $archive,string $key,int $floor):array
    {
        if(is_link($archive)||!is_file($archive)||filesize($archive)>Trust::MAX_PACKAGE)throw new \RuntimeException('Uploaded release is missing or too large.');
        $zip=new \ZipArchive();if($zip->open($archive,\ZipArchive::RDONLY|\ZipArchive::CHECKCONS)!==true)throw new \RuntimeException('Uploaded file is not a release ZIP.');
        try{$stat=$zip->statName('manifest.json');if(!$stat||$stat['size']>1048576)throw new \RuntimeException('Uploaded release manifest missing.');$raw=$zip->getFromName('manifest.json',1048577);$signature=$zip->getFromName('manifest.sig',65);if(!is_string($raw)||!is_string($signature))throw new \RuntimeException('Upload a signed updater release, not a clean-install ZIP.');$manifest=Trust::signed($raw,$signature,$key);}
        finally{$zip->close();}
        $offer=Trust::offer(['format'=>'opshub-feed-v1','base_build'=>$manifest['base_build']??null,'build'=>$manifest['build']??null,'version'=>$manifest['version']??null,'sequence'=>$manifest['build']??null,'expires'=>time()+3600,'package_url'=>'https://local-upload.invalid/release.zip','package_bytes'=>filesize($archive),'package_sha256'=>hash_file('sha256',$archive),'manifest_sha256'=>hash('sha256',$raw),'notes'=>$manifest['notes']??'Locally uploaded package; signed release manifest verified.','source'=>'local'],$floor,time());
        self::inspect($archive,$key,$offer);return $offer;
    }
    public static function destination(string $root,string $name):string
    {
        if(!self::path($name))throw new \RuntimeException('Protected destination.');$cursor=$root;
        foreach(explode('/',$name) as $part){$cursor.='/'.$part;if(is_link($cursor))throw new \RuntimeException('Linked destinations are forbidden.');}
        return $cursor;
    }
    public static function matches(string $path,?string $hash):bool
    {
        clearstatcache(true,$path);return $hash===null?!file_exists($path)&&!is_link($path):is_file($path)&&!is_link($path)&&hash_equals($hash,hash_file('sha256',$path));
    }
}
