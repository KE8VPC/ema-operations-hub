<?php
declare(strict_types=1);

namespace Modules\EocCoordination\Controllers;

use App\Core\{AgencyScope, Auth, Database, HttpException, Request, View};

final class ResourceReportController
{
    public const STATUSES = [
        'requested'=>'Requested', 'approved'=>'Approved', 'assigned'=>'Assigned',
        'en_route'=>'En route', 'on_scene'=>'On scene', 'fulfilled'=>'Fulfilled',
        'released'=>'Released', 'denied'=>'Denied', 'cancelled'=>'Cancelled',
    ];

    public function report(): void
    {
        Auth::requirePermission('eoc.view');
        Auth::requirePermission('eoc.print');
        $id = filter_var(Request::input('id'), FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]);
        if (!$id) throw new HttpException(404, 'EOC activation not found.');
        [$scope, $args] = AgencyScope::eocSql('e');
        $pdo = Database::connection();
        $query = $pdo->prepare("SELECT e.*,o.name organization_name,o.logo_file organization_logo_file
            FROM eoc_activations e JOIN organizations o ON o.id=e.organization_id WHERE e.id=? AND $scope");
        $query->execute([$id, ...$args]);
        $activation = $query->fetch();
        if (!$activation) throw new HttpException(404, 'EOC activation not found.');
        $query = $pdo->prepare('SELECT id,period_number,start_at,end_at FROM operational_periods WHERE activation_id=? ORDER BY period_number');
        $query->execute([$id]);
        $periods = $query->fetchAll();
        $status = Request::input('status', '');
        if (!is_string($status) || ($status !== '' && !isset(self::STATUSES[$status]))) {
            throw new HttpException(422, 'Select a valid resource status.');
        }
        $period = Request::input('period', '');
        if (!is_string($period) || ($period !== '' && $period !== '0' &&
            (!ctype_digit($period) || !filter_var($period, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) || !in_array((int)$period, array_map('intval', array_column($periods, 'id')), true)))) {
            throw new HttpException(422, 'Select a period from this activation.');
        }
        $periodLabel = 'All operational periods';
        $where = 'rr.activation_id=?';
        $parameters = [$id];
        if ($status !== '') { $where .= ' AND rr.status=?'; $parameters[] = $status; }
        if ($period === '0') {
            $where .= ' AND rr.operational_period_id IS NULL';
            $periodLabel = 'Activation-wide requests';
        } elseif ($period !== '') {
            $where .= ' AND rr.operational_period_id=?';
            $parameters[] = (int)$period;
            foreach ($periods as $row) if ((int)$row['id'] === (int)$period) $periodLabel = 'Operational period ' . $row['period_number'];
        }
        if (!AgencyScope::canViewRestricted((int)$activation['organization_id'])) {
            $where .= " AND rr.sensitivity='internal'";
        }
        $query = $pdo->prepare("SELECT rr.*,op.period_number,requester.name requesting_organization_name,
            supplier.name supplying_organization_name,u.name updated_by_name
            FROM eoc_resource_requests rr
            LEFT JOIN operational_periods op ON op.id=rr.operational_period_id AND op.activation_id=rr.activation_id
            JOIN organizations requester ON requester.id=rr.requesting_organization_id
            LEFT JOIN organizations supplier ON supplier.id=rr.supplying_organization_id
            LEFT JOIN users u ON u.id=rr.updated_by
            WHERE $where ORDER BY rr.request_number,rr.id");
        $query->execute($parameters);
        $requests = $query->fetchAll();
        $statuses = self::STATUSES;
        $counts = array_fill_keys(array_keys($statuses), 0);
        foreach ($requests as $row) if (isset($counts[$row['status']])) $counts[$row['status']]++;
        View::renderModule('eoc-coordination', 'eoc/resource-report',
            compact('activation', 'periods', 'period', 'periodLabel', 'status', 'statuses', 'requests', 'counts'), 'print');
    }
}
