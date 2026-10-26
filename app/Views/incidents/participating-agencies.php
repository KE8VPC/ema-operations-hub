<?php use App\Core\{Auth,Csrf,Url,View}; ?>
<section class="card shadow-sm mb-3">
    <div class="card-header fw-semibold">Participating agencies</div>
    <div class="card-body">
        <p class="small text-secondary">Manually recorded participation does not create accounts or grant access to this installation.</p>
        <?php foreach($participants as $participant): ?>
        <div class="border-bottom py-2">
            <strong><?=View::e($participant['organization_name'])?></strong>
            <span class="badge text-bg-secondary"><?=View::e(ucwords(str_replace('_',' ',$participant['participation_status']??'assigned')))?></span>
            <?php if(!empty($participant['legacy_participation'])):?><span class="badge text-bg-light border">Historical participation</span><?php endif;?>
            <div class="small"><?=View::e(ucwords(str_replace('_',' ',$participant['participation_type']??'participating')))?><?=View::e(!empty($participant['role_name'])?' | '.$participant['role_name']:'')?></div>
            <?php foreach(['dispatched_at'=>'Dispatched','arrived_at'=>'Arrived','released_at'=>'Released'] as $key=>$label):if(!empty($participant[$key])):?><div class="small"><?=$label?> <?=View::e($participant[$key])?></div><?php endif;endforeach;?>
        </div>
        <?php endforeach;if(!$participants):?><p class="text-secondary">No participating agencies recorded.</p><?php endif;?>
        <?php if($canManage&&Auth::can('incidents.assign')):if(!empty($participationReady)):?>
        <form method="post" action="<?=Url::to('incidents/participant')?>" class="mt-3">
            <?=Csrf::field()?><input type="hidden" name="incident_id" value="<?=(int)$incident['id']?>">
            <label class="form-label w-100">Saved participating agency<select class="form-select" name="participating_agency_id"><option value="">Enter a new agency below</option><?php foreach($participatingAgencies??[] as $agency):?><option value="<?=(int)$agency['id']?>"><?=View::e($agency['name'])?></option><?php endforeach;?></select></label>
            <label class="form-label w-100">Or new agency name<input class="form-control" name="agency_name" maxlength="190"></label>
            <div class="row g-2 mb-2">
                <label class="col-sm-6">Participation<select class="form-select" name="participation_type"><?php foreach(['participating','mutual_aid','supporting','notified','requested','cancelled'] as $value):?><option value="<?=$value?>"><?=View::e(ucwords(str_replace('_',' ',$value)))?></option><?php endforeach;?></select></label>
                <label class="col-sm-6">Status<select class="form-select" name="participation_status"><?php foreach(['assigned','dispatched','enroute','on_scene','released','cancelled'] as $value):?><option value="<?=$value?>"><?=View::e(ucwords(str_replace('_',' ',$value)))?></option><?php endforeach;?></select></label>
            </div>
            <label class="form-label w-100">Operational role<input class="form-control" name="role_name" maxlength="120"></label>
            <?php foreach(['dispatched_at'=>'Dispatched','arrived_at'=>'Arrived','released_at'=>'Released'] as $key=>$label):?><label class="form-label w-100"><?=$label?><input class="form-control" type="datetime-local" name="<?=$key?>"></label><?php endforeach;?>
            <p class="form-text">Select a saved agency or enter a new name. Select the same saved agency to update its participation. Optional links to another OPSHUB installation are configured separately; data exchange is disabled.</p>
            <button class="btn btn-outline-primary">Save participant</button>
        </form>
        <?php else:?><p class="alert alert-info mt-3">Apply the single-agency participation database update to add manual participants. Historical participation remains available.</p><?php endif;endif;?>
    </div>
</section>
