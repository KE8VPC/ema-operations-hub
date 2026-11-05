<?php use App\Core\Config;use App\Core\Migrations;use App\Core\View;$reportBranding=\App\Core\ReportBranding::fromData($data??[]);$generatedAt='Generated '.date('Y-m-d H:i:s T');$printFooterText=(!empty($reportBranding['report_footer_text'])&&!str_contains($content,View::e($reportBranding['report_footer_text']))?strip_tags($reportBranding['report_footer_text']).' | ':'').$generatedAt;?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=View::e(Config::get('app.name'))?> Report</title><link href="<?=View::e(\App\Core\Url::to('public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css'))?>" rel="stylesheet"><style>body{font-size:12pt}.report-header{border-bottom:3px solid #164e72;margin-bottom:1rem;padding-bottom:.75rem}.report-agency-logo{display:block;max-width:1.5in;max-height:1in;object-fit:contain;flex:0 0 auto}.avoid-break{break-inside:avoid;page-break-inside:avoid}.incident-photo-figure{height:auto!important;overflow:hidden}.incident-report-photo{display:block;width:auto;height:auto;max-width:100%;max-height:4.5in;object-fit:contain}.after-incident-photos{clear:both}@media print{.no-print{display:none!important}.incident-photo-grid{display:block!important}.incident-photo-item{display:block!important;width:100%!important;max-width:100%!important;margin-bottom:.2in!important;break-inside:avoid!important;page-break-inside:avoid!important}.incident-photo-figure{display:block!important;height:auto!important;min-height:0!important;margin:0!important;overflow:hidden!important;break-inside:avoid!important;page-break-inside:avoid!important}.incident-report-photo{display:block!important;width:auto!important;height:auto!important;max-width:100%!important;max-height:4in!important;margin-right:auto!important;margin-left:auto!important;object-fit:contain!important}.after-incident-photos{display:block!important;clear:both!important;break-before:auto;page-break-before:auto}.report-agency-logo{max-width:1.5in!important;max-height:1in!important}.avoid-break{break-inside:avoid;page-break-inside:avoid}.report-generated-at{display:none!important}main.container-fluid{padding-bottom:0!important}@page{margin:.55in .55in .8in;@bottom-left{content:<?=json_encode($printFooterText,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT)?>;font-size:9pt;font-family:Arial,sans-serif;color:#6c757d}}}@media print{.print-page-start{break-before:page;page-break-before:always}.print-keep-next,h2,h3{break-after:avoid;page-break-after:avoid}thead{display:table-header-group}tr{break-inside:avoid;page-break-inside:avoid}.print-table-flow{overflow:visible!important}.report-evidence svg{display:block;width:100%!important;height:auto!important;max-height:2.8in}.report-photo-grid{display:grid!important;grid-template-columns:repeat(2,minmax(0,1fr));gap:.15in}.report-photo-grid>.report-photo-item{width:100%!important;max-width:100%!important;margin:0!important;padding:0!important}.report-photo-grid>.report-photo-item:only-child{grid-column:1/-1}.report-photo-item figure,.report-photo-item{height:auto!important;break-inside:avoid;page-break-inside:avoid}.report-photo-item img{width:auto!important;height:auto!important;max-width:100%!important;max-height:2.8in!important;object-fit:contain}.report-snapshot{break-inside:auto;page-break-inside:auto}footer.mt-5{margin-top:.2in!important}}
main { overflow-wrap: anywhere; }
table { max-width: 100%; }
th, td { overflow-wrap: anywhere; }
.incident-participants-table { table-layout: fixed; width: 100%; }
.incident-activity-table { table-layout: fixed; width: 100%; }
.incident-activity-table .activity-time { width: 20%; }
.incident-activity-table .activity-type { width: 18%; }
.incident-activity-table .activity-entry { width: 42%; }
.incident-activity-table .activity-author { width: 20%; }
@media print {
    main { overflow-wrap: anywhere; }
    table { max-width: 100%; }
    table.table { font-size: 10pt; }
    .report-evidence table { table-layout: fixed; width: 100%; }
    th, td { overflow-wrap: anywhere; }
    .incident-participants-table { table-layout: fixed; width: 100%; }
    .incident-participants-table th:first-child { width: 25%; }
    .incident-participants-table th:nth-child(2) { width: 17%; }
    .incident-participants-table th:nth-child(4) { width: 10%; }
    h1, h2, h3, h4, h5, h6 { break-after: avoid; page-break-after: avoid; }
    .report-chart-grid { display: block !important; margin: 0 !important; }
    .report-photo-grid { margin: 0 !important; }
    .report-chart-panel { margin-top: 0; width: 100% !important; padding-left: 0; padding-right: 0; margin-bottom: .2in; break-inside: auto !important; page-break-inside: auto !important; }
}
@media print {
    .report-header { break-inside: avoid; page-break-inside: avoid; }
    .forecast-intro { break-inside: avoid; page-break-inside: avoid; break-after: avoid; page-break-after: avoid; }
    .forecast-periods th:first-child { width: 25%; }
    .forecast-periods th:nth-child(2) { width: 15%; }
    .forecast-periods th:nth-child(3), .forecast-periods th:nth-child(4) { width: 13%; }
    @page {
        @bottom-left { width: 80%; overflow-wrap: anywhere; }
        @bottom-right { content: 'Page ' counter(page) ' of ' counter(pages); font: 9pt Arial, sans-serif; color: #6c757d; }
    }
}
</style></head><body><?php if(\App\Core\AgencyPreview::active()):?><aside class="no-print alert alert-warning"><strong>Agency access mode</strong><form method="post" action="<?=\App\Core\Url::to('admin/agency-preview/stop')?>"><?=\App\Core\Csrf::field()?><button class="btn btn-dark">Return to Site Administrator</button></form></aside><?php endif;?><main class="container-fluid py-3"><?php if(!empty($reportBranding['report_header_text'])&&!str_contains($content,View::e($reportBranding['report_header_text']))):?><div class="report-header"><?=View::e($reportBranding['report_header_text'])?></div><?php endif;?><?=$content?></main><footer class="container-fluid pb-3 small text-secondary report-generated-at"><?php if(!empty($reportBranding['report_footer_text'])&&!str_contains($content,View::e($reportBranding['report_footer_text']))):?><div><?=View::e($reportBranding['report_footer_text'])?></div><?php endif;?><?=View::e($generatedAt)?></footer></body></html>
