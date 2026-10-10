<?php
declare(strict_types=1);
require $argv[1].'/app/bootstrap.php';
use App\Core\{Auth,Config,Database,AdministrationNavigation,RelationshipDeletion,HttpException};
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
if(Config::get('db.host')!=='127.0.0.1'||Config::get('db.port')!=33317||!str_starts_with(Config::get('db.name'),'ema_smoke_'))throw new RuntimeException('Disposable local database only.');
$pdo=Database::connection();$tag=bin2hex(random_bytes(6));$orgs=[];$users=[];$inc=0;$rule=0;
function actor(array $user):void{(new ReflectionProperty(Auth::class,'user'))->setValue(null,$user);(new ReflectionProperty(Auth::class,'permissions'))->setValue(null,null);}
function check(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
$admin=$pdo->query('SELECT * FROM users WHERE id=1')->fetch();actor($admin);
try{
    foreach(['owner','partner'] as $name){$pdo->prepare("INSERT INTO organizations(name,slug,type,is_active,created_at,updated_at) VALUES(?,?,'Other',1,NOW(),NOW())")->execute([$name,$name.$tag]);$orgs[]=(int)$pdo->lastInsertId();}
    foreach($orgs as $org){$pdo->prepare('INSERT INTO users(organization_id,name,email,password_hash,is_active,created_at,updated_at) VALUES(?,?,?,?,1,NOW(),NOW())')->execute([$org,'Fixture','fixture'.$org.$tag.'@example.invalid','unused']);$uid=(int)$pdo->lastInsertId();$users[]=$uid;$pdo->prepare("INSERT INTO user_roles SELECT ?,id FROM roles WHERE slug='agency-admin'")->execute([$uid]);$pdo->prepare("INSERT INTO user_organizations(user_id,organization_id,is_active,can_view_incidents,can_update_incidents,created_at,updated_at) VALUES(?,?,1,1,1,NOW(),NOW())")->execute([$uid,$org]);}
    $createRule=static function()use($pdo,$orgs):int{$pdo->prepare("INSERT INTO agency_relationships(owner_organization_id,partner_organization_id,automatic_share,is_active,created_at,updated_at) VALUES(?,?,1,1,NOW(),NOW())")->execute($orgs);return (int)$pdo->lastInsertId();};$rule=$createRule();
    $pdo->prepare("INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,opened_at,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,(SELECT MIN(id) FROM incident_types),(SELECT MIN(id) FROM incident_statuses),(SELECT MIN(id) FROM incident_priorities),NOW(),1,1,NOW(),NOW())")->execute([$orgs[0],'FIXTURE-'.$tag,'Sharing fixture']);$inc=(int)$pdo->lastInsertId();
    $pdo->prepare("INSERT INTO incident_shares(incident_id,organization_id,share_source,shared_by,shared_at,updated_at) VALUES(?,?,'agency_relationship',1,NOW(),NOW())")->execute([$inc,$orgs[1]]);
    check(RelationshipDeletion::preview($rule)['shareCount']===1,'preview counts automatic shares');
    $userQuery=$pdo->prepare('SELECT * FROM users WHERE id=?');$userQuery->execute([$users[1]]);actor($userQuery->fetch());
    try{RelationshipDeletion::preview($rule);throw new RuntimeException('Partner could delete owner rule');}catch(HttpException $e){check($e->status===404,'partner cannot manage owning agency rule');}
    $userQuery->execute([$users[0]]);actor($userQuery->fetch());check(RelationshipDeletion::preview($rule)['shareCount']===1,'owning agency administrator can manage rule');
    $groups=AdministrationNavigation::groups();$urls=array_merge(...array_values(array_map(static fn($items)=>array_column($items,'url'),$groups)));check(in_array('admin/agency-relationships',$urls,true)&&!in_array('admin/updates',$urls,true),'agency navigation exposes sharing and hides site-only updates');
    try{RelationshipDeletion::delete($rule,'','keep');throw new RuntimeException('Confirmation missing');}catch(HttpException $e){check($e->status===422,'delete requires confirmation');}
    RelationshipDeletion::delete($rule,'DELETE','keep');check((int)$pdo->query("SELECT COUNT(*) FROM incident_shares WHERE incident_id=$inc AND revoked_at IS NULL")->fetchColumn()===1,'delete rule preserves existing shares by choice');
    $rule=$createRule();actor($admin);RelationshipDeletion::delete($rule,'DELETE','revoke');check((int)$pdo->query("SELECT COUNT(*) FROM incident_shares WHERE incident_id=$inc AND revoked_at IS NOT NULL")->fetchColumn()===1,'site administrator can delete and revoke automatic shares');
    $rule=$createRule();$pdo->exec("UPDATE incident_shares SET share_source='manual',revoked_at=NULL WHERE incident_id=$inc");RelationshipDeletion::delete($rule,'DELETE','revoke');check((int)$pdo->query("SELECT COUNT(*) FROM incident_shares WHERE incident_id=$inc AND revoked_at IS NULL")->fetchColumn()===1,'manual sharing remains');
    check(isset(AdministrationNavigation::groups()['System']),'site administrator sees system group');
}finally{actor($admin);if($inc)$pdo->prepare('DELETE FROM incidents WHERE id=?')->execute([$inc]);foreach($users as $id)$pdo->prepare('DELETE FROM users WHERE id=?')->execute([$id]);foreach($orgs as $id)$pdo->prepare('DELETE FROM organizations WHERE id=?')->execute([$id]);}
