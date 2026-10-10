<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{BackupVault,Config,Database};
set_exception_handler(static function(Throwable $error):void{fwrite(STDERR,$error->getMessage()."\n");exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$source=$argv[1];$tag=bin2hex(random_bytes(5));$stage=sys_get_temp_dir().'/opshub-backup-cli-'.$tag;
foreach(['app','config','tools','storage/uploads','storage/document-library','storage/logs','storage/cache'] as $dir)mkdir($stage.'/'.$dir,0700,true);
$files=new RecursiveIteratorIterator(new RecursiveDirectoryIterator($source.'/app',FilesystemIterator::SKIP_DOTS));foreach($files as $file){if(!$file->isFile())continue;$relative=substr($file->getPathname(),strlen($source)+1);$target=$stage.'/'.$relative;if(!is_dir(dirname($target)))mkdir(dirname($target),0700,true);copy($file->getPathname(),$target);}
copy($source.'/config/defaults.php',$stage.'/config/defaults.php');copy(__DIR__.'/../restore-site-backup.php',$stage.'/tools/restore-site-backup.php');
$db='ema_smoke_backupcli_'.$tag;$pdo=Database::connection();$pdo->exec('CREATE DATABASE `'.$db.'` CHARACTER SET utf8mb4');$config=Config::all();$config['db']['name']=$db;file_put_contents($stage.'/config/app.php',"<?php\nreturn ".var_export($config,true).";\n");
$row=$pdo->query("SELECT * FROM core_backups WHERE scope='site' ORDER BY id DESC LIMIT 1")->fetch();$path=BackupVault::path($row['file_token']);$password=BackupVault::password(null);
$command=[PHP_BINARY,'-n','-d','extension_dir='.ini_get('extension_dir'),'-d','extension=pdo_mysql','-d','extension=zip','-d','extension=sodium','-d','extension=mbstring',$stage.'/tools/restore-site-backup.php',$path];
$run=function()use($command,$password):array{$pipes=[];$process=proc_open($command,[0=>['pipe','r'],1=>['pipe','w'],2=>['pipe','w']],$pipes);if(!is_resource($process))throw new RuntimeException('CLI process failed.');fwrite($pipes[0],$password."\nRESTORE\n");fclose($pipes[0]);$output=stream_get_contents($pipes[1]);$errors=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);return [proc_close($process),$output,$errors];};
[$code,$output,$errors]=$run();if($code!==0||!str_contains($output,'Database and local uploads recovered.'))throw new RuntimeException('CLI recovery failed: '.$errors);echo "PASS CLI recovery completes into empty MySQL target\n";
$target=new PDO('mysql:host=127.0.0.1;port=33317;dbname='.$db.';charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);if((int)$target->query('SELECT COUNT(*) FROM scheduled_jobs WHERE is_enabled=1')->fetchColumn()!==0)throw new RuntimeException('Recovered jobs active.');echo "PASS CLI recovery leaves background jobs disabled\n";
[$code,$output,$errors]=$run();if($code===0||!str_contains($errors,'not empty'))throw new RuntimeException('CLI did not reject nonempty target.');echo "PASS CLI refuses second restore over populated database\n";
echo "Recovery installation retained for inspection: $stage\n";
