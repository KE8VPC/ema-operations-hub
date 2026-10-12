<?php
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;
use Modules\Active911Cad\RouteOrder;
use Modules\Active911Cad\RouteMatch;
$ordered=$orderRoutes;usort($ordered,static fn($a,$b)=>[(int)$a['priority'],(int)$a['id']]<=>[(int)$b['priority'],(int)$b['id']]);
?>
<details class="card mb-3"><summary class="card-header fw-semibold">Arrange call rules — <?=View::e($orderName)?></summary>
<form class="card-body" method="post" action="<?=Url::to($orderAction)?>">
<?=Csrf::field()?><input type="hidden" name="connection_id" value="<?=(int)$orderConnection?>"><input type="hidden" name="order_signature" value="<?=View::e(RouteOrder::signature($ordered))?>">
<p class="small text-secondary">Move rules up or down, then save the whole list. The first matching specific rule wins. All other calls is always checked after specific rules and known-label defaults, regardless of its position. Inactive rules do not match.</p>
<ol class="list-group list-group-numbered mb-3" data-route-order>
<?php foreach($ordered as $rule):?><li class="list-group-item d-flex align-items-center gap-2"><input type="hidden" name="ordered_ids[]" value="<?=(int)$rule['id']?>"><span class="flex-grow-1"><?=View::e((RouteMatch::LABELS[$rule['match_kind']]??$rule['match_kind']).' '.$rule['match_value'].' → '.($rule['destination_name']??$rule['organization_name']??''))?><?=$rule['is_active']?'':' (inactive)'?></span><button type="button" class="btn btn-sm btn-outline-secondary" data-route-move="up" aria-label="Move rule up">↑</button><button type="button" class="btn btn-sm btn-outline-secondary" data-route-move="down" aria-label="Move rule down">↓</button></li><?php endforeach;?>
</ol><button class="btn btn-primary">Save rule order</button><span class="small ms-2" role="status" data-order-status></span>
</form></details>
<script>
document.querySelectorAll('[data-route-order]').forEach(list=>{if(list.dataset.bound)return;list.dataset.bound='1';list.addEventListener('click',event=>{const button=event.target.closest('[data-route-move]');if(!button)return;const row=button.closest('li');if(button.dataset.routeMove==='up'&&row.previousElementSibling)list.insertBefore(row,row.previousElementSibling);else if(button.dataset.routeMove==='down'&&row.nextElementSibling)list.insertBefore(row.nextElementSibling,row);list.closest('form').querySelector('[data-order-status]').textContent='Order changed — save to apply.';button.focus();});});
</script>
