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
        $types = $this->options($connection['items'], 'type', ['fixed'=>'Fixed inventory']);
        $statuses = $this->options($connection['items'], 'status');
        $type = Request::input('type', '');
        $type = is_string($type) && isset($types[$type]) ? $type : '';
        $status = Request::input('status', '');
        $status = is_string($status) && isset($statuses[$status]) ? $status : '';
        $filters = array_filter(['q'=>$query, 'type'=>$type, 'status'=>$status], static fn(string $value): bool => $value !== '');
        $requestedPage = filter_var(Request::input('page', 1), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 1;
        $items = array_filter($connection['items'], static function (array $item) use ($query, $type, $status, $types, $statuses): bool {
            if (($type !== '' && $item['type'] !== $type) || ($status !== '' && $item['status'] !== $status)) {
                return false;
            }
            $text = implode(' ', [$item['name'], $item['type'], $types[$item['type']] ?? '', $item['category'], $item['location'], $statuses[$item['status']] ?? '']);
            return $query === '' || mb_stripos($text, $query) !== false;
        });
        usort($items, static fn(array $a, array $b): int => strnatcasecmp($a['name'], $b['name']) ?: ($a['id'] <=> $b['id']));
        $total = count($items);
        $pages = max(1, (int)ceil($total / 50));
        $page = min($requestedPage, $pages);
        $items = array_slice($items, ($page - 1) * 50, 50);
        $lastSynced = $connection['last_synced_at'] ?? null;
        $attention = !empty($connection['last_error']);
        View::renderModule('gpims', 'inventory', compact('items', 'query', 'type', 'status', 'types', 'statuses', 'filters', 'page', 'pages', 'total', 'lastSynced', 'attention'));
    }

    private function options(array $items, string $field, array $labels = []): array
    {
        $options = [];
        foreach ($items as $item) {
            $value = $item[$field];
            if ($value !== null && trim($value) !== '') {
                $options[$value] = $labels[$value] ?? ucfirst(str_replace(['_', '-'], ' ', $value));
            }
        }
        natcasesort($options);
        return $options;
    }

    public function settings(): void
    {
        Auth::requirePermission('gpims.manage');
        $connection = Connection::display(Connection::agency());
        unset($connection['items']);
        $accessCheck = Session::pullFlash('gpims_access');
        View::renderModule('gpims', 'settings', compact('connection', 'accessCheck'));
    }

    public function checkAccess(): void
    {
        Auth::requirePermission('gpims.manage');
        Csrf::verify();
        try {
            Session::flash('gpims_access', Connection::checkAccess(Connection::agency()));
        } catch (ApiException $error) {
            $message = match ($error->getCode()) {
                401 => 'GPIMS rejected the saved token. Check whether it is active in GPIMS.',
                403 => 'GPIMS refused the connection check. Confirm that the token has read access and the API URL uses HTTPS.',
                429 => 'GPIMS is limiting requests. Wait briefly and check access again.',
                default => $error->getMessage(),
            };
            Session::flash('error', $message);
        }
        Url::redirect('admin/gpims');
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
            Connection::save($agency, trim($base), trim($token), Request::input('automatic_sync') === '1',
                Request::input('allow_pseudo_cron') === '1');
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
