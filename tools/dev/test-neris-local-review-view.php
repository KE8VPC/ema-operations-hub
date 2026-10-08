<?php
declare(strict_types=1);
require __DIR__.'/test-neris-unit-view.php';require ROOT_PATH.'/app/Core/NerisLocalReview.php';
$incident=['id'=>125];$agency=['id'=>1,'name'=>'Test agency','can_edit'=>true];$report=['id'=>1];$reviewState=['status'=>'requested','snapshot_current'=>true,'version'=>'fixture-version','history'=>[['action'=>'requested','snapshot_number'=>2,'created_by_name'=>'Test <reviewer>','created_at'=>'2026-10-07 17:00:00','notes'=>'Review <notes>']]];
ob_start();App\Core\View::render('neris/local-review',compact('incident','agency','report','reviewState'),'embed');$html=ob_get_clean();
check(str_contains($html,'Awaiting agency review'),'Current review label');check(str_contains($html,'Mark reviewed locally'),'Local review action explicit');check(str_contains($html,'Review &lt;notes&gt;')&&str_contains($html,'Test &lt;reviewer&gt;'),'Review history escaped');check(str_contains($html,'review_version'),'Stale edit token');check(!str_contains($html,'value="requested"'),'No duplicate request button');file_put_contents(ROOT_PATH.'/outputs/neris-local-review-view-fixture.html',$html);echo "NERIS production review view passed.\n";
