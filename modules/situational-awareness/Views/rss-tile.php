<?php use App\Core\{View,Url}; ?>
<div class="saw-rss" data-rss-feed data-feed-url="<?=View::e(Url::to('situational-awareness/rss?tile='.(int)$tile['id']))?>">
 <div class="saw-rss-heading"><strong>Latest updates</strong><span>Up to 5 items</span></div>
 <div class="saw-rss-state" data-rss-state>Loading feed…</div>
 <ol class="saw-rss-list" data-rss-list></ol>
 <a class="saw-weather-link" data-rss-source hidden target="_blank" rel="noopener noreferrer">Open feed source</a>
</div>
