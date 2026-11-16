<?php
declare(strict_types=1);

use App\Core\{Auth, Config, Csrf, Database, HttpException, ModuleRegistry, Session, SessionRegistry, Settings, SingleAgencyMode};
use Modules\AgencyProcedures\{AcknowledgmentReport, Procedures};
use Modules\AgencyProcedures\Controllers\{AcknowledgmentController, ReaderController};

$stage = $argv[1] ?? '';
require $stage . '/app/bootstrap.php';
if (Config::get('db.host') !== '127.0.0.1' || (int)Config::get('db.port') !== 33317
    || !str_starts_with((string)Config::get('db.name'), 'ema_smoke_documents_')) {
    throw new RuntimeException('Use a disposable local document smoke-test database.');
}
set_exception_handler(static function (Throwable $error): never {
    fwrite(STDERR, $error->getMessage().PHP_EOL);
    exit(1);
});
$pdo = Database::connection();
ModuleRegistry::boot();
Session::start();

function useUser(int $id): void
{
    Session::put('user_id', $id);
    if (!SessionRegistry::register($id)) {
        throw new RuntimeException('Fixture session registration failed.');
    }
    Auth::refresh();
}

$checkCount = 0;
function check(bool $result, string $name): void
{
    global $checkCount;
    if (!$result) throw new RuntimeException($name);
    $checkCount++;
}

function denied(callable $attempt, int $expected): void
{
    try {
        $attempt();
    } catch (HttpException $error) {
        check($error->status === $expected, 'Expected HTTP '.$expected.', received '.$error->status);
        return;
    }
    throw new RuntimeException('Expected access or validation refusal.');
}

$pdo->exec("INSERT INTO organizations(name,slug,created_at,updated_at)
    VALUES ('Local agency','local-doc-fixture',NOW(),NOW()),('Legacy agency','legacy-doc-fixture',NOW(),NOW())");
$agency = (int)$pdo->query("SELECT id FROM organizations WHERE slug='local-doc-fixture'")->fetchColumn();
$other = (int)$pdo->query("SELECT id FROM organizations WHERE slug='legacy-doc-fixture'")->fetchColumn();
Settings::set(SingleAgencyMode::KEY, (string)$agency, null);
$admin = (int)$pdo->query('SELECT MIN(id) FROM users')->fetchColumn();
$pdo->exec("INSERT INTO roles(name,slug,created_at) VALUES ('Fixture reader','fixture-doc-reader',NOW()),('Fixture manager','fixture-doc-manager',NOW())");
$pdo->exec("INSERT INTO role_permissions(role_id,permission_id)
    SELECT r.id,p.id FROM roles r CROSS JOIN permissions p
    WHERE r.slug IN ('fixture-doc-reader','fixture-doc-manager') AND
          (p.slug IN ('procedures.view','procedures.acknowledge')
          OR (r.slug='fixture-doc-manager' AND p.slug='procedures.manage'))");
$user = $pdo->prepare('INSERT INTO users(organization_id,name,email,password_hash,is_active,created_at,updated_at) VALUES(?,?,?,?,?,NOW(),NOW())');
$role = $pdo->prepare('INSERT INTO user_roles(user_id,role_id) SELECT ?,id FROM roles WHERE slug=?');
$users = [];
foreach (['Reader'=>[$agency,1,'reader'], 'Inactive reader'=>[$agency,0,'reader'],
    'Former outside reader'=>[$other,1,'reader'], 'Pending reader'=>[null,1,'reader'], 'Document manager'=>[$agency,1,'manager']] as $name=>[$owner,$active,$kind]) {
    $user->execute([$owner,$name,strtolower(str_replace(' ','-',$name)).'@example.invalid','disabled-fixture-password',$active]);
    $users[$name] = (int)$pdo->lastInsertId();
    $role->execute([$users[$name],'fixture-doc-'.$kind]);
}
$doc = $pdo->prepare('INSERT INTO help_local_procedures(organization_id,title,body,status,revision,approved_revision_number,visibility,created_at,updated_at)
    VALUES(?,?,?,\'draft\',3,2,?,NOW(),NOW())');
$snapshot = $pdo->prepare('INSERT INTO document_library_revisions(document_id,revision_number,title,body,metadata_json,created_at) VALUES(?,2,?,?,?,NOW())');
$documents = [];
foreach (['Open policy'=>[$agency,'organization'], 'Restricted policy'=>[$agency,'restricted'], 'Legacy policy'=>[$other,'organization']] as $title=>[$owner,$visibility]) {
    $doc->execute([$owner,'Replacement draft','Draft body',$visibility]);
    $documents[$title] = (int)$pdo->lastInsertId();
    $snapshot->execute([$documents[$title],$title,'Approved body',json_encode(['visibility'=>$visibility],JSON_THROW_ON_ERROR)]);
}
$open = $documents['Open policy'];
$ack = $pdo->prepare('INSERT INTO document_library_acknowledgments(document_id,revision_number,user_id,acknowledged_at) VALUES(?,?,?,NOW())');
foreach (['Reader','Inactive reader','Former outside reader'] as $name) $ack->execute([$open,2,$users[$name]]);
$ack->execute([$open,1,$users['Pending reader']]);

useUser($admin);
$document = Procedures::document($open, false, false);
check($document['title'] === 'Open policy' && (int)$document['revision'] === 2, 'Report targets the approved snapshot during replacement drafting.');
$report = AcknowledgmentReport::forDocument($document, 100);
$names = array_column($report['rows'], 'acknowledged_at', 'name');
check($report['acknowledged'] === 2 && $report['pending'] === 3 && $report['page'] === 1, 'Current revision totals and paging match scope.');
check(isset($names['Reader'], $names['Inactive reader']) && !array_key_exists('Former outside reader', $names), 'Scoped acknowledgment history is preserved.');
check(array_key_exists('Pending reader', $names) && $names['Pending reader'] === null, 'Acknowledgment of revision 1 does not count for revision 2.');
$restricted = Procedures::document($documents['Restricted policy'], false, false);
check(AcknowledgmentReport::forDocument($restricted, 1)['pending'] === 1, 'Restricted audience requires restricted permission.');
$_GET = ['id'=>$documents['Legacy policy']];
denied(static fn()=>(new AcknowledgmentController())->index(),404);
useUser($users['Document manager']);
$_GET = ['id'=>$open];
ob_start();
(new AcknowledgmentController())->index();
$html = ob_get_clean();
check(str_contains($html,'Document acknowledgments') && str_contains($html,'Open policy')
    && str_contains($html,'2 acknowledged') && !str_contains($html,'Former outside reader'), 'Manager can render the scoped acknowledgment report.');
$_GET = ['id'=>$documents['Restricted policy']];
denied(static fn()=>(new AcknowledgmentController())->index(),403);
useUser($users['Reader']);
$_GET = ['id'=>$open];
denied(static fn()=>(new AcknowledgmentController())->index(),403);
$_POST = ['document_id'=>$open,'revision'=>'1','read_confirmed'=>'1','_csrf'=>Csrf::token()];
denied(static fn()=>(new ReaderController())->acknowledge(),409);
$_POST['revision'] = '2';
unset($_POST['read_confirmed']);
denied(static fn()=>(new ReaderController())->acknowledge(),422);

useUser($users['Pending reader']);
$_POST['read_confirmed'] = '1';
$_POST['_csrf'] = Csrf::token();
register_shutdown_function(static function () use ($pdo, $open, $users): void {
    global $checkCount;
    $q = $pdo->prepare('SELECT COUNT(*) FROM document_library_acknowledgments WHERE document_id=? AND revision_number=2 AND user_id=?');
    $q->execute([$open,$users['Pending reader']]);
    if ((int)$q->fetchColumn() !== 1) {
        fwrite(STDERR, "The current revision acknowledgment was not saved.\n");
        exit(1);
    }
    echo 'PASS '.($checkCount + 1)." acknowledgment report, revision and permission checks on disposable MySQL.\n";
});
(new ReaderController())->acknowledge();
