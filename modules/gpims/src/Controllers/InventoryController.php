<?php
declare(strict_types=1);

namespace Modules\Gpims\Controllers;

use App\Core\{Audit, Auth, Csrf, HttpException, Request, Session, Url, View};
use Plugins\GpimsInventory\{ApiException, Connection};

final class InventoryController
{
    public function index(): void
    {
        Auth::requirePermission('gpims.view');
        $connection = Connection::display(Connection::agency());
        $query = Request::input('q', '');
        $query = is_string($query) ? mb_substr(trim($query), 0, 100) : '';
        $requestedPage = filter_var(Request::input('page', 1), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 1;
        $items = array_filter($connection['items'], static function (array $item) use ($query): bool {
            return $query === '' || mb_stripos(implode(' ', [$item['name'], $item['type'], $item['category'], $item['location']]), $query) !== false;
        });
        usort($items, static fn(array $a, array $b): int => strnatcasecmp($a['name'], $b['name']) ?: ($a['id'] <=> $b['id']));
        $total = count($items);
        $pages = max(1, (int)ceil($total / 50));
        $page = min($requestedPage, $pages);
        $items = array_slice($items, ($page - 1) * 50, 50);
        $lastSynced = $connection['last_synced_at'] ?? null;
        $attention = !empty($connection['last_error']);
        View::renderModule('gpims', 'inventory', compact('items', 'query', 'page', 'pages', 'total', 'lastSynced', 'attention'));
    }

    public function settings(): void
    {
        Auth::requirePermission('gpims.manage');
        $connection = Connection::display(Connection::agency());
        unset($connection['items']);
        View::renderModule('gpims', 'settings', compact('connection'));
    }

    public function save(): void
    {
        Auth::requirePermission('gpims.manage');
        Csrf::verify();
        $agency = Connection::agency();
        $base = Request::input('base_url', '');
        $token = Request::input('token', '');
        if (!is_string($base) || !is_string($token)) {
            throw new HttpException(422, 'Enter a GPIMS API URL and token.');
        }
        try {
            Connection::save($agency, trim($base), trim($token), Request::input('automatic_sync') === '1');
            Audit::log('gpims.connection_saved', 'organization', $agency);
            Session::flash('success', 'GPIMS settings saved.');
        } catch (ApiException $error) {
            Session::flash('error', $error->getMessage());
        }
        Url::redirect('admin/gpims');
    }

    public function sync(): void
    {
        Auth::requirePermission('gpims.manage');
        Csrf::verify();
        $agency = Connection::agency();
        $confirmation = Request::input('confirm_identity', '');
        try {
            Connection::poll(true, is_string($confirmation) ? $confirmation : '');
            Audit::log('gpims.inventory_refreshed', 'organization', $agency);
            Session::flash('success', 'GPIMS inventory refreshed.');
        } catch (ApiException $error) {
            Session::flash('error', $error->getMessage());
        }
        Url::redirect('admin/gpims');
    }
}
