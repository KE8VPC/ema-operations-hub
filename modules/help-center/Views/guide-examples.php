<?php use App\Core\View; ?>
<?php foreach($guide['examples']??[] as $example): ?>
<div class="mt-3" style="min-width:0">
    <h3 class="h6"><?=View::e($example['title'])?></h3>
    <pre class="border rounded bg-body-tertiary p-3 small" style="max-width:100%;overflow-x:auto;white-space:pre-wrap;overflow-wrap:anywhere;tab-size:4"><code><?=View::e($example['content'])?></code></pre>
</div>
<?php endforeach; ?>
