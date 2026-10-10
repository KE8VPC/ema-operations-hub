<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\Config;use App\Core\Database;use App\Core\OrganizationDeletion;use App\Core\HttpException;
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();$slug='delete-test-'.bin2hex(random_bytes(8));
$pdo->prepare("INSERT INTO organizations(name,slug,type,is_active,created_at,updated_at) VALUES(? ,?,'Other',1,NOW(),NOW())")->execute(['Disposable deletion fixture',$slug]);$id=(int)$pdo->lastInsertId();
try{
    if(OrganizationDeletion::preview($id)['blocked'])throw new RuntimeException('Unused organization blocked');
    try{OrganizationDeletion::delete($id,'');throw new RuntimeException('Confirmation bypass');}catch(HttpException $e){if($e->status!==422)throw $e;}
    $pdo->prepare('UPDATE users SET organization_id=? WHERE id=1')->execute([$id]);
    if(!OrganizationDeletion::preview($id)['blocked'])throw new RuntimeException('Linked user missed');
    try{OrganizationDeletion::delete($id,'DELETE');throw new RuntimeException('Linked user deletion bypass');}catch(HttpException $e){if($e->status!==409)throw $e;}
    $pdo->exec('UPDATE users SET organization_id=1 WHERE id=1');
    OrganizationDeletion::delete($id,'DELETE');
    $stmt=$pdo->prepare('SELECT COUNT(*) FROM organizations WHERE id=?');$stmt->execute([$id]);if($stmt->fetchColumn()!=0)throw new RuntimeException('Organization still exists');
    echo "PASS unused preview; confirmation required; linked users detected; blocked deletion rolls back; permanent removal\n";
}finally{$pdo->exec('UPDATE users SET organization_id=1 WHERE id=1');$pdo->prepare('DELETE FROM organizations WHERE id=?')->execute([$id]);}
