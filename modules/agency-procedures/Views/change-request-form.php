<?php use App\Core\{Csrf,Database,Url,View};use Modules\AgencyProcedures\DocumentChangePolicy;$latest=DocumentChangePolicy::latest((int)$editing['id']);?>
<p>Approved documents are locked. Request permission to revise or delete. Another authorized local user reviews change requests and replacement revisions; administrator override remains available.</p>
<?php if($latest):?><div class="alert alert-info">Latest <?=View::e($latest['request_type'])?> request: <strong><?=View::e($latest['status'])?></strong>. <a href="<?=Url::to('procedures/change-requests')?>">View change requests</a></div><?php endif;?>
<?php if($canManage&&DocumentChangePolicy::ready()&&(!$latest||!in_array($latest['status'],['pending','approved'],true))):?>
<form method="post" action="<?=Url::to('procedures/change-requests/create')?>"><?=Csrf::field()?><input type="hidden" name="document_id" value="<?=(int)$editing['id']?>">
<label class="form-label">Requested change</label><select class="form-select mb-3" name="request_type"><option value="revision">Revise this document</option><?php if(in_array($editing['status'],['approved','published'],true)):?><option value="deletion">Delete from the current library</option><?php endif;?></select>
<input type="hidden" name="reviewer_organization_id" value="0"><p class="form-text">Another local user with Document approval permission can review this request and the replacement revision. The requester cannot self-approve; administrator override remains available.</p>
<label class="form-label">Why is this change needed?</label><textarea class="form-control mb-3" name="reason" rows="3" minlength="5" maxlength="1000" required></textarea><button class="btn btn-outline-primary w-100">Queue change request</button>
</form><?php endif;?>
