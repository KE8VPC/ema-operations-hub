<?php use App\Core\{Url,View}; ?>
<div class="border-top pt-2 mt-2"><h3 class="h6 mb-2">River gauge alerts<?php if($riverFeed['count']):?> <span class="badge text-bg-<?= $riverFeed['alerts'][0]['severity']==='critical'?'danger':($riverFeed['alerts'][0]['severity']==='warning'?'warning':'info') ?>"><?=$riverFeed['count']?><?= $riverFeed['limited']?'+':'' ?></span><?php endif;?></h3>
<p class="small mb-2"><?=View::e($riverFeed['message'])?></p>
<?php foreach($riverFeed['alerts'] as $alert):?><a class="d-block mb-2 text-decoration-none" href="<?=Url::to('river-gauges/view?station_id='.$alert['id'])?>"><span class="badge text-bg-<?= $alert['severity']==='critical'?'danger':($alert['severity']==='warning'?'warning':'info') ?>"><?=View::e($alert['label'])?></span> <strong><?=View::e($alert['name'])?></strong><span class="d-block small text-secondary"><?=View::e($alert['agency'].' - '.implode(', ',$alert['levels']))?></span></a><?php endforeach;?>
<?php if($riverFeed['uncertain']):?><p class="small text-warning mb-2"><?=$riverFeed['uncertain']?> gauge<?= $riverFeed['uncertain']===1?' has':'s have' ?> stale or missing readings. Confirm conditions; these readings do not establish a current normal status.</p><?php endif;?>
<?php if($riverFeed['limited']):?><p class="small mb-2">Home checked the first 100 gauges with enabled levels. Open River gauges to review additional gauges.</p><?php endif;?>
<?php if($riverFeed['count']>3):?><p class="small mb-2">Showing the three highest alert levels.</p><?php endif;?>
<a href="<?=Url::to('river-gauges')?>">Open River gauges</a></div>
