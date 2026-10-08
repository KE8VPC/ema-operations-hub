<?php
declare(strict_types=1);
namespace Modules\EocCoordination\Controllers;

use App\Core\AgencyScope;
use App\Core\Auth;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\View;

final class EocReportController
{
    public function eoc(): void
    {
        Auth::requirePermission('eoc.view');
        $id = (int) Request::input('id');
        [$scope, $args] = AgencyScope::eocSql('e');
        $stmt = Database::connection()->prepare("SELECT e.*,o.name organization_name,o.logo_file organization_logo_file,o.report_header_text organization_report_header,o.report_footer_text organization_report_footer,o.non_emergency_phone organization_phone,o.contact_email organization_email,o.website organization_website,o.physical_address organization_address FROM eoc_activations e JOIN organizations o ON o.id=e.organization_id WHERE e.id=? AND $scope");
        $stmt->execute([$id, ...$args]);
        $activation = $stmt->fetch();
        if (!$activation) throw new HttpException(404, 'EOC activation not found.');

        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT * FROM operational_periods WHERE activation_id=? ORDER BY period_number');
        $stmt->execute([$id]);
        $periods = $stmt->fetchAll();

        [$incidentScope, $incidentArgs] = AgencyScope::incidentSql('i');
        $stmt = $pdo->prepare("SELECT i.id,i.organization_id,i.incident_number,i.name,i.is_restricted,t.name type_name,s.name status_name,i.opened_at FROM eoc_incidents ei JOIN incidents i ON i.id=ei.incident_id JOIN incident_types t ON t.id=i.type_id JOIN incident_statuses s ON s.id=i.status_id WHERE ei.activation_id=? AND $incidentScope ORDER BY i.opened_at");
        $stmt->execute([$id, ...$incidentArgs]);
        $incidents = array_values(array_filter($stmt->fetchAll(), fn($incident) => !$incident['is_restricted'] || AgencyScope::canViewRestricted((int) $incident['organization_id'])));

        View::render('eoc/report', compact('activation', 'periods', 'incidents'), 'print');
    }
}
