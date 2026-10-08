<?php
use App\Core\Url;
use App\Core\View;
$operational = $linkedContext['operational'] ?? null;
?>
<?php if ($operational): ?>
<div class="col-12"><div class="border rounded p-3">
    <div class="d-flex flex-wrap justify-content-between gap-2">
        <h2 class="h5">Incident damage, road closures, and weather</h2>
        <?php if ($operational['map_url']): ?><a href="<?=View::e($operational['map_url'])?>">Open Incident &amp; Damage map</a><?php endif; ?>
    </div>
    <p class="small text-secondary">Current source records for the primary incident, as of <?=View::e(View::dateTime($linkedContext['generated_at']))?>. These are not historical conditions for the SITREP reporting period (<?=View::e(View::dateTime($report['period_start']))?> to <?=View::e(View::dateTime($report['period_end']))?>). Review before incorporating facts into the report.</p>
    <?php foreach (['damage'=>'Damage assessments', 'closures'=>'Local road closures'] as $key=>$title): $source=$operational[$key]; ?>
    <h3 class="h6 mt-3"><?=View::e($title)?></h3>
    <?php if ($source['state'] === 'unavailable'): ?>
        <p class="small text-secondary">This source is not enabled or available with your access.</p>
    <?php elseif ($source['state'] === 'error'): ?>
        <p class="small text-warning-emphasis">This source could not be loaded. Its current state is unknown; try again later.</p>
    <?php elseif (!$source['items']): ?>
        <p class="small text-secondary"><?=$key === 'damage' ? 'No non-deleted assessments are available for this incident.' : 'No active local closures are available for this incident.'?></p>
    <?php else: ?>
        <div class="table-responsive"><table class="table table-sm"><thead><tr><th scope="col">Record / organization</th><th scope="col">Status / details</th><th scope="col">Source timing</th></tr></thead><tbody>
        <?php foreach ($source['items'] as $record): ?>
            <tr><td>
                <?php if ($key === 'damage'): ?>
                    <a href="<?=View::e(Url::to('damage-assessments/form?id='.(int)$record['id']))?>">Assessment #<?=(int)$record['id']?></a>
                    <br><?=View::e($record['address'] ?: ($record['location_description'] ?: 'Location not recorded'))?>
                <?php else: ?><?=View::e($record['name'])?><?php endif; ?>
                <br><small><?=View::e($record['organization_name'])?></small>
            </td><td>
                <?php if ($key === 'damage'): ?>
                    <?=View::e(ucwords(str_replace('_',' ',$record['status'])))?> · <?=View::e(ucwords(str_replace('_',' ',$record['assessment_type'])))?>
                    <br><?=View::e(ucfirst($record['verified_severity'] ?: $record['severity']))?> <small>(<?=$record['verified_severity'] ? 'reviewed severity' : 'reported severity'?>)</small>
                <?php else: ?>
                    Active local record<?php if ($record['reason']): ?><br><?=View::e($record['reason'])?><?php endif; ?>
                <?php endif; ?>
            </td><td>
                Updated <?=View::e(View::dateTime($record['updated_at']))?>
                <?php if ($key === 'closures'): ?>
                    <?php if ($record['effective_at']): ?><br><small>Effective <?=View::e(View::dateTime($record['effective_at']))?></small><?php endif; ?>
                    <?php if ($record['expected_reopen_at']): ?><br><small>Expected reopening <?=View::e(View::dateTime($record['expected_reopen_at']))?> (estimate)</small><?php endif; ?>
                <?php endif; ?>
            </td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
        <?php if ($source['more']): ?><p class="small text-secondary">Showing the 25 most recently updated records. Additional records are available in the source workspace.</p><?php endif; ?>
    <?php endif; ?>
    <?php endforeach; ?>
    <p class="small text-secondary">Cleared closures and deleted assessments are excluded. An expected reopening time does not clear a local closure. Damage assessments can appear without map coordinates.</p>
    <h3 class="h6 mt-3">Active mapped weather at the incident location</h3>
    <?php $weather=$operational['weather']; $location=$operational['location']; ?>
    <?php if ($weather['state'] === 'unavailable'): ?>
        <p class="small text-secondary">Mapped weather is not enabled or available with your access.</p>
    <?php elseif ($weather['state'] === 'error'): ?>
        <p class="small text-warning-emphasis">Weather context could not be loaded. Current conditions are unknown.</p>
    <?php elseif ($weather['state'] === 'no_location'): ?>
        <p class="small text-secondary">No authorized mapped incident location is available for weather matching.</p>
    <?php else: ?>
        <p class="small"><?php if ($location['location_is_approximate']): ?><strong>Approximate location:</strong> Matching uses <?=View::e($location['fallback_facility_name'])?> because incident coordinates are missing.<?php else: ?>Matching uses the recorded incident coordinates.<?php endif; ?> Last successful weather synchronization: <?=View::e(View::dateTime($weather['last_success_at'] ?: null))?>.</p>
        <?php if ($weather['sync_delayed']): ?><p class="small text-warning-emphasis">Weather synchronization is delayed. Listed alerts are unexpired cached records; newer alerts or cancellations may be missing.</p><?php endif; ?>
        <?php if (!$weather['items']): ?><p class="small text-secondary">No active mapped alert in the available cache contains this location. This does not establish that no weather hazard exists.</p><?php else: ?>
        <ul>
            <?php foreach ($weather['items'] as $feature): $alert=$feature['properties']; ?>
            <li><a href="<?=View::e($alert['detail_url'])?>"><?=View::e($alert['event_name'])?></a> · <?=View::e($alert['severity'])?><br>
                <small>Effective <?=View::e(View::dateTime($alert['effective_at']))?> · Ends / expires <?=View::e(View::dateTime($alert['expires_at']))?></small></li>
            <?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <p class="small text-secondary mb-0">Weather matching uses the map's bounded cache of up to 250 active polygon alerts. Alerts without mapped polygons are not included.</p>
    <?php endif; ?>
</div></div>
<?php endif; ?>
