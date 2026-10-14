<?php use App\Core\Url;?>
<div data-wind-monitor data-wind-url="<?=Url::to('situational-awareness/wind?tile='.(int)$tile['id'])?>"><div data-wind-content><?php require __DIR__.'/wind-content.php';?></div></div>
