<?php
declare(strict_types=1);
/** Deliberate CLI-only disaster recovery into an empty configured database. */
if(PHP_SAPI!=='cli'){http_response_code(404);exit;}
require dirname(__DIR__).'/app/bootstrap.php';
set_exception_handler(static function(Throwable $error):void{fwrite(STDERR,"Recovery stopped: ".$error->getMessage()."\nIf tables were created, use a new empty target database before retrying.\n");exit(1);});
use App\Core\{BackupVault,Config,Database};
$path=$argv[1]??'';
if(!is_file($path)||filesize($path)>BackupVault::MAX_BYTES)throw new RuntimeException('Specify a valid encrypted site backup ZIP under 512 MiB.');
fwrite(STDOUT,"Backup password (input is visible; do not put it in command history): ");$password=rtrim((string)fgets(STDIN),"\r\n");
$zip=new ZipArchive();if($zip->open($path)!==true)throw new RuntimeException('Archive could not be opened.');$zip->setPassword($password);unset($password);
$manifest=$zip->getFromName('manifest.json');if($manifest===false)throw new RuntimeException('Incorrect password or damaged archive.');$manifest=json_decode($manifest,true,512,JSON_THROW_ON_ERROR);
if(($manifest['format']??'')!=='opshub-backup-v1'||($manifest['scope']??'')!=='site')throw new RuntimeException('This must be an entire-site recovery archive. Agency exports cannot be restored by this tool.');
if(!hash_equals((string)($manifest['application_key_fingerprint']??''),hash('sha256',(string)Config::get('app.key'))))throw new RuntimeException('Configure the original application key from recovery/original-config.php before recovery. Edit database settings to point to a new empty target.');
$pdo=Database::connection();if($pdo->query('SHOW TABLES')->fetch())throw new RuntimeException('The configured target database is not empty. No records were changed.');
$files=[];$total=0;
for($i=0;$i<$zip->numFiles;$i++){
    $stat=$zip->statIndex($i);$name=$stat['name'];$total+=(int)$stat['size'];if($total>BackupVault::MAX_BYTES)throw new RuntimeException('Archive exceeds the unpacked size limit.');
    if(in_array($name,['manifest.json','database.sql','recovery/original-config.php'],true))continue;
    if(!preg_match('~^storage/(uploads|document-library)/[^\\\\:]+$~',$name)||str_contains($name,'..'))throw new RuntimeException('Unexpected archive path.');
    $target=ROOT_PATH.'/'.$name;$parent=dirname($target);
    for($check=$parent;str_starts_with($check,ROOT_PATH.'/storage');$check=dirname($check))if(is_link($check))throw new RuntimeException('Recovery cannot write through a symbolic link.');
    if(in_array(basename($name),['.gitkeep','.htaccess'],true))continue;
    if(file_exists($target)||is_link($target))throw new RuntimeException('A destination upload already exists. Use clean upload directories for recovery.');
    $files[$name]=$target;
}
fwrite(STDOUT,'Target database: '.Config::get('db.name')."\nType RESTORE to proceed: ");if(trim((string)fgets(STDIN))!=='RESTORE')throw new RuntimeException('Confirmation not supplied.');
$stream=$zip->getStream('database.sql');if(!$stream)throw new RuntimeException('Database entry could not be decrypted.');$statement='';
try{while(($line=fgets($stream))!==false){if($statement===''&&str_starts_with($line,'--'))continue;$statement.=$line;if(strlen($statement)>33554432)throw new RuntimeException('SQL statement exceeds the recovery limit.');if(str_ends_with(rtrim($line),';')){$pdo->exec($statement);$statement='';}}if(trim($statement)!=='')throw new RuntimeException('Database entry is truncated.');}finally{fclose($stream);}
foreach($files as $name=>$target){$directory=dirname($target);if(!is_dir($directory)&&!mkdir($directory,0750,true))throw new RuntimeException('Upload directory could not be created.');$input=$zip->getStream($name);$output=fopen($target,'xb');if(!$input||!$output)throw new RuntimeException('Upload recovery could not be opened.');try{if(stream_copy_to_stream($input,$output)===false)throw new RuntimeException('Upload recovery failed.');}finally{fclose($input);fclose($output);}@chmod($target,0640);}
$zip->close();fwrite(STDOUT,"Database and local uploads recovered. Polling, scanning, email and pseudo-cron remain disabled. Review the site's URL, timezone, accounts, credentials and source folders before resuming service.\n");
