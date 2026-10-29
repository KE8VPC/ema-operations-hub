<?php use App\Core\{HubSearch,Url,View}; ?>
<h1 class="h3">HazMat administration</h1>
<p>Reference administration is grouped here. Chemical lookup stays on the operational HazMat page.</p>
<div class="d-flex flex-wrap gap-2 mb-4">
<?php if(HubSearch::available('safety-references','safety_references.manage')):?><a class="btn btn-outline-primary" href="<?=Url::to('admin/safety-references')?>">Manage NIOSH references</a><?php endif;?>
<?php if(HubSearch::available('emergency-response-guidebook','erg.manage')):?><a class="btn btn-outline-primary" href="<?=Url::to('admin/erg')?>">Manage ERG materials</a><?php endif;?>
<a class="btn btn-outline-secondary" href="<?=Url::to('hazmat')?>">Open HazMat tools</a></div>
<section class="card"><div class="card-body"><h2 class="h5">EPA List of Lists local catalog</h2>
<?php if($unavailable):?><p class="alert alert-warning">The bundled catalog is unavailable or failed its integrity check. Restore the matching HazMat catalog files from the application update. Other references keep their own availability and permissions.</p>
<?php else:?><dl class="row"><dt class="col-sm-3">Edition</dt><dd class="col-sm-9"><?=View::e($metadata['source']['edition'])?></dd><dt class="col-sm-3">Source review</dt><dd class="col-sm-9"><?=View::e($metadata['source']['reviewed_on'])?></dd><dt class="col-sm-3">Main-table entries</dt><dd class="col-sm-9"><?=(int)$metadata['count']?></dd><dt class="col-sm-3">Reader</dt><dd class="col-sm-9"><?=View::e($metadata['backend'])?></dd><dt class="col-sm-3">Workbook SHA-256</dt><dd class="col-sm-9 text-break"><code><?=View::e($metadata['source']['sha256'])?></code></dd><dt class="col-sm-3">Coverage</dt><dd class="col-sm-9"><?=View::e($metadata['source']['scope'])?></dd></dl>
<p>This is an immutable bundled resource. It needs no database migration, agency discovery, automatic polling or external lookup. SQLite is used read-only when available; the checked JSON copy is the fallback. A catalog update requires a reviewed application data package; it does not rewrite downloaded reference copies.</p>
<a href="<?=View::e($metadata['source']['landing_url'])?>" target="_blank" rel="noopener noreferrer">Official publisher source — online</a>
<?php endif;?></div></section>
