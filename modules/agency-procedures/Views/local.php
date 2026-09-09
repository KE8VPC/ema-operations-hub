<?php use App\Core\View; ?>
<h2 class="h4 mt-4">Local agency procedures</h2>
<p>Agency-authored guidance. Publication is managed by the owning agency.</p>
<?php if (count($procedures)>100): ?><p>Showing the first 100 matches. Refine your search for additional procedures.</p><?php endif; ?>
<?php if (!$procedures): ?><p>No published local procedures match your search and memberships.</p><?php endif; ?>
<?php foreach (array_slice($procedures,0,100) as $procedure): ?>
<article class="border rounded p-3 mb-3">
    <h3 class="h5"><?=View::e($procedure['title'])?></h3>
    <p class="small">Local procedure · <?=View::e($procedure['organization_name'])?> · Revision <?=(int)$procedure['revision']?> · Updated <?=View::e(View::dateTime($procedure['updated_at']))?></p>
    <div style="white-space:pre-wrap;overflow-wrap:anywhere"><?=View::e($procedure['body'])?></div>
</article>
<?php endforeach; ?>


