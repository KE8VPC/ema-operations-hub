<?php
declare(strict_types=1);

namespace Modules\RiverGauges\Controllers;

use App\Core\{Audit, Auth, Csrf, Database, HttpException, Session, SingleAgencyMode, Url, View};
use Modules\RiverGauges\SettingsTransfer;

final class SettingsTransferController
{
    private const PAGE = 'admin/river-gauges/transfer';

    private function agency(): int
    {
        Auth::requirePermission('river_gauges.manage');
        if (!Auth::isSystemAdmin()) throw new HttpException(403, 'Only a Site Administrator can transfer river gauge settings.');
        $agency = SingleAgencyMode::organizationId();
        SingleAgencyMode::requireOrganization($agency);
        return $agency;
    }

    public function index(): void
    {
        $this->agency();
        View::renderModule('river-gauges', 'transfer');
    }

    public function download(): void
    {
        $agency = $this->agency();
        Csrf::verify();
        $data = SettingsTransfer::export(Database::connection(), $agency);
        $json = json_encode($data, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR);
        if (strlen($json) > SettingsTransfer::MAX_BYTES) throw new HttpException(422, 'The settings export exceeds 4 MiB.');
        Audit::log('river_gauge.settings_exported', 'organization', $agency, ['gauges'=>count($data['stations'])]);
        header('Content-Type: application/json; charset=UTF-8');
        header('Content-Disposition: attachment; filename="opshub-river-gauge-settings.json"');
        header('Cache-Control: private, no-store');
        echo $json;
    }

    public function import(): void
    {
        $agency = $this->agency();
        Csrf::verify();
        $upload = $_FILES['gauge_settings'] ?? null;
        if (!is_array($upload) || ($upload['error'] ?? null) !== UPLOAD_ERR_OK || !is_string($upload['tmp_name'] ?? null)
            || !is_uploaded_file($upload['tmp_name'])) {
            throw new HttpException(422, 'Choose a downloaded river gauge settings file.');
        }
        $raw = file_get_contents($upload['tmp_name'], false, null, 0, SettingsTransfer::MAX_BYTES + 1);
        if ($raw === false || strlen($raw) > SettingsTransfer::MAX_BYTES) throw new HttpException(422, 'Choose a readable settings file up to 4 MiB.');
        try {
            $file = json_decode($raw, true, 12, JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            throw new HttpException(422, 'The river gauge settings file is not valid JSON.');
        }
        if (!is_array($file)) throw new HttpException(422, 'Choose an OPSHUB river gauge settings export.');
        $result = SettingsTransfer::import(Database::connection(), $agency, $file);
        Audit::log('river_gauge.settings_imported', 'organization', $agency, $result);
        Session::flash('success', sprintf('Added %d gauges and %d alert thresholds. Skipped %d matching gauges.', $result['gauges'], $result['thresholds'], $result['existing']));
        Url::redirect(self::PAGE);
    }
}
