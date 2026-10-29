<?php use App\Core\{Url,View}; $source=$metadata['source'];$fields=$record['fields']; ?>
<style>@media print{.hazmat-regulatory-reference{font-size:10pt;line-height:1.3}.hazmat-regulatory-reference p{margin-bottom:.4rem}.hazmat-regulatory-reference .report-header{margin-bottom:.6rem;padding-bottom:.4rem}.hazmat-regulatory-reference .alert{padding:.6rem;margin-bottom:.6rem}.hazmat-regulatory-reference td,.hazmat-regulatory-reference th{padding:.2rem}.hazmat-regulatory-reference .source-provenance{break-inside:avoid;page-break-inside:avoid}.hazmat-regulatory-reference code{color:inherit}.hazmat-regulatory-reference .source-provenance dd{margin-bottom:.3rem}}</style>
<article class="hazmat-regulatory-reference">
<div class="no-print d-flex flex-wrap gap-2 mb-3">
 <a class="btn btn-outline-secondary" href="<?=View::e(Url::to('hazmat?q='.rawurlencode((string)$fields['identifier'])))?>">Back to HazMat search</a>
 <a class="btn btn-outline-primary" href="<?=View::e(Url::to('hazmat/regulatory/print?id='.$record['id']))?>" target="_blank" rel="noopener">Printable reference and notes</a>
 <a class="btn btn-outline-primary" href="<?=View::e(Url::to('hazmat/regulatory/download?id='.$record['id']))?>">Download fixed reference JSON</a>
</div>
<header class="report-header"><p class="mb-1">EPA List of Lists — local reference · <?=View::e($source['edition'])?></p><h1 class="h3" style="overflow-wrap:anywhere"><?=View::e($fields['name'])?></h1><p class="mb-0">CAS / category: <?=View::e($fields['identifier'])?> · Workbook row <?=(int)$record['row']?></p></header>
<p class="alert alert-info"><?=View::e($source['use_notice'])?> This table does not provide exposure limits, plume calculations or evacuation distances.</p>
<p>Values below retain the publisher's numeric values, strings and code symbols. TQ/RQ quantity interpretation depends on the applicable regulation, chemical form and workbook notes. Blank cells remain blank source values; they are not zero or a conclusion that a requirement does not apply.</p>
<div class="table-responsive print-table-flow"><table class="table table-sm"><thead><tr><th>Publisher field</th><th>Source value</th></tr></thead><tbody>
<?php foreach($metadata['columns'] as $key=>$label): $value=$fields[$key]??null;?>
 <tr><th scope="row"><?=View::e($label)?></th><td style="overflow-wrap:anywhere"><?php if($value===null||$value===''):?><span class="text-secondary">Blank in source</span><?php else:?><?=nl2br(View::e((string)$value))?><?php endif;?></td></tr>
<?php endforeach;?></tbody></table></div>
<section class="source-provenance mt-4"><h2 class="h5">Source and fixed-copy provenance</h2><dl class="row">
 <dt class="col-sm-3">Publisher</dt><dd class="col-sm-9"><?=View::e($source['publisher'])?></dd>
 <dt class="col-sm-3">Edition / source review</dt><dd class="col-sm-9"><?=View::e($source['edition'].' / '.$source['reviewed_on'])?>. This is the bundled edition, not a live regulatory update.</dd>
 <dt class="col-sm-3">Source location</dt><dd class="col-sm-9"><?=View::e($record['sheet'])?>, row <?=(int)$record['row']?></dd>
 <dt class="col-sm-3">Workbook SHA-256</dt><dd class="col-sm-9 text-break"><code><?=View::e($source['sha256'])?></code></dd>
 <dt class="col-sm-3">Coverage</dt><dd class="col-sm-9"><?=View::e($source['scope'])?></dd>
</dl><p class="small">The JSON download contains this row, edition, source URLs, original workbook hash, complete main-table code notes and a content hash. It is not automatically attached to an incident, SITREP or EOC activation. Existing downloads do not change when the catalog is updated.</p>
<div class="d-flex flex-wrap gap-3 no-print"><a href="<?=View::e($source['landing_url'])?>" target="_blank" rel="noopener noreferrer">Official EPA source page — online</a><a href="<?=View::e($source['pdf_url'])?>" target="_blank" rel="noopener noreferrer">Official PDF and introductory material — online</a><a href="<?=View::e($source['workbook_url'])?>" target="_blank" rel="noopener noreferrer">Original workbook — online</a></div>
<p class="small text-break">Publisher source: <?=View::e($source['landing_url'])?></p></section>
<section class="print-page-start mt-4"><h2 class="h4">Workbook codes and notes</h2><p>Complete main-table code notes from the same workbook edition. These are source explanations; OPSHUB does not infer which conditions apply to a release.</p>
<?php foreach($metadata['notes'] as $note):?><p style="overflow-wrap:anywhere"><?=nl2br(View::e($note['text']))?> <small class="text-secondary">[Workbook row <?=(int)$note['row']?>]</small></p><?php endforeach;?></section>
</article>
