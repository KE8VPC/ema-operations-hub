<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\AgencyScope;
use App\Core\Auth;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\View;

final class ReportController
{
    public function incident(): void
    {
        Auth::requirePermission('incidents.view');
        $id = (int) Request::input('id');
        [$scope, $args] = AgencyScope::incidentSql('i');
        $sql = "SELECT i.*,t.name type_name,s.name status_name,p.name priority_name,o.name organization_name,o.logo_file organization_logo_file,o.report_header_text organization_report_header,o.report_footer_text organization_report_footer,o.non_emergency_phone organization_phone,o.contact_email organization_email,o.website organization_website,o.physical_address organization_address FROM incidents i JOIN incident_types t ON t.id=i.type_id JOIN incident_statuses s ON s.id=i.status_id JOIN incident_priorities p ON p.id=i.priority_id JOIN organizations o ON o.id=i.organization_id WHERE i.id=? AND $scope";
        $stmt = Database::connection()->prepare($sql);
        $stmt->execute([$id, ...$args]);
        $incident = $stmt->fetch();
        if (!$incident || $incident['is_restricted'] && !AgencyScope::canViewRestricted((int) $incident['organization_id'])) throw new HttpException(404, 'Incident not found.');
        $pdo = Database::connection();
        $stmt = $pdo->prepare('SELECT a.*,u.name author_name FROM incident_activity a JOIN users u ON u.id=a.created_by WHERE a.incident_id=? ORDER BY a.created_at');
        $stmt->execute([$id]);
        $activity = $stmt->fetchAll();
        $stmt = $pdo->prepare('SELECT io.*,o.name organization_name FROM incident_organizations io JOIN organizations o ON o.id=io.organization_id WHERE io.incident_id=? ORDER BY o.name');
        $stmt->execute([$id]);
        $participants = $stmt->fetchAll();
        $stmt = $pdo->prepare('SELECT n.*,o.name organization_name,u.name author_name FROM incident_narratives n JOIN organizations o ON o.id=n.organization_id JOIN users u ON u.id=n.author_id WHERE n.incident_id=? AND n.status<>"draft" ORDER BY n.created_at');
        $stmt->execute([$id]);
        $memberIds = AgencyScope::organizationIds();
        $narratives = array_values(array_filter($stmt->fetchAll(), fn($n) => !$n['is_restricted'] || Auth::isSystemAdmin() || in_array((int) $n['organization_id'], $memberIds, true) && AgencyScope::canViewRestricted((int) $n['organization_id'])));
        $stmt = $pdo->prepare('SELECT up.*,u.name uploader_name FROM uploads up JOIN users u ON u.id=up.uploaded_by WHERE up.incident_id=? ORDER BY up.created_at');
        $stmt->execute([$id]);
        $attachments = $stmt->fetchAll();
        $photos = array_values(array_filter($attachments, fn(array $file): bool => ($file['media_kind'] ?? '') === 'image' || in_array($file['mime_type'], ['image/jpeg','image/png'], true)));
        $otherAttachments = array_values(array_filter($attachments, fn(array $file): bool => !in_array($file, $photos, true)));
        $mapSummary=null;
        if(Auth::can('mapping.view')&&isset(\App\Core\ModuleRegistry::enabled()['operational-map'])){
            try{$mapSummary=\Modules\OperationalMap\MapData::incidentMap($id);}catch(\Throwable){}
        }
        View::render('incidents/report', compact('incident', 'activity', 'participants', 'narratives', 'photos', 'otherAttachments', 'mapSummary'), 'print');
    }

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
