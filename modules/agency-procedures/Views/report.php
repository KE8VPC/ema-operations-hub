<?php use App\Core\View; use App\Core\Url; ?>
<h1>Agency procedures</h1>
<p>Procedures 0.1.1-alpha · Printed copies reflect current published content available to this reader.</p>
<?php if($query!==''): ?><p>Search: <?=View::e($query)?></p><?php endif; ?>
<?php if (!$procedures): ?><p>No published procedures match your search and memberships.</p><?php endif; ?>
<?php if (count($procedures)>100): ?><p>Showing the first 100 matches. Refine your search for additional procedures.</p><?php endif; ?>
<?php foreach (array_slice($procedures,0,100) as $procedure): ?>
<section class="mb-4">
    <header class="report-header avoid-break">
        <div class="d-flex align-items-start gap-3">
            <?php if (!empty($procedure['organization_logo_file'])): ?>
            <img class="report-agency-logo" src="<?=View::e(Url::to('organization-logo?id='.(int)$procedure['organization_id']))?>" alt="<?=View::e($procedure['organization_name'])?> logo">
            <?php endif; ?>
            <div>
                <strong><?=View::e($procedure['organization_name'])?></strong>
                <?php if (!empty($procedure['organization_report_header'])): ?><p><?=View::e($procedure['organization_report_header'])?></p><?php endif; ?>
                <h2 class="h4"><?=View::e($procedure['title'])?></h2>
                <p class="small">Local agency procedure · Revision <?=(int)$procedure['revision']?> · Updated <?=View::e(View::dateTime($procedure['updated_at']))?></p>
            </div>
        </div>
    </header>
    <div style="white-space:pre-wrap;overflow-wrap:anywhere"><?=View::e($procedure['body'])?></div>
</section>
<?php endforeach; ?>
