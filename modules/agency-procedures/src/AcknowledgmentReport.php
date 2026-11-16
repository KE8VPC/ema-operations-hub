<?php
declare(strict_types=1);

namespace Modules\AgencyProcedures;

use App\Core\{AgencyWorkspace, Auth, Database, HttpException, SingleAgencyMode};

final class AcknowledgmentReport
{
    private const PAGE_SIZE = 50;

    public static function canView(array $document): bool
    {
        return Auth::can('procedures.view') && Auth::can('procedures.manage')
            && DocumentChangePolicy::owner((int)$document['organization_id'])
            && (($document['visibility'] ?? '') !== 'restricted' || Auth::can('procedures.restricted'))
            && (in_array($document['status'], ['approved', 'published'], true)
                || (!empty($document['approved_revision_number']) && in_array($document['status'], ['draft', 'under_review'], true)));
    }

    public static function forDocument(array $document, int $page): array
    {
        if (!self::canView($document)) {
            throw new HttpException(404, 'Document not found.');
        }
        $organization = (int)$document['organization_id'];
        $visibility = $document['visibility'] ?? '';
        $eligible = '0=1';
        if (in_array($visibility, ['organization', 'restricted'], true)) {
            $eligible = 'u.is_active=1 AND ' . AgencyWorkspace::permissionSql('u.id', (string)$organization, 'procedures.view')
                . ' AND ' . AgencyWorkspace::permissionSql('u.id', (string)$organization, 'procedures.acknowledge');
            if ($visibility === 'restricted') {
                $eligible .= ' AND ' . AgencyWorkspace::permissionSql('u.id', (string)$organization, 'procedures.restricted');
            }
        }
        $scope = SingleAgencyMode::userCondition('u');
        $roster = "SELECT u.id, u.name, a.acknowledged_at, CASE WHEN $eligible THEN 1 ELSE 0 END AS eligible
            FROM users u
            LEFT JOIN document_library_acknowledgments a
                ON a.user_id=u.id AND a.document_id=? AND a.revision_number=?
            WHERE $scope";
        $args = [(int)$document['id'], (int)$document['revision']];
        $pdo = Database::connection();
        $count = $pdo->prepare("SELECT COUNT(acknowledged_at) AS acknowledged,
            COUNT(CASE WHEN eligible=1 AND acknowledged_at IS NULL THEN 1 END) AS pending
            FROM ($roster) readers");
        $count->execute($args);
        $totals = $count->fetch();
        $acknowledged = (int)$totals['acknowledged'];
        $pending = (int)$totals['pending'];
        $pages = max(1, (int)ceil(($acknowledged + $pending) / self::PAGE_SIZE));
        $page = max(1, min($pages, $page));
        $offset = ($page - 1) * self::PAGE_SIZE;
        $rows = $pdo->prepare("SELECT name, acknowledged_at FROM ($roster) readers
            WHERE eligible=1 OR acknowledged_at IS NOT NULL
            ORDER BY CASE WHEN acknowledged_at IS NULL THEN 0 ELSE 1 END, name, id
            LIMIT " . self::PAGE_SIZE . " OFFSET $offset");
        $rows->execute($args);
        return ['rows'=>$rows->fetchAll(), 'acknowledged'=>$acknowledged, 'pending'=>$pending, 'page'=>$page, 'pages'=>$pages];
    }
}
