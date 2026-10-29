<?php
declare(strict_types=1);
namespace App\Core;

/** Frozen reference evidence belongs to the destination, independently of live catalogs. */
final class HazmatEvidence
{
    public const LIMIT = 20;

    public static function ready(): bool
    {
        return ConfigurationBackup::exists(Database::connection(), 'hazmat_reference_copies');
    }

    private static function table(string $type): string
    {
        return match ($type) {
            'incident'=>'incidents', 'sitrep'=>'situation_reports', 'eoc'=>'eoc_activations',
            default=>throw new HttpException(422, 'Choose an incident, SITREP or EOC activation.'),
        };
    }

    public static function target(string $type, int $id, bool $manage = false): array
    {
        $table = self::table($type);
        $module = $type === 'incident' ? 'incidents' : 'eoc-coordination';
        Auth::requirePermission(match ($type) {
            'incident'=>$manage ? 'incidents.update' : 'incidents.view',
            'sitrep'=>$manage ? 'sitreps.update' : 'sitreps.view',
            'eoc'=>$manage ? 'eoc.manage' : 'eoc.view',
        });
        if ($manage) ModuleRegistry::requireActive($module);
        $query = Database::connection()->prepare("SELECT * FROM $table WHERE id=?");
        $query->execute([$id]);
        $target = $query->fetch();
        if (!$target || !empty($target['voided_at'])) throw new HttpException(404, 'Destination record not found.');
        $org = (int)$target['organization_id'];
        $allowed = $type === 'incident'
            ? AgencyScope::incidentCan($id, $manage ? 'collaborate' : 'view')
            : AgencyScope::ownsOrganization($org, $manage ? 'update' : 'view');
        if (!$allowed) throw new HttpException(404, 'Destination record not found.');
        $restricted = !empty($target['is_restricted']) || ($target['distribution_classification'] ?? '') === 'restricted'
            || ($target['record_classification'] ?? '') === 'restricted';
        if ($restricted && !AgencyScope::canViewRestricted($org)) throw new HttpException(404, 'Destination record not found.');
        if ($manage) {
            Auth::requirePermission('hazmat.view');
            Auth::requirePermission('hazmat.link');
            ModuleRegistry::requireActive('hazmat');
            if (!AgencyModules::allows('hazmat', $org) || !AgencyModules::allows($module, $org)) throw new HttpException(409, 'The required module is disabled.');
            if ($type === 'sitrep' && $target['workflow_status'] !== 'draft') throw new HttpException(409, 'Return the SITREP to Draft before changing its HazMat evidence.');
        }
        $target['_restricted'] = $restricted;
        return $target;
    }

    public static function canAttach(string $type, int $id): bool
    {
        if (!self::ready()) return false;
        try { self::target($type, $id, true); return true; }
        catch (HttpException) { return false; }
    }

    private static function lockTarget(string $type, int $id): void
    {
        $pdo = Database::connection();
        $suffix = $pdo->getAttribute(\PDO::ATTR_DRIVER_NAME) === 'mysql' ? ' FOR UPDATE' : '';
        $pdo->prepare('SELECT id FROM '.self::table($type).' WHERE id=?'.$suffix)->execute([$id]);
    }

    public static function attach(string $type, int $id, string $sourceId, string $context): int
    {
        self::target($type, $id, true);
        if (!self::ready()) throw new HttpException(409, 'Apply the HazMat fixed-reference migration first.');
        if (!mb_check_encoding($context,'UTF-8') || mb_strlen($context) > 500) throw new HttpException(422, 'Use valid text and keep the reference context within 500 characters.');
        // The caller supplies an edition-pinned ID, never source values or a source URL.
        try { $catalog = new \Modules\Hazmat\RegulatoryCatalog(); }
        catch (\Throwable $e) { ErrorHandler::log($e,'hazmat-catalog'); throw new HttpException(503,'The local EPA catalog is temporarily unavailable.'); }
        $record = $catalog->find($sourceId);
        if (!$record) throw new HttpException(404, 'The selected source edition or row is unavailable.');
        $reference = $catalog->export($record);
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            self::lockTarget($type, $id);
            $target = self::target($type, $id, true);
            $current = self::forTarget($type, $id);
            foreach ($current as $copy) if ($copy['data']['reference']['record']['id'] === $sourceId) {
                $pdo->commit();
                return (int)$copy['id'];
            }
            if ($type === 'sitrep') $count=count(SitrepDetails::decode($target['reporting_details_json'] ?? null)['hazmat_references'] ?? []);
            else {
                $countQuery=$pdo->prepare('SELECT COUNT(*) FROM hazmat_reference_copies WHERE target_type=? AND target_id=? AND removed_at IS NULL');
                $countQuery->execute([$type,$id]); $count=(int)$countQuery->fetchColumn();
            }
            if ($count >= self::LIMIT) throw new HttpException(422, 'A record can have at most 20 active HazMat reference copies.');
            $captured = gmdate('Y-m-d H:i:s');
            $payload = ['format'=>'opshub-hazmat-evidence-v1', 'organization_id'=>(int)$target['organization_id'],
                'target_type'=>$type,'target_id'=>$id,
                'is_restricted'=>$target['_restricted'], 'captured_at_utc'=>$captured,
                'captured_by'=>(int)Auth::user()['id'], 'captured_by_name'=>(string)Auth::user()['name'],
                'context'=>trim($context), 'reference'=>$reference];
            $json = self::json($payload);
            $hash = hash('sha256', $json);
            $query = $pdo->prepare('INSERT INTO hazmat_reference_copies(organization_id,target_type,target_id,source_row_id,is_restricted,snapshot_json,snapshot_sha256,captured_by,captured_at) VALUES(?,?,?,?,?,?,?,?,?)');
            $query->execute([$target['organization_id'],$type,$id,$sourceId,$target['_restricted']?1:0,$json,$hash,Auth::user()['id'],$captured]);
            $copyId = (int)$pdo->lastInsertId();
            if ($type === 'sitrep') {
                $details = SitrepDetails::decode($target['reporting_details_json'] ?? null);
                $details['hazmat_references'][] = ['id'=>$copyId,'organization_id'=>(int)$target['organization_id'],
                    'target_type'=>$type,'target_id'=>$id,
                    'is_restricted'=>$target['_restricted']?1:0,'snapshot_json'=>$json,'snapshot_sha256'=>$hash];
                self::saveSitrep($target, $details, 'HazMat reference attached');
            }
            $pdo->commit();
        } catch (\Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        Audit::log('hazmat.evidence_attached', $type, $id, ['copy_id'=>$copyId,'snapshot_sha256'=>$hash,'source_row_id'=>$sourceId]);
        return $copyId;
    }

    public static function detach(string $type, int $id, int $copyId): void
    {
        self::target($type, $id, true);
        if (!self::ready()) throw new HttpException(409, 'Apply the HazMat fixed-reference migration first.');
        $pdo = Database::connection();
        $pdo->beginTransaction();
        try {
            self::lockTarget($type, $id);
            $target = self::target($type, $id, true);
            $copies = self::forTarget($type, $id);
            if (!in_array($copyId, array_column($copies, 'id'), false)) throw new HttpException(404, 'Attached reference not found.');
            if ($type === 'sitrep') {
                $details = SitrepDetails::decode($target['reporting_details_json'] ?? null);
                $details['hazmat_references'] = array_values(array_filter($details['hazmat_references'] ?? [], static fn(array $copy):bool=>(int)$copy['id'] !== $copyId));
                self::saveSitrep($target, $details, 'HazMat reference removed');
            }
            $pdo->prepare('UPDATE hazmat_reference_copies SET removed_by=?,removed_at=? WHERE id=? AND target_type=? AND target_id=? AND removed_at IS NULL')
                ->execute([Auth::user()['id'],gmdate('Y-m-d H:i:s'),$copyId,$type,$id]);
            $pdo->commit();
        } catch (\Throwable $e) { if ($pdo->inTransaction()) $pdo->rollBack(); throw $e; }
        Audit::log('hazmat.evidence_removed', $type, $id, ['copy_id'=>$copyId,'original_copy_retained'=>true]);
    }

    private static function saveSitrep(array $target, array $details, string $reason): void
    {
        $json = self::json($details);
        if (strlen($json) > 4194304) throw new HttpException(422, 'Keep the SITREP saved details and evidence under 4 MiB.');
        $pdo = Database::connection();
        $original=$target; unset($original['_restricted']);
        $old = self::json($original);
        // Existing record/revision columns keep the application's database clock policy.
        $pdo->prepare('INSERT INTO situation_report_revisions(situation_report_id,revision_number,snapshot_json,snapshot_sha256,change_reason,changed_by,created_at) VALUES(?,?,?,?,?,?,CURRENT_TIMESTAMP)')
            ->execute([$target['id'],$target['revision_number'],$old,hash('sha256',$old),$reason,Auth::user()['id']]);
        $pdo->prepare('UPDATE situation_reports SET reporting_details_json=?,revision_number=revision_number+1,updated_by=?,updated_at=CURRENT_TIMESTAMP WHERE id=?')
            ->execute([$json,Auth::user()['id'],$target['id']]);
    }

    private static function json(array $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
    }

    public static function decode(array $row): array
    {
        if (!is_string($row['snapshot_json'] ?? null) || !is_string($row['snapshot_sha256'] ?? null)
            || !hash_equals(hash('sha256', $row['snapshot_json']), $row['snapshot_sha256'])) throw new HttpException(409, 'Saved HazMat evidence failed its integrity check.');
        try { $data = json_decode($row['snapshot_json'], true, 32, JSON_THROW_ON_ERROR); }
        catch (\JsonException) { throw new HttpException(409, 'Saved HazMat evidence is invalid.'); }
        if (!is_array($data) || ($data['format'] ?? '') !== 'opshub-hazmat-evidence-v1'
            || !isset($data['organization_id'],$data['is_restricted'],$data['target_type'],$data['target_id'],$data['captured_by'],$data['captured_by_name'],$data['captured_at_utc'],$data['context'])
            || !is_array($data['reference'] ?? null) || (int)$data['organization_id'] !== (int)$row['organization_id']
            || $data['target_type'] !== ($row['target_type'] ?? null) || (int)$data['target_id'] !== (int)($row['target_id'] ?? 0)
            || (bool)$data['is_restricted'] !== (bool)$row['is_restricted']) throw new HttpException(409, 'Saved HazMat evidence metadata differs.');
        $reference = $data['reference'];
        if (($reference['format'] ?? '') !== 'opshub-hazmat-reference-copy-v1' || !is_array($reference['source'] ?? null)
            || !is_array($reference['record']['fields'] ?? null) || !is_array($reference['columns'] ?? null)
            || !is_array($reference['notes'] ?? null)) throw new HttpException(409, 'Saved chemical reference is invalid.');
        $copyHash = $reference['copy_sha256'] ?? '';
        unset($reference['copy_sha256']);
        if (!is_string($copyHash) || !hash_equals(hash('sha256', self::json($reference)), $copyHash)) throw new HttpException(409, 'Saved chemical reference failed its integrity check.');
        $row['data'] = $data;
        return $row;
    }

    public static function forTarget(string $type, int $id, ?array $savedReport = null): array
    {
        self::table($type);
        if ($type !== 'sitrep' && !self::ready()) return [];
        if ($type === 'sitrep' && $savedReport !== null
            && empty(SitrepDetails::decode($savedReport['reporting_details_json'] ?? null)['hazmat_references'])) return [];
        $target = self::target($type, $id);
        if ($type === 'sitrep') {
            if ($savedReport !== null && ((int)$savedReport['id'] !== $id || (int)$savedReport['organization_id'] !== (int)$target['organization_id'])) throw new HttpException(404, 'Situation report not found.');
            $rows = SitrepDetails::decode(($savedReport ?? $target)['reporting_details_json'] ?? null)['hazmat_references'] ?? [];
        } else {
            $q = Database::connection()->prepare('SELECT * FROM hazmat_reference_copies WHERE target_type=? AND target_id=? AND removed_at IS NULL ORDER BY id');
            $q->execute([$type,$id]); $rows = $q->fetchAll();
        }
        $out = [];
        foreach ($rows as $row) {
            if (($row['target_type'] ?? null) !== $type || (int)($row['target_id'] ?? 0) !== $id) throw new HttpException(409, 'Evidence destination differs from the record.');
            if ((int)$row['organization_id'] !== (int)$target['organization_id']) throw new HttpException(409, 'Evidence agency differs from the destination.');
            if (!empty($row['is_restricted']) && !AgencyScope::canViewRestricted((int)$row['organization_id'])) continue;
            $out[] = self::decode($row);
        }
        return $out;
    }

    public static function preserveSitrep(array $current, int $organizationId, string $distribution): array
    {
        $copies = SitrepDetails::decode($current['reporting_details_json'] ?? null)['hazmat_references'] ?? [];
        foreach ($copies as $copy) {
            self::decode($copy);
            if (($copy['target_type'] ?? '') !== 'sitrep' || (int)($copy['target_id'] ?? 0) !== (int)($current['id'] ?? 0)) throw new HttpException(409, 'Saved HazMat evidence belongs to another report.');
            if ((int)$copy['organization_id'] !== $organizationId) throw new HttpException(422, 'Remove HazMat evidence from another agency before changing the report agency.');
            if (!empty($copy['is_restricted']) && $distribution !== 'restricted') throw new HttpException(422, 'Restricted HazMat evidence requires restricted distribution.');
        }
        return $copies;
    }

    public static function render(array $rows, bool $appendix = true): void
    {
        if (!$rows) return;
        $copies = array_map([self::class,'decode'], $rows);
        require ROOT_PATH.'/app/Views/partials/hazmat-reference-report.php';
    }
}
