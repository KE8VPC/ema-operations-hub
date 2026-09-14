<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/app/bootstrap.php';
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
function expect(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
function renderTemplate(string $file,array $vars):string{extract($vars,EXTR_SKIP);ob_start();require ROOT_PATH.'/'.$file;return (string)ob_get_clean();}
App\Core\Config::merge(['app'=>['base_url'=>'https://example.invalid/EOCHUB','base_path'=>'/EOCHUB']]);
$sort=new ReflectionMethod(App\Controllers\ChangelogController::class,'sortReleases');
$controller=new App\Controllers\ChangelogController();
$rows=[['id'=>1,'version'=>'1.3.9','is_pinned'=>1],['id'=>2,'version'=>'1.3.40','is_pinned'=>0],['id'=>3,'version'=>'1.3.19','is_pinned'=>1],['id'=>4,'version'=>'1.3.40','is_pinned'=>1]];
$sort->invokeArgs($controller,[&$rows]);
expect(array_column($rows,'id')===[4,2,3,1],'Numeric version order and stable tie-break ignore pins');
$empty=[];$sort->invokeArgs($controller,[&$empty]);expect($empty===[],'Empty sort works');
$release=['id'=>1,'version'=>'1.3.19','title'=>'<script>unsafe</script>','summary'=>'Keep summary','status'=>'released','release_date'=>'2026-09-01','is_public'=>1,'is_pinned'=>1,'updated_at'=>'2026-09-13 12:00:00','updated_by_name'=>null,'additions'=>'','improvements'=>'','fixes'=>'','security_notes'=>''];
foreach(['app/Views/admin/changelog/index.php','app/Views/changelog/index.php'] as $file){
 $html=renderTemplate($file,['releases'=>[$release]]);
 expect(!str_contains($html,'Pinned')&&!str_contains($html,'>Latest<')&&!str_contains($html,'border-primary'),'No pin decoration: '.$file);
 expect(str_contains($html,'&lt;script&gt;unsafe&lt;/script&gt;'),'Title remains escaped: '.$file);
}
foreach([null,$release] as $entry){$html=renderTemplate('app/Views/admin/changelog/form.php',['release'=>$entry,'statuses'=>['planned','in_development','ready_for_testing','released']]);expect(!str_contains($html,'is_pinned')&&str_contains($html,'name="is_public"')&&str_contains($html,'name="_csrf"'),'Add/edit form retains publication and CSRF but no pin');}
$source=file_get_contents(ROOT_PATH.'/app/Controllers/ChangelogController.php');
expect(!str_contains($source,"Request::input('is_pinned')")&&str_contains($source,'$pinned=0;'),'Submitted pins ignored on save');
expect(str_contains($source,"WHERE is_public=1 AND status='released'"),'Public query retains publication filter');
