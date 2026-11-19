<?php
declare(strict_types=1);

use Plugins\GpimsInventory\{ApiException, Client, InventorySync};

foreach (['ApiException', 'Client', 'InventorySync'] as $class) {
    require __DIR__ . '/../../plugins/gpims-inventory/src/' . $class . '.php';
}

$count = 0;
function check(bool $ok, string $label): void
{
    global $count;
    if (!$ok) {
        throw new RuntimeException($label);
    }
    $count++;
}

function page(array $rows): array
{
    return ['rows'=>$rows, 'has_more'=>false];
}

function meta(int $tx, int $change, string $generation = 'aaaaaaaa-bbbb-4ccc-8ddd-eeeeeeeeeeee'): array
{
    return ['installation_id'=>'11111111-2222-4333-8444-555555555555', 'integration_id'=>2,
        'data_generation'=>$generation, 'safe_tx_seq'=>$tx, 'safe_change_seq'=>$change];
}

function item(int $id, int $version, int $rev, string $name = 'Stock', string $qty = '12.50'): array
{
    return compact('id', 'version', 'rev', 'name', 'qty') +
        ['type'=>'consumable', 'unit'=>'gal', 'person_name'=>'Private GPIMS name'];
}

function rejects(callable $action, string $label): void
{
    try { $action(); } catch (ApiException) { check(true, $label); return; }
    check(false, $label);
}

check(Client::baseUrl('https://Example.org/gpims/api/v1') === 'https://example.org/gpims/api/v1/', 'Normalize HTTPS endpoint');
foreach (['http://example.org/api/v1/','https://example.org@other.org/api/v1/','https://example.org:8080/api/v1/',
    'https://127.0.0.1/api/v1/','https://example.org/gpims/../api/v1','https://example.org/api/v1?token=secret'] as $url) {
    rejects(static fn()=>Client::baseUrl($url), 'Reject unsafe URL ' . $url);
}
check(!Client::tokenValid("abcdefghijklmnopqrstuvwxyz\r\nX: y"), 'Reject unexpected token characters');
$publicAddress = new ReflectionMethod(Client::class, 'publicAddress');
foreach (['127.0.0.1','10.0.0.5','169.254.169.254','100.64.0.1','224.0.0.1'] as $address) {
    check(!$publicAddress->invoke(null, $address), 'Reject nonpublic destination ' . $address);
}

$start = InventorySync::metadata(static fn()=>meta(4, 3));
foreach (['6e', '1.0.0', 'future-release'] as $appVersion) {
    check(InventorySync::metadata(static fn()=>meta(4, 3) + ['app_version'=>$appVersion]) === $start,
        'Provider app_version does not change connection identity or cursor interpretation');
}
$calls = [];
$refresh = static function (string $path, array $query = []) use (&$calls): array {
    $calls[] = [$path, $query];
    return match ($path) {
        'items' => page([item(1, 2, 4), item(2, 8, 0, 'Restored'), item(3, 3, 0, 'Removed')]),
        'meta' => meta(9, 10),
        'items/changes' => page([
            ['seq'=>5,'item_id'=>1,'kind'=>'updated'],
            ['seq'=>6,'item_id'=>2,'kind'=>'trashed'],
            ['seq'=>10,'item_id'=>3,'kind'=>'purged'],
            ['seq'=>12,'item_id'=>1,'kind'=>'purged'],
        ]),
        'transactions' => page([['seq'=>9,'item_id'=>1,'type'=>'out']]),
        'items/1' => ['item'=>item(1, 5, 9, 'Updated', '11.50')],
        default => throw new RuntimeException('Unexpected call ' . $path),
    };
};
$snapshot = InventorySync::read($refresh, $start, null, true);
check($snapshot['full'] && $snapshot['tx'] === 9 && $snapshot['change'] === 10, 'Publish B marks');
check($snapshot['items'][1]['qty'] === '11.50' && $snapshot['items'][1]['name'] === 'Updated', 'Apply metadata and stock movements during scan');
check($snapshot['items'][2]['name'] === 'Restored' && !isset($snapshot['items'][3]), 'Preserve newer scan row and apply tombstone within B');
check(!array_key_exists('person_name', $snapshot['items'][1]), 'Store only inventory display fields');
check(!in_array('items/3', array_column($calls, 0), true), 'Tombstone needs no detail request');
check(in_array(['transactions',['after'=>4,'limit'=>100]], $calls, true), 'Replay after A');

$next = InventorySync::metadata(static fn()=>meta(9, 12));
$delta = static fn(string $path): array => match ($path) {
    'meta' => meta(9, 12),
    'items/changes' => page([['seq'=>12, 'item_id'=>1, 'kind'=>'purged']]),
    default => throw new RuntimeException('Unexpected delta call ' . $path),
};
$updated = InventorySync::read($delta, $next, $snapshot, false);
check(!$updated['full'] && $updated['change'] === 12 && !isset($updated['items'][1]), 'Next poll applies changes above B without a full scan');
check(isset($snapshot['items'][1]), 'Previous published snapshot remains intact');
$checkoutMeta = InventorySync::metadata(static fn()=>meta(14, 10));
$checkout = InventorySync::read(static fn(string $path)=>match ($path) {
    'meta' => meta(14, 10),
    'transactions' => page([['seq'=>14, 'item_id'=>2, 'type'=>'checkout']]),
    'items/2' => ['item'=>item(2, 8, 14, 'Restored') + ['status'=>'checked_out']],
    default => throw new RuntimeException('Unexpected checkout call'),
}, $checkoutMeta, $snapshot, false);
check($checkout['items'][2]['status'] === 'checked_out' && $checkout['items'][2]['rev'] === 14,
    'A stock-feed checkout refreshes item status even when metadata is unchanged');
rejects(static fn()=>InventorySync::read($delta, InventorySync::metadata(static fn()=>meta(8, 12)), $snapshot, false), 'Reject regressed cursor');
rejects(static fn()=>InventorySync::read(static fn()=>throw new ApiException('Failed request'), $next, $snapshot, false), 'Reject interrupted sync');
rejects(static fn()=>InventorySync::read(static fn(string $path)=>$path === 'items' ? page([]) : meta(9, 12, 'aaaaaaaa-bbbb-4ccc-8ddd-ffffffffffff'), $next, null, true), 'Reject restore or identity change mid-sync');
rejects(static fn()=>InventorySync::read(static fn(string $path)=>$path === 'items'
    ? page([item(2, 0, 0), item(1, 0, 0)]) : meta(9, 12), $next, null, true), 'Reject unordered inventory page');

$expired = static fn(string $path): array => match ($path) {
    'items/changes' => throw new ApiException('Cursor expired', 410, 'cursor_expired'),
    'items' => page([item(2, 8, 0, 'Reconciled')]),
    'meta' => meta(9, 12),
    default => throw new RuntimeException('Unexpected call ' . $path),
};
$reconciled = InventorySync::read($expired, $next, $snapshot, false);
check($reconciled['full'] && $reconciled['items'][2]['name'] === 'Reconciled' && count($reconciled['items']) === 1, 'Expired cursor rebuilds complete inventory');
$v15 = InventorySync::read(static fn(string $path): array => match ($path) {
    'meta' => meta(0, 0),
    'items' => page([
        array_replace(item(1, 0, 0, 'Fixed shelving', '2'), ['type'=>'fixed', 'status'=>'available']),
        array_replace(item(2, 0, 0, 'Later item type', '1'), ['type'=>'future_type']),
    ]),
    default => throw new RuntimeException('Unexpected v1.5 request'),
}, InventorySync::metadata(static fn()=>meta(0, 0)), null, true);
check($v15['items'][1]['type']==='fixed' && $v15['items'][1]['qty']==='2'
    && $v15['items'][2]['type']==='future_type', 'v1.5 fixed inventory and future types survive reconciliation');
rejects(static fn()=>InventorySync::read(static fn()=>throw new ApiException('Cursor ahead', 410, 'cursor_ahead'), $next, $snapshot, false),
    'A cursor ahead of GPIMS must hold for review instead of silently rebuilding');

echo "PASS $count GPIMS endpoint, inventory sync and mock-provider checks.\n";
