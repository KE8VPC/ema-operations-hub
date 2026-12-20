<?php
declare(strict_types=1);
namespace App\Core {
    final class DocumentFixtureRedirect extends \RuntimeException {}
    // Intercept the response transport; controllers, permissions and SQL are real.
    final class Url {
        public static function to(string $path=''):string{return '/customer/'.ltrim($path,'/');}
        public static function redirect(string $path):never{throw new DocumentFixtureRedirect($path);}
    }
}
namespace {
    use App\Core\{Auth,Config,Csrf,Database,DocumentFixtureRedirect,HttpException,ModuleRegistry,Session,SessionRegistry,Settings,SingleAgencyMode};
    use Modules\AgencyProcedures\{DocumentChangePolicy as Policy,Procedures};
    use Modules\AgencyProcedures\Controllers\ProcedureController;

    $stage=$argv[1]??'';
    if(PHP_SAPI!=='cli'||!is_file($stage.'/config/app.php'))throw new RuntimeException('Supply a disposable staged installation.');
    require $stage.'/app/bootstrap.php';
    set_exception_handler(static function(Throwable $error):never{fwrite(STDERR,(string)$error.PHP_EOL);exit(1);});
    if(Config::get('db.host')!=='127.0.0.1'||(int)Config::get('db.port')!==33317||!str_starts_with((string)Config::get('db.name'),'ema_smoke_documents_'))throw new RuntimeException('Disposable local document database only.');
    $pdo=Database::connection();ModuleRegistry::boot();ModuleRegistry::requireActive('agency-procedures');Session::start();
    $agency=SingleAgencyMode::organizationId();
    if(!$agency){$pdo->exec("INSERT INTO organizations(name,slug,created_at,updated_at) VALUES('Fictional workflow agency','document-workflow-fixture',NOW(),NOW())");$agency=(int)$pdo->lastInsertId();Settings::set(SingleAgencyMode::KEY,(string)$agency,null);}
    $tag=bin2hex(random_bytes(5));$users=[];
    foreach(['author','reviewer','reader'] as $kind){
        $pdo->prepare('INSERT INTO roles(name,slug,created_at) VALUES(?,?,NOW())')->execute(['Fictional document '.$kind,'doc-'.$tag.'-'.$kind]);$role=(int)$pdo->lastInsertId();
        $permissions=$kind==='reader'?['procedures.view']:['procedures.view','procedures.manage','procedures.approve'];
        foreach($permissions as $permission){$q=$pdo->prepare('INSERT INTO role_permissions(role_id,permission_id) SELECT ?,id FROM permissions WHERE slug=?');$q->execute([$role,$permission]);if($q->rowCount()!==1)throw new RuntimeException('Missing document permission.');}
        $pdo->prepare('INSERT INTO users(organization_id,name,email,password_hash,is_active,created_at,updated_at) VALUES(?,?,?,?,1,NOW(),NOW())')->execute([$agency,'Fictional '.$kind,$kind.'-'.$tag.'@example.invalid','disabled-test-credential']);$users[$kind]=(int)$pdo->lastInsertId();
        $pdo->prepare('INSERT INTO user_roles(user_id,role_id) VALUES(?,?)')->execute([$users[$kind],$role]);
    }
    $switch=static function(int $id):void{Session::put('user_id',$id);if(!SessionRegistry::register($id))throw new RuntimeException('Fixture session registration failed.');Auth::refresh();};
    $count=0;$check=static function(bool $ok,string $label)use(&$count):void{if(!$ok)throw new RuntimeException($label);$count++;};
    $deny=static function(callable $action,int $status)use($check,$pdo):void{try{$action();}catch(HttpException $error){$check($error->status===$status,'Expected refusal '.$status);$check(!$pdo->inTransaction(),'Refused action leaves no transaction');return;}throw new RuntimeException('Unexpected successful mutation.');};
    $controller=new ProcedureController();
    $post=static function(string $method,array $values)use($controller):void{$_GET=[];$_POST=['_csrf'=>Csrf::token(),...$values];try{$controller->$method();}catch(DocumentFixtureRedirect){return;}throw new RuntimeException('Expected completed response.');};
    $read=static function(int $id)use($pdo):array{$q=$pdo->prepare('SELECT * FROM help_local_procedures WHERE id=?');$q->execute([$id]);return $q->fetch();};
    $snapshot=static function(int $id,int $revision)use($pdo):array{$q=$pdo->prepare('SELECT * FROM document_library_revisions WHERE document_id=? AND revision_number=?');$q->execute([$id,$revision]);return $q->fetch();};
    $switch($users['author']);$fields=['organization_id'=>(string)$agency,'title'=>'TEST ONLY document '.$tag,'body'=>'Approved fictional content','document_type'=>'procedure','hierarchy_style'=>'none','visibility'=>'organization','approval_authority'=>'Synthetic acceptance authority'];
    $post('save',$fields);$id=(int)$pdo->query('SELECT MAX(id) FROM help_local_procedures')->fetchColumn();$check($read($id)['status']==='draft','Actual controller creates draft');
    $post('workflow',['id'=>(string)$id,'target'=>'under_review']);
    $switch($users['reviewer']);$post('workflow',['id'=>(string)$id,'target'=>'approved']);$approved=$snapshot($id,1);
    $check((int)$read($id)['approved_by']===$users['reviewer'],'Independent initial approval recorded');
    $switch($users['author']);$request=Policy::create($read($id),'revision','TEST ONLY replacement for local acceptance',null);
    $deny(static fn()=>Policy::decide($request,'approve','Self review'),403);
    $check($read($id)['status']==='approved'&&$snapshot($id,1)===$approved,'Self-review rejection preserves approved record');
    $switch($users['reviewer']);Policy::decide($request,'approve','Independent revision authorization');
    $check($read($id)['status']==='draft'&&(int)$read($id)['revision']===2,'Authorization creates replacement draft');
    $switch($users['author']);$post('save',[...$fields,'id'=>(string)$id,'revision'=>'2','body'=>'Fictional replacement content']);
    $check((int)$read($id)['revision']===3,'Save creates versioned replacement');
    $deny(static fn()=>$post('save',[...$fields,'id'=>(string)$id,'revision'=>'2','body'=>'Stale content']),409);
    $check($read($id)['body']==='Fictional replacement content','Stale write preserves current content');
    $post('workflow',['id'=>(string)$id,'target'=>'under_review']);
    $switch($users['reader']);$copy=Procedures::document($id,false,false);$check((int)$copy['revision']===1&&$copy['body']==='Approved fictional content','Reader retains approved copy during review');
    $deny(static fn()=>$post('workflow',['id'=>(string)$id,'target'=>'approved']),409);
    $switch($users['author']);$deny(static fn()=>$post('workflow',['id'=>(string)$id,'target'=>'approved']),403);
    $switch($users['reviewer']);$deny(static fn()=>$post('workflow',['id'=>(string)$id,'target'=>'draft','reason'=>'no']),422);
    $post('workflow',['id'=>(string)$id,'target'=>'draft','reason'=>'TEST ONLY needs correction']);
    $check($read($id)['status']==='draft'&&$read($id)['submitted_by']===null,'Return unlocks draft and clears submission');
    $check(Policy::latest($id)['status']==='approved','Return retains revision authorization');
    $switch($users['author']);$post('save',[...$fields,'id'=>(string)$id,'revision'=>'3','body'=>'Corrected fictional replacement']);
    $post('workflow',['id'=>(string)$id,'target'=>'under_review']);$switch($users['reviewer']);$post('workflow',['id'=>(string)$id,'target'=>'approved']);
    $check(Policy::latest($id)['status']==='completed','Replacement approval completes change request');
    $check($snapshot($id,1)===$approved,'Original approved snapshot remains unchanged');
    $switch($users['reader']);$copy=Procedures::document($id,false,false);$check((int)$copy['revision']===4&&$copy['body']==='Corrected fictional replacement','Reader advances only after final approval');
    $switch($users['author']);$deletion=Policy::create($read($id),'deletion','TEST ONLY retire fictional document',null);
    $deny(static fn()=>Policy::decide($deletion,'approve','Self deletion review'),403);
    $switch($users['reviewer']);Policy::decide($deletion,'reject','TEST ONLY retain the approved copy');
    $check($read($id)['status']==='approved','Deletion rejection retains approved document');
    $switch($users['author']);$deletion=Policy::create($read($id),'deletion','TEST ONLY retained deletion acceptance',null);
    $switch($users['reviewer']);Policy::decide($deletion,'approve','Independent retirement review');
    $check($read($id)['status']==='deleted'&&Policy::latest($id)['status']==='completed','Authorized deletion changes retained state');
    $switch($users['reader']);$deny(static fn()=>Procedures::document($id,false,false),404);
    $check($snapshot($id,1)===$approved&&$snapshot($id,4)['body']==='Corrected fictional replacement','Retirement retains both approved snapshots');
    echo "$count document save/review/return/retirement checks passed on disposable native MySQL. Real controllers, permissions and sessions; injected test identities and redirect transport; no hosted accounts or provider calls.\n";
}
