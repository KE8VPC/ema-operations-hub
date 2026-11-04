<?php
declare(strict_types=1);
namespace App\Core;

/** Protected database/file recovery archives. Agency exports use ownership, never shared access. */
final class BackupVault
{
    public const MAX_BYTES=536870912;
    private const PRIVATE_TABLES=['passkey_users','passkey_credentials','passkey_attempts','app_settings','core_backups','audit_logs','audit_log','email_queue','email_tokens','user_sessions','sessions','two_factor_recovery_codes','email_notification_preferences','roles','permissions','user_roles','role_permissions','scheduled_jobs','scheduled_job_runs','schema_migrations','module_migrations','modules','event_outbox'];
    private const SECRET_COLUMNS=['password_hash','two_factor_secret','two_factor_enabled','two_factor_confirmed_at','encrypted_refresh_token','encrypted_access_token','encrypted_client_secret','refresh_token','access_token','client_secret','api_key','token_hash','code_hash','encrypted_credentials','credentials_json'];

    public static function directory():string
    {
        $dir=ROOT_PATH.'/storage/backups';
        if(is_link($dir))throw new HttpException(503,'The backup directory must not be a symbolic link.');
        if(!is_dir($dir)&&!mkdir($dir,0700,true))throw new HttpException(503,'The protected backup directory could not be created.');
        @chmod($dir,0700);
        if(file_put_contents($dir.'/.htaccess',"Require all denied\n",LOCK_EX)===false)throw new HttpException(503,'The backup directory protection could not be written.');
        return $dir;
    }

    public static function password(?int $organizationId):string
    {
        $lock=fopen(self::directory().'/password.lock','c');if(!$lock||!flock($lock,LOCK_EX))throw new HttpException(503,'Backup password storage is busy.');
        try{
        // A second request may have created the password before this lock was acquired.
        $key='backup.password.'.($organizationId??'site');$query=Database::connection()->prepare('SELECT setting_value FROM app_settings WHERE setting_key=?');$query->execute([$key]);$saved=(string)($query->fetchColumn()?:'');
        if($saved!=='')return SecretBox::decrypt($saved,'backup-vault-password');
        $password=bin2hex(random_bytes(24));Settings::set($key,SecretBox::encrypt($password,'backup-vault-password'),null);return $password;
        }finally{flock($lock,LOCK_UN);fclose($lock);}
    }

    public static function inventory(\PDO $pdo):array
    {
        $tables=[];
        foreach($pdo->query("SELECT TABLE_NAME,ENGINE FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_TYPE='BASE TABLE' ORDER BY TABLE_NAME")->fetchAll() as $row){
            $name=$row['TABLE_NAME'];if(!preg_match('/^[a-zA-Z0-9_]+$/',$name))throw new HttpException(503,'Unsupported database table name.');
            if(strtoupper((string)$row['ENGINE'])!=='INNODB')throw new HttpException(503,'Consistent backups require InnoDB tables: '.$name);
            $tables[$name]=array_column($pdo->query('SHOW COLUMNS FROM `'.$name.'`')->fetchAll(),'Field');
            foreach($tables[$name] as $column)if(!preg_match('/^[a-zA-Z0-9_]+$/',$column))throw new HttpException(503,'Unsupported database column name.');
        }
        $foreign=$pdo->query("SELECT TABLE_NAME,COLUMN_NAME,REFERENCED_TABLE_NAME,REFERENCED_COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL")->fetchAll();
        return [$tables,$foreign];
    }

    /** Generate SQL predicates from ownership-bearing parents; unknown/global tables fail closed. */
    public static function agencyPredicates(array $tables,array $foreign,int $id):array
    {
        $cache=[];$visiting=[];$aliasSequence=0;
        $scope=function(string $table,int $depth=0)use(&$scope,&$cache,&$visiting,&$aliasSequence,$tables,$foreign,$id):?string{
            if(array_key_exists($table,$cache))return $cache[$table];
            if(!isset($tables[$table])||in_array($table,self::PRIVATE_TABLES,true)||$depth>12||isset($visiting[$table]))return null;
            if($table==='organizations')return $cache[$table]='x.id='.$id;
            $base=null;foreach(['owner_organization_id','owning_organization_id','organization_id'] as $column)if(in_array($column,$tables[$table],true)){$base='x.`'.$column.'`='.$id;break;}
            $visiting[$table]=true;$parents=[];
            foreach($foreign as $fk){
                if($fk['TABLE_NAME']!==$table||in_array($fk['REFERENCED_TABLE_NAME'],['organizations','users','user_organizations'],true))continue;
                $parent=$scope($fk['REFERENCED_TABLE_NAME'],$depth+1);if($parent===null)continue;
                $alias='p'.(++$aliasSequence);$parent=str_replace('x.',$alias.'.',$parent);
                $exists='EXISTS(SELECT 1 FROM `'.$fk['REFERENCED_TABLE_NAME'].'` '.$alias.' WHERE '.$alias.'.`'.$fk['REFERENCED_COLUMN_NAME'].'`=x.`'.$fk['COLUMN_NAME'].'` AND ('.$parent.'))';
                $parents[]=['required'=>$exists,'safe'=>'(x.`'.$fk['COLUMN_NAME'].'` IS NULL OR '.$exists.')'];
            }
            unset($visiting[$table]);
            if($base!==null)return $cache[$table]=$base.($parents?' AND '.implode(' AND ',array_column($parents,'safe')):'');
            return $cache[$table]=$parents?'('.implode(' OR ',array_column($parents,'required')).') AND '.implode(' AND ',array_column($parents,'safe')):null;
        };
        $result=[];foreach(array_keys($tables) as $table){$predicate=$scope($table);if($predicate!==null)$result[$table]=$predicate;}return $result;
    }

    public static function path(string $token):string
    {
        if(!preg_match('/^[a-f0-9]{32}$/',$token))throw new HttpException(404,'Backup not found.');
        return self::directory().'/'.$token.'.zip';
    }

    private static function add(\ZipArchive $zip,string $source,string $name,string $password,int &$bytes):void
    {
        $size=filesize($source);if($size===false||($bytes+=$size)>self::MAX_BYTES)throw new HttpException(503,'Backup exceeds the 512 MiB generation limit. Use a hosting-level backup for this data size.');
        if(!$zip->addFile($source,$name)||!$zip->setEncryptionName($name,\ZipArchive::EM_AES_256,$password))throw new HttpException(503,'An encrypted backup entry could not be created.');
    }

    public static function create(?int $organizationId,?int $userId=null,bool $retain=true):array
    {
        if(!class_exists(\ZipArchive::class)||!\ZipArchive::isEncryptionMethodSupported(\ZipArchive::EM_AES_256))throw new HttpException(503,'PHP ZIP with AES-256 support is required for backups.');
        $dir=self::directory();$lock=fopen($dir.'/generation.lock','c');if(!$lock||!flock($lock,LOCK_EX|LOCK_NB))throw new HttpException(409,'Another backup is being created. Try again shortly.');
        $pdo=Database::connection();$token=bin2hex(random_bytes(16));$path=self::path($token);$data=$dir.'/'.$token.'.tmp';$zip=new \ZipArchive();$handle=null;$buffered=null;$success=false;
        try{
            // Interrupted requests can leave working files; only this protected generation lock may clean them.
            foreach(glob($dir.'/*.tmp')?:[] as $stale)if(preg_match('/^[a-f0-9]{32}\.tmp$/',basename($stale))&&!is_link($stale)&&filemtime($stale)<time()-3600)unlink($stale);
            $password=self::password($organizationId);[$tables,$foreign]=self::inventory($pdo);
            $predicates=$organizationId?self::agencyPredicates($tables,$foreign,$organizationId):[];
            if($zip->open($path,\ZipArchive::CREATE|\ZipArchive::EXCL)!==true)throw new HttpException(503,'The backup file could not be opened.');
            $handle=fopen($data,'xb');if(!$handle)throw new HttpException(503,'The backup working file could not be opened.');@chmod($data,0600);
            $write=function(string $text)use($handle):void{if(ftell($handle)+strlen($text)>self::MAX_BYTES)throw new HttpException(503,'Database export exceeds the 512 MiB limit.');if(fwrite($handle,$text)!==strlen($text))throw new HttpException(503,'Backup storage is full or unwritable.');};
            $schemas=[];$binary=[];
            if(!$organizationId)foreach(array_keys($tables) as $table){
                $schemas[$table]=$pdo->query('SHOW CREATE TABLE `'.$table.'`')->fetch()['Create Table'];
                foreach($pdo->query('SHOW COLUMNS FROM `'.$table.'`')->fetchAll() as $column){
                    if(str_contains($column['Extra'],'GENERATED'))$tables[$table]=array_values(array_diff($tables[$table],[$column['Field']]));
                    $binary[$table][$column['Field']]=(bool)preg_match('/blob|binary|^bit\b/i',$column['Type']);
                }
            }
            $buffered=$pdo->getAttribute((defined('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY')?constant('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY'):constant('PDO::MYSQL_ATTR_USE_BUFFERED_QUERY')));$pdo->setAttribute((defined('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY')?constant('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY'):constant('PDO::MYSQL_ATTR_USE_BUFFERED_QUERY')),false);
            $pdo->exec('SET TRANSACTION ISOLATION LEVEL REPEATABLE READ');$pdo->beginTransaction();
            $counts=[];$files=[];$skipped=[];
            if(!$organizationId)$write("-- OPSHUB recovery export\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\n");
            else $write('{"format":"opshub-agency-data-v1","organization_id":'.$organizationId.',"tables":{');
            $firstTable=true;
            foreach($tables as $table=>$columns){
                if($organizationId&&!isset($predicates[$table])){$skipped[]=$table;continue;}
                if(!$organizationId)$write($schemas[$table].";\n");
                else{$write(($firstTable?'':',').json_encode($table).':[');$firstTable=false;}
                $counts[$table]=0;$firstRow=true;
                // Do not restore live sessions, single-use links or stale backup catalog entries.
                $empty=!$organizationId&&in_array($table,['core_backups','app_sessions','user_sessions','sessions','email_tokens'],true);
                if(!$empty){
                    $query=$pdo->query('SELECT '.($organizationId?'x.*':'`'.implode('`,`',$columns).'`').' FROM `'.$table.'` x'.($organizationId?' WHERE '.$predicates[$table]:''));
                    try{while($row=$query->fetch(\PDO::FETCH_ASSOC)){
                        ++$counts[$table];
                        if($organizationId){
                            foreach(array_keys($row) as $column)if(in_array($column,self::SECRET_COLUMNS,true)||preg_match('/(?:password|secret|token|credential|api_key)/i',$column))unset($row[$column]);
                            foreach(['stored_name','stored_path','file_path'] as $column)if(!empty($row[$column])&&is_string($row[$column])){
                                $prefix=$table==='document_library_files'?'storage/document-library/':'storage/uploads/';
                                $files[str_starts_with($row[$column],'storage/')?$row[$column]:$prefix.$row[$column]]=true;
                            }
                            if($table==='organizations'&&!empty($row['logo_file']))$files['storage/uploads/organization-logos/'.basename($row['logo_file'])]=true;
                            $write(($firstRow?'':',').json_encode($row,JSON_UNESCAPED_SLASHES|JSON_INVALID_UTF8_SUBSTITUTE|JSON_THROW_ON_ERROR));$firstRow=false;
                        }else{
                            $values=[];foreach($row as $column=>$value){$expression="UNHEX('".bin2hex((string)$value)."')";$values[]=$value===null?'NULL':($binary[$table][$column]?$expression:'CONVERT('.$expression.' USING utf8mb4)');}
                            $write('INSERT INTO `'.$table.'` (`'.implode('`,`',$columns).'`) VALUES ('.implode(',',$values).");\n");
                        }
                    }}finally{$query->closeCursor();}
                }
                if($organizationId)$write(']');
            }
            if($organizationId)$write('}}');
            else $write("UPDATE scheduled_jobs SET is_enabled=0,allow_pseudo_cron=0,lease_token=NULL,lease_expires_at=NULL;\nUPDATE app_settings SET setting_value='0' WHERE setting_key IN ('email.enabled','scheduler.pseudo_cron_enabled');\nSET FOREIGN_KEY_CHECKS=1;\n");
            $pdo->commit();$pdo->setAttribute((defined('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY')?constant('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY'):constant('PDO::MYSQL_ATTR_USE_BUFFERED_QUERY')),$buffered);$buffered=null;fclose($handle);$handle=null;
            $bytes=0;self::add($zip,$data,$organizationId?'agency-data.json':'database.sql',$password,$bytes);
            $missing=[];$added=0;
            foreach(['uploads','document-library'] as $folder){
                $prefix='storage/'.$folder.'/';$root=realpath(ROOT_PATH.'/storage/'.$folder);
                if($root===false){foreach(array_keys($files) as $file)if(str_starts_with($file,$prefix))$missing[]=$file;continue;}
                $candidates=$organizationId?array_keys($files):new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($root,\FilesystemIterator::SKIP_DOTS));
                foreach($candidates as $candidate){
                    if($organizationId&&!str_starts_with((string)$candidate,$prefix))continue;
                    $relative=$organizationId?substr((string)$candidate,strlen($prefix)):str_replace('\\','/',substr($candidate->getPathname(),strlen($root)+1));
                    if(str_contains($relative,'..')||str_starts_with($relative,'/')||str_contains($relative,':')){$missing[]=$prefix.$relative;continue;}
                    $source=$root.'/'.$relative;$real=realpath($source);
                    if(!$real||!str_starts_with(str_replace('\\','/',$real),str_replace('\\','/',$root).'/')||is_link($source)||!is_file($real)){if($organizationId||is_link($source))$missing[]=$prefix.$relative;continue;}
                    self::add($zip,$real,$prefix.str_replace('\\','/',$relative),$password,$bytes);++$added;
                }
            }
            if(!$organizationId&&is_file(ROOT_PATH.'/config/app.php'))self::add($zip,ROOT_PATH.'/config/app.php','recovery/original-config.php',$password,$bytes);
            $summary=['format'=>'opshub-backup-v1','scope'=>$organizationId?'agency':'site','organization_id'=>$organizationId,'created_at'=>date(DATE_ATOM),'timezone'=>Config::get('app.timezone'),'application_key_fingerprint'=>$organizationId?null:hash('sha256',(string)Config::get('app.key')),'tables'=>$counts,'file_count'=>$added,'missing_files'=>$missing,'excluded_tables'=>$skipped,'external_audio_included'=>false,'file_snapshot'=>'Files copied after database snapshot; uploads must be quiet for a strict point-in-time recovery.','site_recovery'=>'Use the matching application version and original application key. Background jobs are disabled in the SQL export.'];
            $manifest=json_encode($summary,JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
            if($bytes+strlen($manifest)>self::MAX_BYTES||!$zip->addFromString('manifest.json',$manifest)||!$zip->setEncryptionName('manifest.json',\ZipArchive::EM_AES_256,$password))throw new HttpException(503,'The encrypted backup manifest could not be created within the size limit.');
            if(!$zip->close())throw new HttpException(503,'The backup could not be finalized.');@chmod($path,0600);
            $size=filesize($path);$hash=hash_file('sha256',$path);
            $stmt=$pdo->prepare('INSERT INTO core_backups(organization_id,scope,file_token,byte_size,sha256,summary_json,created_by,created_at) VALUES(?,?,?,?,?,?,?,NOW())');$stmt->execute([$organizationId,$organizationId?'agency':'site',$token,$size,$hash,json_encode($summary,JSON_THROW_ON_ERROR),$userId]);$id=(int)$pdo->lastInsertId();$success=true;
            if($retain)self::retain($organizationId);return ['id'=>$id,'size'=>$size,'tables'=>count($counts),'files'=>$added,'missing'=>count($missing)];
        }finally{
            if($pdo->inTransaction())$pdo->rollBack();if($buffered!==null)$pdo->setAttribute((defined('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY')?constant('Pdo\Mysql::ATTR_USE_BUFFERED_QUERY'):constant('PDO::MYSQL_ATTR_USE_BUFFERED_QUERY')),$buffered);
            if(is_resource($handle))fclose($handle);if(is_file($data))unlink($data);
            if(!$success){try{$zip->close();}catch(\Throwable){}if(is_file($path))unlink($path);}
            flock($lock,LOCK_UN);fclose($lock);
        }
    }

    public static function retain(?int $organizationId):void
    {
        $q=Database::connection()->prepare('SELECT id,file_token FROM core_backups WHERE organization_id <=> ? ORDER BY id DESC LIMIT 1000 OFFSET 4');$q->execute([$organizationId]);
        foreach($q->fetchAll() as $row)self::remove($row);
    }
    public static function remove(array $row):void
    {
        $path=self::path($row['file_token']);if(is_file($path)&&!unlink($path))throw new HttpException(503,'The backup file could not be deleted.');
        Database::connection()->prepare('DELETE FROM core_backups WHERE id=?')->execute([$row['id']]);
    }
    public static function tick():array
    {
        $pdo=Database::connection();$scopes=[null];foreach($pdo->query('SELECT id FROM organizations WHERE is_active=1 ORDER BY id')->fetchAll(\PDO::FETCH_COLUMN) as $id)$scopes[]=(int)$id;
        foreach($scopes as $id){if($id!==null&&!AgencyAutomation::allows('backup',(int)$id))continue;$q=$pdo->prepare('SELECT MAX(created_at) FROM core_backups WHERE organization_id <=> ?');$q->execute([$id]);$last=$q->fetchColumn();if($last&&strtotime($last)>time()-604800)continue;
            $result=self::create($id);return ['message'=>'Weekly '.($id?'agency':'site').' backup saved. Tables: '.$result['tables'].'; files: '.$result['files'].'; missing files: '.$result['missing'].'.','scanned'=>1,'imported'=>1,'errors'=>$result['missing']?1:0];}
        return ['message'=>'Weekly backups are current.','scanned'=>0,'imported'=>0,'errors'=>0];
    }
}
