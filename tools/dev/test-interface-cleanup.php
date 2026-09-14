<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/app/bootstrap.php';
set_exception_handler(static function(Throwable $e):void{fwrite(STDERR,(string)$e);exit(1);});
function expect(bool $ok,string $label):void{if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
function renderTemplate(string $file,array $vars):string{extract($vars,EXTR_SKIP);ob_start();require ROOT_PATH.'/'.$file;return (string)ob_get_clean();}
App\Core\Config::merge(['app'=>['base_url'=>'https://example.invalid/EOCHUB','base_path'=>'/EOCHUB']]);
$job=['job_key'=>'pager_audio_scan','display_name'=>'<script>unsafe</script>','is_enabled'=>0,'allow_pseudo_cron'=>0,'interval_seconds'=>300,'last_completed_at'=>null,'next_run_at'=>null,'last_result'=>null];
$vars=['jobs'=>[$job],'runs'=>[],'enabled'=>false,'checkInterval'=>60];
$html=renderTemplate('app/Views/admin/scheduled-jobs.php',$vars);
expect(str_contains($html,'>Disabled</span>'),'Disabled status visible');
expect(str_contains($html,'disabled aria-disabled="true"'),'Disabled job cannot use Run now button');
expect(str_contains($html,'Not scheduled (disabled)')&&!str_contains($html,'Due now'),'Disabled job not displayed as due');
expect(str_contains($html,'&lt;script&gt;unsafe&lt;/script&gt;')&&!str_contains($html,'<script>unsafe'),'Job name escaped');
expect(str_contains($html,'https://example.invalid/EOCHUB/admin/pager-audio'),'Settings link retains installation path');
$vars['jobs'][0]['is_enabled']=1;$vars['jobs'][0]['allow_pseudo_cron']=1;
$html=renderTemplate('app/Views/admin/scheduled-jobs.php',$vars);
expect(str_contains($html,'>Enabled</span>')&&!str_contains($html,'aria-disabled="true"'),'Enabled job has usable button');
expect(str_contains($html,'Due now')&&str_contains($html,'Visitor triggering: Allowed'),'Enabled job due and visitor state');
$vars['jobs']=[];$html=renderTemplate('app/Views/admin/scheduled-jobs.php',$vars);
expect(str_contains($html,'No jobs registered.'),'Empty job list');
foreach(['index','report'] as $view){$html=renderTemplate('modules/help-center/Views/'.$view.'.php',['guides'=>[],'query'=>'']);expect(str_contains($html,App\Core\Migrations::APP_VERSION)&&!str_contains($html,'1.3.33'),'Dynamic version in Help '.$view);}
$dashboard=file_get_contents(ROOT_PATH.'/app/Views/dashboard.php');
expect(str_contains($dashboard,'Operational workspace')&&!str_contains($dashboard,'Coming next'),'Dashboard obsolete copy removed');
$pager=file_get_contents(ROOT_PATH.'/plugins/pager-audio/Views/settings.php');
expect(str_contains($pager,'Clock::POLICY')&&str_contains($pager,'legacy installation')&&str_contains($pager,'does not create a hosting-provider cron task'),'Pager text covers fresh and legacy scheduling');
