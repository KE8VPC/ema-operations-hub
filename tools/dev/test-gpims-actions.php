<?php
declare(strict_types=1);

// Run against a disposable installation created by install-smoke.php.
[$script, $stage, $database] = $argv;
if (!preg_match('/\Aema_smoke_gpims_[a-z0-9_]+\z/D', $database)) {
    throw new RuntimeException('Use a disposable GPIMS smoke database.');
}
require $stage . '/app/bootstrap.php';
restore_exception_handler();

use App\Core\{Database, ModuleRegistry, SingleAgencyMode};
use Modules\Gpims\{ActionHistory, Movement};
use Plugins\GpimsInventory\ApiException;

$checks = 0;
function check(bool $condition, string $message): void
{
    if (!$condition) {
        throw new RuntimeException($message);
    }
    $GLOBALS['checks']++;
}
function expectApiError(callable $action): void
{
    try {
        $action();
    } catch (ApiException) {
        check(true, 'Expected rejection');
        return;
    }
    throw new RuntimeException('Expected a GPIMS validation error.');
}

$pdo = Database::connection();
check($pdo->query('SELECT DATABASE()')->fetchColumn() === $database, 'Wrong test database.');
check((bool)$pdo->query("SELECT id FROM permissions WHERE slug='gpims.write'")->fetchColumn(), 'Write permission missing.');
ModuleRegistry::boot();
$agency = SingleAgencyMode::organizationId();
if (!$agency) {
    $pdo->exec("INSERT INTO organizations(name,slug,created_at,updated_at) VALUES('Fixture agency','gpims-fixture',NOW(),NOW())");
    $agency = (int)$pdo->lastInsertId();
}
$operator = ['id'=>1, 'name'=>'Fixture operator'];
$identity = json_encode(['test-install', 'test-integration', 'test-generation'], JSON_THROW_ON_ERROR);
$base = ['item_id'=>41, 'type'=>'consumable', 'revision'=>17, 'name'=>'Test supplies', 'identity'=>$identity, 'choices'=>[91]];

check(array_keys(Movement::options('fixed', ['read','write'])) === ['restock','adjust'], 'Fixed item options.');
check(array_keys(Movement::options('asset', ['read','write'])) === ['return'], 'Checkout excluded without people scope.');
check(array_keys(Movement::options('asset', ['read','write','read_people'])) === ['checkout','return'], 'Asset options.');
check(Movement::options('future_type', ['read','write']) === [], 'Unknown future item type.');
check(Movement::id('999999999999999999999') === null, 'Oversized identifier.');
$confirmedStock = ['state'=>'confirmed', 'undo_open'=>1, 'operation'=>'use', 'transaction_id'=>17];
foreach (array_keys(Movement::LABELS) as $operation) {
    check(Movement::canReviewUndo(array_replace($confirmedStock, ['operation'=>$operation]))
        === in_array($operation, ['use','restock','adjust'], true), 'GPIMS undo eligibility for ' . $operation);
}
foreach ([['state'=>'pending'], ['undo_open'=>0], ['transaction_id'=>null]] as $change) {
    check(!Movement::canReviewUndo(array_replace($confirmedStock, $change)), 'Ineligible action offered undo.');
}
$cases = [
    ['use','consumable',['qty'=>'2.5','ref'=>' INC-1 '],['qty'=>'2.50','ref'=>'INC-1']],
    ['restock','fixed',['qty'=>'2','lot_expiry'=>'2028-02-29'],['qty'=>'2.00','lot_expiry'=>'2028-02-29']],
    ['adjust','returnable',['counted_qty'=>'0'],['counted_qty'=>'0.00']],
    ['checkout','asset',['person_id'=>'91','due'=>'2027-01-01'],['person_id'=>91,'due'=>'2027-01-01']],
    ['checkout','returnable',['person_id'=>'91','qty'=>'2'],['person_id'=>91,'qty'=>'2.00']],
    ['return','asset',['outcome'=>'needs_attention'],['outcome'=>'needs_attention']],
    ['return','returnable',['outcome'=>'used','issue_id'=>'91','qty'=>'1'],['outcome'=>'used','issue_id'=>91,'qty'=>'1.00']],
    ['undo','',['qty'=>'999'],[]],
];
foreach ($cases as [$operation, $type, $input, $expected]) {
    $review = array_replace($base, compact('operation', 'type'), ['transaction_id'=>399]);
    $payload = Movement::payload($review, $input, $operator);
    $expected = ['by'=>'Fixture operator','by_id'=>'1'] + ($operation === 'undo' ? [] : ['expected_rev'=>17]) + $expected;
    ksort($payload);
    ksort($expected);
    check($payload === $expected,
        'Unexpected wire payload for ' . $type . '/' . $operation);
    check(Movement::path($review) === ($operation === 'undo' ? 'transactions/399/undo' : 'items/41/' . $operation), 'Unexpected endpoint.');
}
$review = $base + ['operation'=>'use'];
foreach (['0', '2.125', '-1', '1e3', '10000000000'] as $bad) {
    expectApiError(fn()=>Movement::payload($review, ['qty'=>$bad], $operator));
}
expectApiError(fn()=>Movement::payload($base + ['operation'=>'restock'], ['qty'=>'1','lot_expiry'=>'2027-02-29'], $operator));
expectApiError(fn()=>Movement::payload(array_replace($base, ['type'=>'asset','operation'=>'checkout']), ['person_id'=>'92'], $operator));
expectApiError(fn()=>Movement::payload(array_replace($base, ['type'=>'returnable','operation'=>'return']), ['issue_id'=>'91','outcome'=>'needs_attention'], $operator));

$snapshot = ['tx'=>37, 'change'=>38, 'items'=>[41=>['id'=>41,'name'=>'Test supplies','qty'=>'6.00','rev'=>17,'version'=>4]]];
$pdo->prepare('INSERT INTO gpims_inventory_connections(organization_id,base_url,encrypted_token,identity_json,snapshot_json) VALUES(?,?,?,?,?)')
    ->execute([$agency, 'https://example.invalid/api/v1/', 'fixture only', $identity, json_encode($snapshot, JSON_THROW_ON_ERROR)]);
$key = bin2hex(random_bytes(16));
$row = ActionHistory::record($agency, $operator, $key, $review, ['qty'=>'2','note'=>'fixture only']);
check(ActionHistory::find($agency + 1, 1, $key) === null && ActionHistory::find($agency, 2, $key) === null, 'Action scope enforced.');
$wire = [];
$uncertain = ActionHistory::send($row, $identity, static function (...$args) use (&$wire): never {
    $wire = $args;
    throw new ApiException('Fixture timeout');
});
check($uncertain['state'] === 'pending', 'A timeout must remain pending.');
expectApiError(fn()=>ActionHistory::record($agency, $operator, bin2hex(random_bytes(16)), $review, ['qty'=>'2']));
$pending = ActionHistory::find($agency, 1, $key);
expectApiError(fn()=>ActionHistory::send($pending, 'changed', fn()=>throw new RuntimeException('POST must never run')));
$confirmed = ActionHistory::send($pending, $identity, static function (...$args) use ($wire): array {
    check($args === $wire, 'Retry must use the same endpoint, body and idempotency key.');
    return ['transaction_id'=>333, 'item'=>['id'=>41,'name'=>'Test supplies','qty'=>'4.00','rev'=>39,'version'=>4]];
});
check($confirmed['state'] === 'confirmed' && $confirmed['transaction_id'] === 333, 'Expected confirmation.');
$completed = ActionHistory::find($agency, 1, $key);
check($completed['request_body'] === null, 'Completed history retains no request content.');
expectApiError(fn()=>ActionHistory::send($completed, $identity, fn()=>throw new RuntimeException('POST must never run')));
$newSnapshot = json_decode($pdo->query('SELECT snapshot_json FROM gpims_inventory_connections')->fetchColumn(), true, 32, JSON_THROW_ON_ERROR);
check($newSnapshot['tx'] === 37 && $newSnapshot['change'] === 38 && $newSnapshot['items'][41]['qty'] === '4.00', 'Refresh the affected item without advancing cursors.');

$other = ActionHistory::record($agency, $operator, bin2hex(random_bytes(16)), $review, ['qty'=>'1']);
$stale = ActionHistory::send($other, $identity, fn()=>throw new ApiException('Untrusted response detail', 409, 'stale_stock'));
check($stale['state'] === 'rejected' && !str_contains($stale['message'], 'Untrusted'), 'Rejected stale stock and used local error text.');
$late = ActionHistory::record($agency, $operator, bin2hex(random_bytes(16)), $review, ['qty'=>'1']);
$pdo->prepare('UPDATE gpims_inventory_actions SET created_at=NOW()-INTERVAL 25 HOUR WHERE action_key=?')->execute([$late['action_key']]);
expectApiError(fn()=>ActionHistory::send(ActionHistory::find($agency, 1, $late['action_key']), $identity, fn()=>throw new RuntimeException('POST must never run')));
check(count(ActionHistory::recent($agency)) === 3 && ActionHistory::recent($agency + 1) === [], 'Activity is scoped to the configured agency.');
echo "$checks GPIMS action and journal checks passed. All GPIMS replies were fixtures.\n";
