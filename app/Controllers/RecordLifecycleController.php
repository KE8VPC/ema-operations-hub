<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\EventBus;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;

final class RecordLifecycleController
{
    public function voidIncident(): void { $this->incidentAction(false); }
    public function restoreIncident(): void { $this->incidentAction(true); }

    private function incidentAction(bool $restore): void
    {
        Auth::requirePermission($restore ? 'incidents.restore' : 'incidents.void');
        Csrf::verify();
        $id = (int) Request::input('id');
        $reason = trim((string) Request::input('reason'));
        if (!$restore && (mb_strlen($reason) < 5 || mb_strlen($reason) > 500)) throw new HttpException(422, 'Provide a reason between 5 and 500 characters for voiding the incident.');
        $stmt = Database::connection()->prepare('SELECT * FROM incidents WHERE id=?');
        $stmt->execute([$id]);
        $incident = $stmt->fetch();
        if (!$incident) throw new HttpException(404, 'Incident not found.');
        if (!AgencyScope::ownsOrganization((int) $incident['organization_id'], 'update')) throw new HttpException(403, 'Only an authorized member of the owning organization can change this incident.');
        if ($restore && !$incident['voided_at']) throw new HttpException(409, 'This incident is not currently voided.');
        if (!$restore && $incident['voided_at']) throw new HttpException(409, 'This incident is already voided.');
        if ($restore) Database::connection()->prepare('UPDATE incidents SET voided_at=NULL,voided_by=NULL,void_reason=NULL,restored_at=NOW(),restored_by=?,updated_at=NOW() WHERE id=? AND voided_at IS NOT NULL')->execute([Auth::user()['id'], $id]);
        else Database::connection()->prepare('UPDATE incidents SET voided_at=NOW(),voided_by=?,void_reason=?,updated_at=NOW() WHERE id=? AND voided_at IS NULL')->execute([Auth::user()['id'], $reason, $id]);
        $event = $restore ? 'incident.restored' : 'incident.voided';
        Audit::log($event, 'incident', $id, ['reason' => $reason]);
        EventBus::publish($event, 'incident', $id, (int) $incident['organization_id'], ['incident_number' => $incident['incident_number'], 'reason' => $reason], $incident['is_restricted'] ? 'restricted' : 'internal');
        Session::flash('success', $restore ? 'Incident restored.' : 'Incident voided and removed from operational views.');
        Url::redirect($restore ? 'incidents/view?id=' . $id : 'incidents');
    }

    public function voidEoc(): void { $this->eocAction(false); }
    public function restoreEoc(): void { $this->eocAction(true); }

    private function eocAction(bool $restore): void
    {
        Auth::requirePermission($restore ? 'eoc.restore' : 'eoc.void');
        Csrf::verify();
        $id = (int) Request::input('id');
        $reason = trim((string) Request::input('reason'));
        if (!$restore && (mb_strlen($reason) < 5 || mb_strlen($reason) > 500)) throw new HttpException(422, 'Provide a reason between 5 and 500 characters for voiding the activation.');
        $stmt = Database::connection()->prepare('SELECT * FROM eoc_activations WHERE id=?');
        $stmt->execute([$id]);
        $activation = $stmt->fetch();
        if (!$activation) throw new HttpException(404, 'EOC activation not found.');
        if (!AgencyScope::canManageEoc((int) $activation['organization_id'])) throw new HttpException(403, 'Only an authorized member of the owning organization can change this activation.');
        if ($restore && !$activation['voided_at']) throw new HttpException(409, 'This EOC activation is not currently voided.');
        if (!$restore && $activation['voided_at']) throw new HttpException(409, 'This EOC activation is already voided.');
        if ($restore) Database::connection()->prepare('UPDATE eoc_activations SET voided_at=NULL,voided_by=NULL,void_reason=NULL,restored_at=NOW(),restored_by=?,updated_at=NOW() WHERE id=? AND voided_at IS NOT NULL')->execute([Auth::user()['id'], $id]);
        else Database::connection()->prepare('UPDATE eoc_activations SET voided_at=NOW(),voided_by=?,void_reason=?,updated_at=NOW() WHERE id=? AND voided_at IS NULL')->execute([Auth::user()['id'], $reason, $id]);
        $event = $restore ? 'eoc.restored' : 'eoc.voided';
        Audit::log($event, 'eoc_activation', $id, ['reason' => $reason]);
        EventBus::publish($event, 'eoc_activation', $id, (int) $activation['organization_id'], ['activation_number' => $activation['activation_number'], 'reason' => $reason]);
        Session::flash('success', $restore ? 'EOC activation restored.' : 'EOC activation voided.');
        Url::redirect($restore ? 'eoc/view?id=' . $id : 'eoc');
    }
}
