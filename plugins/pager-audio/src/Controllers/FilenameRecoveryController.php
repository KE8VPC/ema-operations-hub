<?php
declare(strict_types=1);
namespace Plugins\PagerAudio\Controllers;
use App\Core\{Audit,Auth,Config,Csrf,Database,HttpException,ModuleRegistry,Request,Session,Url};
use Plugins\PagerAudio\FilenameProfiles;
final class FilenameRecoveryController
{
 public function repair():void
 {
  ModuleRegistry::requireActive('pager-audio');Auth::requirePermission('pager_audio.manage');if(!Auth::isSystemAdmin())throw new HttpException(403,'Filename recovery requires Site Administrator access.');Csrf::verify();$pdo=Database::connection();$q=$pdo->prepare("SELECT * FROM pager_audio_files WHERE id=? AND status='malformed' AND incident_id IS NULL");$q->execute([(int)Request::input('id')]);$record=$q->fetch();if(!$record)throw new HttpException(409,'Only unlinked malformed recordings can be decoded again.');
  $settings=$pdo->query('SELECT source_timezone FROM pager_audio_settings WHERE id=1')->fetch();$zone=(string)Config::get('app.timezone','America/New_York');$result=FilenameProfiles::evaluate($record['file_name'],FilenameProfiles::load(),(string)(($settings['source_timezone']??'')?:$zone),$zone);if($result['status']!=='matched'||!$result['parsed'])throw new HttpException(422,'This filename still does not have one valid decoder match. Check Filename Decoder first.');$parsed=$result['parsed'];$rules=FilenameProfiles::matchingRules($parsed['agency_key'],$pdo->query('SELECT * FROM pager_mp3_rules WHERE is_active=1')->fetchAll());if(count($rules)!==1)throw new HttpException(422,'The decoded agency must match exactly one active agency rule before recovery.');$rule=$rules[0];
  $q=$pdo->prepare("UPDATE pager_audio_files SET agency_key=?,source_paged_at=?,source_timezone=?,paged_at=?,pager_rule_id=?,organization_id=?,agency_candidate_id=NULL,ignore_schedule_id=NULL,status='review',decision_reason='Filename recovered with current decoder; review incident action.',processed_at=NOW(),updated_at=NOW() WHERE id=? AND status='malformed' AND incident_id IS NULL");$q->execute([$parsed['agency_key'],$parsed['source_paged_at']->format('Y-m-d H:i:s'),$parsed['source_timezone'],$parsed['paged_at']->format('Y-m-d H:i:s'),$rule['id'],$rule['organization_id'],$record['id']]);if($q->rowCount()!==1)throw new HttpException(409,'The recording changed. Refresh before trying again.');Audit::log('pager_audio.filename_recovered','pager_audio',(int)$record['id'],['rule_id'=>(int)$rule['id'],'organization_id'=>(int)$rule['organization_id']]);Session::flash('success','Filename recovered. Recording time and agency are restored. Review the recording before creating or linking an incident.');Url::redirect('pager-audio');
 }
}
