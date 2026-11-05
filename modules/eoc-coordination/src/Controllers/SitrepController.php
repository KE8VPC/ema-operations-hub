<?php
declare(strict_types=1);
namespace Modules\EocCoordination\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\EventBus;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;
use App\Core\EocStatus;
use App\Core\SitrepOperationalContext;
use App\Core\SitrepDetails;

final class SitrepController
{
    private const TEXT_FIELDS=['executive_summary','current_situation','impacts','actions_completed','planned_actions','resource_status','unmet_needs','weather_summary'];

    public function index():void
    {
        Auth::requirePermission('sitreps.view');$pdo=Database::connection();$args=[];
        $scope='1=1';if(Auth::isSystemAdmin()&&\App\Core\SingleAgencyMode::enabled()){$id=\App\Core\SingleAgencyMode::organizationId();$scope='sr.organization_id=?';$args=[$id];}elseif(!Auth::isSystemAdmin()){$ids=AgencyScope::organizationIds();if(!$ids){$reports=[];View::render('sitreps/index',compact('reports'));return;}$scope='sr.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';$args=$ids;}
        $stmt=$pdo->prepare("SELECT sr.*,o.name organization_name,e.activation_number,i.incident_number,u.name approved_by_name FROM situation_reports sr JOIN organizations o ON o.id=sr.organization_id LEFT JOIN eoc_activations e ON e.id=sr.activation_id LEFT JOIN incidents i ON i.id=sr.primary_incident_id LEFT JOIN users u ON u.id=sr.approved_by WHERE $scope ORDER BY sr.period_end DESC,sr.id DESC");$stmt->execute($args);$reports=array_values(array_filter($stmt->fetchAll(),fn(array $r):bool=>$r['distribution_classification']!=='restricted'||AgencyScope::canViewRestricted((int)$r['organization_id'])));
        $reports=array_map(fn(array $report):array=>$this->visibleIncidentReference($report),$reports);
        View::render('sitreps/index',compact('reports'));
    }

    public function create():void{Auth::requirePermission('sitreps.create');$this->form();}
    public function edit():void{Auth::requirePermission('sitreps.update');$report=$this->report((int)Request::input('id'),true);if($report['workflow_status']==='approved')throw new HttpException(409,'Return the approved report to draft before editing it.');$this->form($report);}

    private function form(?array $report=null):void
    {
        $pdo=Database::connection();$ids=Auth::isSystemAdmin()?[]:AgencyScope::organizationIds(null,$report?'update':'create');
        if(Auth::isSystemAdmin())$organizations=\App\Core\SingleAgencyMode::organizations();elseif($ids){$stmt=$pdo->prepare('SELECT id,name FROM organizations WHERE is_active=1 AND id IN ('.implode(',',array_fill(0,count($ids),'?')).') ORDER BY name');$stmt->execute($ids);$organizations=$stmt->fetchAll();}else $organizations=[];
        if(!$organizations)throw new HttpException(403,'You do not have an organization membership authorized to manage situation reports.');$soloOrganizationId=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():0;
        [$eocScope,$eocArgs]=AgencyScope::eocSql('e');$stmt=$pdo->prepare("SELECT e.id,e.organization_id,e.activation_number,e.name FROM eoc_activations e WHERE e.voided_at IS NULL AND $eocScope ORDER BY e.activated_at DESC LIMIT 100");$stmt->execute($eocArgs);$activations=$stmt->fetchAll();
        [$incidentScope,$incidentArgs]=AgencyScope::incidentSql('i');$stmt=$pdo->prepare("SELECT i.id,i.organization_id,i.incident_number,i.name,i.is_restricted FROM incidents i WHERE i.voided_at IS NULL AND $incidentScope ORDER BY i.opened_at DESC LIMIT 150");$stmt->execute($incidentArgs);$incidents=array_values(array_filter($stmt->fetchAll(),fn(array $i):bool=>!$i['is_restricted']||AgencyScope::canViewRestricted((int)$i['organization_id'])));
        $stmt=$pdo->prepare("SELECT op.id,op.activation_id,op.period_number,op.start_at,op.end_at,e.activation_number FROM operational_periods op JOIN eoc_activations e ON e.id=op.activation_id WHERE e.voided_at IS NULL AND $eocScope ORDER BY op.start_at DESC LIMIT 200");$stmt->execute($eocArgs);$periods=$stmt->fetchAll();
        $riverSnapshotOptions=null;$riverSnapshotSelected=[];$previousRiver=SitrepDetails::decode($report['reporting_details_json']??null)['river_snapshots']??[];
        if(isset(\App\Core\ModuleRegistry::enabled()['river-gauges'])&&Auth::can('river_gauges.view')&&\Modules\RiverGauges\Snapshots::ready()){$riverSnapshotOptions=\Modules\RiverGauges\Snapshots::choices();foreach($previousRiver as $copy){$riverSnapshotSelected[]=(int)$copy['id'];if(!in_array((int)$copy['id'],array_map(static fn($s)=>(int)$s['id'],$riverSnapshotOptions),true))$riverSnapshotOptions[]=$copy;}}
        $cocorahsSnapshotOptions=null;$cocorahsSnapshotSelected=[];$previousCoCoRaHS=SitrepDetails::decode($report['reporting_details_json']??null)['cocorahs_snapshots']??[];
        if(isset(\App\Core\ModuleRegistry::available()['cocorahs'])&&Auth::can('cocorahs.view')&&\Modules\CoCoRaHS\CoCoRaHSSnapshots::ready()){$cocorahsSnapshotOptions=\Modules\CoCoRaHS\CoCoRaHSSnapshots::choices();foreach($previousCoCoRaHS as $copy){$cocorahsSnapshotSelected[]=(int)$copy['id'];if(!in_array((int)$copy['id'],array_map(static fn($s)=>(int)$s['id'],$cocorahsSnapshotOptions),true))$cocorahsSnapshotOptions[]=$copy;}}
        $photoCopies=SitrepDetails::decode($report['reporting_details_json']??null)['photos']??[];$photoOptions=\Modules\EocCoordination\Core\SitrepPhotos::choices((int)($report['primary_incident_id']??0));
        $linkedContext=$report?$this->linkedContext($report):[];
        View::render('sitreps/form',compact('report','organizations','activations','incidents','periods','linkedContext','riverSnapshotOptions','riverSnapshotSelected','photoCopies','photoOptions','cocorahsSnapshotOptions','cocorahsSnapshotSelected','soloOrganizationId'));
    }

    public function store():void{$this->save(null);}
    public function update():void{$this->save((int)Request::input('id'));}

    private function save(?int $id):void
    {
        Auth::requirePermission($id?'sitreps.update':'sitreps.create');Csrf::verify();$pdo=Database::connection();$current=$id?$this->report($id,true):null;if($current&&$current['workflow_status']==='approved')throw new HttpException(409,'Return the approved report to draft before editing it.');
        $organizationId=\App\Core\SingleAgencyMode::enabled()?\App\Core\SingleAgencyMode::organizationId():(int)Request::input('organization_id');if(!$organizationId||!AgencyScope::ownsOrganization($organizationId,$id?'update':'create'))throw new HttpException(403,'Select an organization you are authorized to manage.');
        $title=$this->text('title',190,true);$classification=(string)Request::input('record_classification','Operational');$distribution=(string)Request::input('distribution_classification','internal');if(!in_array($classification,['Operational','Exercise','Training','Test'],true)||!in_array($distribution,['internal','restricted'],true))throw new HttpException(422,'Select valid record and distribution classifications.');
        $start=$this->date('period_start');$end=$this->date('period_end');if($end<=$start)throw new HttpException(422,'The reporting-period end must be after its start.');
        $activationId=(int)Request::input('activation_id')?:null;$periodId=(int)Request::input('operational_period_id')?:null;$incidentId=(int)Request::input('primary_incident_id')?:null;$this->validateLinks($organizationId,$activationId,$periodId,$incidentId);
        try{$pdo->query('SELECT reporting_details_json FROM situation_reports LIMIT 0');}catch(\PDOException $error){throw new HttpException(409,'Apply System Updates before saving the expanded situation report.');}
        $details=SitrepDetails::validate(Request::input('details',SitrepDetails::decode($current['reporting_details_json']??null)));$details['river_snapshots']=SitrepDetails::decode($current['reporting_details_json']??null)['river_snapshots']??[];
        if(Request::input('river_snapshot_selection')==='1')$details['river_snapshots']=\Modules\RiverGauges\Snapshots::copySelection(Request::input('river_snapshot_ids',[]),$details['river_snapshots'],$distribution);
        $details['cocorahs_snapshots']=SitrepDetails::decode($current['reporting_details_json']??null)['cocorahs_snapshots']??[];
        $details['weather_snapshots']=SitrepDetails::decode($current['reporting_details_json']??null)['weather_snapshots']??[];foreach($details['weather_snapshots'] as $copy){if((int)$copy['organization_id']!==$organizationId)throw new HttpException(422,'Remove Weather evidence belonging to another agency before changing the report agency.');if(!empty($copy['is_restricted'])&&$distribution!=='restricted')throw new HttpException(422,'Restricted Weather evidence requires restricted distribution.');}
        $details['hazmat_references']=\App\Core\HazmatEvidence::preserveSitrep($current??[],$organizationId,$distribution);
        $details['utility_snapshots']=SitrepDetails::decode($current['reporting_details_json']??null)['utility_snapshots']??[];foreach($details['utility_snapshots'] as $copy){if((int)$copy['organization_id']!==$organizationId)throw new HttpException(422,'Remove Utility evidence belonging to another agency before changing the report agency.');if(!empty($copy['is_restricted'])&&$distribution!=='restricted')throw new HttpException(422,'Restricted Utility evidence requires restricted distribution.');}
        if(Request::input('cocorahs_snapshot_selection')==='1'){\App\Core\ModuleRegistry::requireActive('cocorahs');\App\Core\AgencyModules::requireForUser('cocorahs');Auth::requirePermission('cocorahs.view');$details['cocorahs_snapshots']=\Modules\CoCoRaHS\CoCoRaHSSnapshots::copySelection(Request::input('cocorahs_snapshot_ids',[]),$details['cocorahs_snapshots'],$distribution,$organizationId);}
        foreach($details['cocorahs_snapshots'] as $copy){if((int)$copy['organization_id']!==$organizationId)throw new HttpException(422,'Remove CoCoRaHS snapshots belonging to another agency before changing the reporting agency.');if(!empty($copy['is_restricted'])&&$distribution!=='restricted')throw new HttpException(422,'Restricted CoCoRaHS snapshots require restricted SITREP distribution.');}
        foreach($details['river_snapshots'] as $copy)if(!empty($copy['is_restricted'])&&$distribution!=='restricted')throw new HttpException(422,'Restricted gauge snapshots require restricted SITREP distribution.');
        $details['photos']=SitrepDetails::decode($current['reporting_details_json']??null)['photos']??[];
        if(Request::input('photo_selection')==='1')$details['photos']=\Modules\EocCoordination\Core\SitrepPhotos::copySelection(Request::input('photo_ids',[]),Request::input('photo_captions',[]),Request::input('photo_orders',[]),$details['photos'],$incidentId,$distribution);
        \Modules\EocCoordination\Core\SitrepPhotos::checkDistribution($details['photos'],$distribution);
        $detailsJson=json_encode($details,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR);
        $fields=[];foreach(self::TEXT_FIELDS as $key)$fields[$key]=$this->text($key,50000);$map=$this->url('map_reference');$distributionNotes=$this->text('distribution_notes',5000);$userId=(int)Auth::user()['id'];
        if($id){$reason=$this->text('change_reason',500,true);if(mb_strlen((string)$reason)<5)throw new HttpException(422,'Enter a change reason of at least five characters.');$pdo->beginTransaction();try{$lock=$pdo->prepare('SELECT revision_number,workflow_status FROM situation_reports WHERE id=? FOR UPDATE');$lock->execute([$id]);$latest=$lock->fetch();if(!$latest||(int)$latest['revision_number']!==(int)$current['revision_number']||$latest['workflow_status']!==$current['workflow_status'])throw new HttpException(409,'This report or its evidence changed while saving. Reload the report before editing.');$this->snapshot($current,(string)$reason,$userId);$sql='UPDATE situation_reports SET organization_id=?,title=?,activation_id=?,operational_period_id=?,primary_incident_id=?,record_classification=?,distribution_classification=?,period_start=?,period_end=?,executive_summary=?,current_situation=?,impacts=?,actions_completed=?,planned_actions=?,resource_status=?,unmet_needs=?,weather_summary=?,map_reference=?,distribution_notes=?,reporting_details_json=?,revision_number=revision_number+1,workflow_status=IF(workflow_status=\'review\',\'draft\',workflow_status),submitted_by=NULL,submitted_at=NULL,updated_by=?,updated_at=NOW() WHERE id=?';$pdo->prepare($sql)->execute([$organizationId,$title,$activationId,$periodId,$incidentId,$classification,$distribution,$start,$end,...array_values($fields),$map,$distributionNotes,$detailsJson,$userId,$id]);$pdo->commit();$number=$current['report_number'];$event='sitrep.updated';}catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}}
        else{$temporary='PENDING-'.bin2hex(random_bytes(8));$sql='INSERT INTO situation_reports(organization_id,report_number,title,activation_id,operational_period_id,primary_incident_id,record_classification,distribution_classification,period_start,period_end,executive_summary,current_situation,impacts,actions_completed,planned_actions,resource_status,unmet_needs,weather_summary,map_reference,distribution_notes,reporting_details_json,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())';$pdo->prepare($sql)->execute([$organizationId,$temporary,$title,$activationId,$periodId,$incidentId,$classification,$distribution,$start,$end,...array_values($fields),$map,$distributionNotes,$detailsJson,$userId,$userId]);$id=(int)$pdo->lastInsertId();$number='SITREP-'.date('Y').'-'.str_pad((string)$id,4,'0',STR_PAD_LEFT);$pdo->prepare('UPDATE situation_reports SET report_number=? WHERE id=?')->execute([$number,$id]);$event='sitrep.created';}
        Audit::log($event,'situation_report',$id,['report_number'=>$number,'classification'=>$classification,'distribution'=>$distribution]);EventBus::publish($event,'situation_report',$id,$organizationId,['report_number'=>$number,'title'=>$title],$distribution==='restricted'?'restricted':'internal');Session::flash('success','Situation report draft saved.');Url::redirect('sitreps/view?id='.$id);
    }

    public function show():void
    {
        Auth::requirePermission('sitreps.view');$report=$this->report((int)Request::input('id'));$stmt=Database::connection()->prepare('SELECT rr.*,u.name changed_by_name FROM situation_report_revisions rr JOIN users u ON u.id=rr.changed_by WHERE rr.situation_report_id=? ORDER BY rr.revision_number DESC');$stmt->execute([$report['id']]);$revisions=$stmt->fetchAll();$linkedContext=$this->linkedContext($report);$report=$this->visibleIncidentReference($report);View::render('sitreps/show',compact('report','revisions','linkedContext'));
    }

    public function workflow():void
    {
        Auth::requireLogin();Csrf::verify();$id=(int)Request::input('id');$report=$this->report($id,true);$target=(string)Request::input('target');$pdo=Database::connection();$userId=(int)Auth::user()['id'];
        if($target==='review'&&$report['workflow_status']==='draft'){Auth::requirePermission('sitreps.update');$required=['executive_summary','current_situation','actions_completed','planned_actions'];foreach($required as $field)if(trim((string)$report[$field])==='')throw new HttpException(422,'Complete the executive summary, current situation, actions completed, and planned actions before review.');$pdo->prepare("UPDATE situation_reports SET workflow_status='review',submitted_by=?,submitted_at=NOW(),updated_by=?,updated_at=NOW() WHERE id=?")->execute([$userId,$userId,$id]);$event='sitrep.submitted';$message='Situation report submitted for review.';}
        elseif($target==='approved'&&$report['workflow_status']==='review'){Auth::requirePermission('sitreps.approve');$pdo->prepare("UPDATE situation_reports SET workflow_status='approved',approved_by=?,approved_at=NOW(),updated_by=?,updated_at=NOW() WHERE id=?")->execute([$userId,$userId,$id]);$event='sitrep.approved';$message='Situation report approved.';}
        elseif($target==='draft'&&in_array($report['workflow_status'],['review','approved'],true)){Auth::requirePermission($report['workflow_status']==='approved'?'sitreps.approve':'sitreps.update');$reason=$this->text('reason',500,true);if(mb_strlen((string)$reason)<5)throw new HttpException(422,'Enter a return reason of at least five characters.');$pdo->prepare("UPDATE situation_reports SET workflow_status='draft',submitted_by=NULL,submitted_at=NULL,approved_by=NULL,approved_at=NULL,updated_by=?,updated_at=NOW() WHERE id=?")->execute([$userId,$id]);$event='sitrep.returned_to_draft';$message='Situation report returned to draft.';}
        else throw new HttpException(409,'That situation-report workflow transition is not available.');
        Audit::log($event,'situation_report',$id,['previous_status'=>$report['workflow_status'],'target'=>$target,'reason'=>Request::input('reason')]);EventBus::publish($event,'situation_report',$id,(int)$report['organization_id'],['report_number'=>$report['report_number']],$report['distribution_classification']==='restricted'?'restricted':'internal');Session::flash('success',$message);Url::redirect('sitreps/view?id='.$id);
    }

    public function exportGoogle():void
    {
        Auth::requirePermission('sitreps.print');Auth::requirePermission('sitreps.view');Csrf::verify();$report=$this->report((int)Request::input('id'));$org=(int)$report['organization_id'];
        if(!Auth::isSystemAdmin()&&(int)(Auth::user()['organization_id']??0)!==$org)throw new HttpException(403,'Only the owning agency can export this report to its Google account.');
        $connection=\App\Core\GoogleExports::connection($org);if(!$connection||empty($connection['is_enabled']))throw new HttpException(409,'Connect Google in Agency administration before exporting.');
        $report=$this->visibleIncidentReference($report);ob_start();try{require dirname(__DIR__,2).'/Views/sitreps/report.php';$html=(string)ob_get_contents();}finally{ob_end_clean();}
        $html.='<p>Exported from OPSHUB: '.\App\Core\View::e(date('Y-m-d H:i:s T')).'</p>';
        $images=[];
        if(!empty($report['organization_logo_file'])){
            $root=realpath(ROOT_PATH.'/storage/uploads/organization-logos');$path=$root?realpath($root.'/'.basename((string)$report['organization_logo_file'])):false;
            if(!$root||!$path||dirname($path)!==$root||!is_file($path)||filesize($path)>2097152)throw new HttpException(422,'The agency logo is unavailable for private document export.');
            $images[Url::to('organization-logo?id='.$org)]=(string)file_get_contents($path);
        }
        $token=\App\Core\GoogleExports::token($connection);$folder=\App\Core\GoogleExports::destination($connection,(string)Request::input('google_folder_id',''),$token);
        $id=\App\Core\GoogleExports::createFormattedReport($token,$report['report_number'].' - '.$report['title'].' - Revision '.$report['revision_number'],$html,$folder,$images);
        Session::put('google_last_sitrep_export',['report_id'=>(int)$report['id'],'url'=>'https://docs.google.com/document/d/'.rawurlencode($id).'/edit']);Audit::log('sitrep.google_exported','situation_report',(int)$report['id'],['document_id'=>$id,'revision'=>$report['revision_number'],'folder_id'=>$folder]);Session::flash('success','Google Docs copy created. Open it at https://docs.google.com/document/d/'.$id.'/edit');Url::redirect('sitreps/view?id='.$report['id']);
    }

    public function print():void{Auth::requirePermission('sitreps.view');$report=$this->report((int)Request::input('id'));$report=$this->visibleIncidentReference($report);View::render('sitreps/report',compact('report'),'print');}

    /** Filter joined display metadata only; never rewrite saved links or revision snapshots. */
    private function visibleIncidentReference(array $report):array
    {
        $incidentId=(int)($report['primary_incident_id']??0);
        $visible=false;
        if($incidentId>0&&Auth::can('incidents.view')&&AgencyScope::incidentCan($incidentId,'view')){
            [$scope,$args]=AgencyScope::restrictionSql('i');
            $stmt=Database::connection()->prepare('SELECT i.id FROM incidents i WHERE i.id=? AND i.voided_at IS NULL AND '.$scope);
            $stmt->execute([$incidentId,...$args]);
            $visible=(bool)$stmt->fetchColumn();
        }
        if(!$visible){$report['incident_number']=null;$report['incident_name']=null;}
        return $report;
    }

    private function report(int $id,bool $manage=false):array
    {
        $stmt=Database::connection()->prepare('SELECT sr.*,o.name organization_name,o.logo_file organization_logo_file,o.report_header_text organization_report_header,o.report_footer_text organization_report_footer,o.non_emergency_phone organization_phone,o.contact_email organization_email,o.website organization_website,e.activation_number,e.name activation_name,op.period_number operational_period_number,i.incident_number,i.name incident_name,su.name submitted_by_name,au.name approved_by_name,cu.name created_by_name FROM situation_reports sr JOIN organizations o ON o.id=sr.organization_id LEFT JOIN eoc_activations e ON e.id=sr.activation_id LEFT JOIN operational_periods op ON op.id=sr.operational_period_id LEFT JOIN incidents i ON i.id=sr.primary_incident_id LEFT JOIN users su ON su.id=sr.submitted_by LEFT JOIN users au ON au.id=sr.approved_by JOIN users cu ON cu.id=sr.created_by WHERE sr.id=?');$stmt->execute([$id]);$report=$stmt->fetch();if(!$report)throw new HttpException(404,'Situation report not found.');
        if(!Auth::isSystemAdmin()||\App\Core\SingleAgencyMode::enabled()){if(!AgencyScope::ownsOrganization((int)$report['organization_id'],$manage?'update':'view'))throw new HttpException(404,'Situation report not found.');}if($report['distribution_classification']==='restricted'&&!AgencyScope::canViewRestricted((int)$report['organization_id']))throw new HttpException(404,'Situation report not found.');return $report;
    }

    private function validateLinks(int $organizationId,?int $activationId,?int $periodId,?int $incidentId):void
    {
        $pdo=Database::connection();if($activationId){$stmt=$pdo->prepare('SELECT organization_id FROM eoc_activations WHERE id=? AND voided_at IS NULL');$stmt->execute([$activationId]);if((int)$stmt->fetchColumn()!==$organizationId)throw new HttpException(422,'Select an EOC activation owned by the reporting organization.');}
        if($periodId){$stmt=$pdo->prepare('SELECT e.organization_id,op.activation_id FROM operational_periods op JOIN eoc_activations e ON e.id=op.activation_id WHERE op.id=?');$stmt->execute([$periodId]);$period=$stmt->fetch();if(!$period||(int)$period['organization_id']!==$organizationId||($activationId&&(int)$period['activation_id']!==$activationId))throw new HttpException(422,'Select an operational period belonging to the selected EOC activation.');}
        if($incidentId){if(!AgencyScope::incidentCan($incidentId,'view'))throw new HttpException(404,'Primary incident not found.');$stmt=$pdo->prepare('SELECT organization_id,is_restricted FROM incidents WHERE id=? AND voided_at IS NULL');$stmt->execute([$incidentId]);$incident=$stmt->fetch();if(!$incident||$incident['is_restricted']&&!AgencyScope::canViewRestricted((int)$incident['organization_id']))throw new HttpException(404,'Primary incident not found.');}
    }

    private function linkedContext(array $report):array
    {
        $pdo=Database::connection();$context=['generated_at'=>date('Y-m-d H:i:s'),'formal_status'=>Auth::can('eoc_status.view')?EocStatus::internalForOrganization((int)$report['organization_id']):null,'activation'=>null,'period'=>null,'incident'=>null,'activities'=>[],'eei'=>[],'objectives'=>[],'resource_requests'=>[],'eoc_log_entries'=>[],'staffing'=>[],'handoffs'=>[]];
        if(Auth::can('eoc.view')&&$report['activation_id']){$stmt=$pdo->prepare('SELECT activation_number,name,activation_level,status,location,eoc_manager,objectives,priorities,situation_summary,unmet_needs,planned_actions,activated_at,deactivated_at,updated_at FROM eoc_activations WHERE id=? AND voided_at IS NULL');$stmt->execute([$report['activation_id']]);$context['activation']=$stmt->fetch()?:null;}
        if(Auth::can('eoc.view')&&$report['operational_period_id']){$stmt=$pdo->prepare('SELECT period_number,start_at,end_at,objectives,situation_summary,weather_summary,safety_message,shift_notes,updated_at FROM operational_periods WHERE id=?');$stmt->execute([$report['operational_period_id']]);$context['period']=$stmt->fetch()?:null;}
        if(Auth::can('incidents.view')&&$report['primary_incident_id']&&AgencyScope::incidentCan((int)$report['primary_incident_id'],'view')){
            [$restriction,$restrictionArgs]=AgencyScope::restrictionSql('i');
            $stmt=$pdo->prepare('SELECT i.incident_number,i.name,t.name type_name,s.name status_name,p.name priority_name,i.description,i.address,i.location_description,i.incident_commander,i.reported_at,i.opened_at,i.contained_at,i.closed_at,i.updated_at FROM incidents i JOIN incident_types t ON t.id=i.type_id JOIN incident_statuses s ON s.id=i.status_id JOIN incident_priorities p ON p.id=i.priority_id WHERE i.id=? AND i.voided_at IS NULL AND '.$restriction);$stmt->execute([$report['primary_incident_id'],...$restrictionArgs]);$context['incident']=$stmt->fetch()?:null;
            if($context['incident']){$stmt=$pdo->prepare('SELECT ia.activity_type,ia.content,ia.created_at,u.name created_by_name FROM incident_activity ia JOIN users u ON u.id=ia.created_by WHERE ia.incident_id=? AND ia.corrected_at IS NULL AND ia.is_significant=1 AND ia.created_at BETWEEN ? AND ? ORDER BY ia.created_at DESC LIMIT 10');$stmt->execute([$report['primary_incident_id'],$report['period_start'],$report['period_end']]);$context['activities']=$stmt->fetchAll();}
        }
        if(Auth::can('eoc.view')&&$report['activation_id']){$sql='SELECT category,title,current_value,status,source_name,source_at,assigned_to,sensitivity FROM eoc_essential_information WHERE activation_id=?';$args=[$report['activation_id']];if($report['operational_period_id']){$sql.=' AND (operational_period_id IS NULL OR operational_period_id=?)';$args[]=$report['operational_period_id'];}$sql.=" AND status<>'not_applicable' ORDER BY FIELD(status,'needed','monitoring','verified'),category,title";$stmt=$pdo->prepare($sql);$stmt->execute($args);$context['eei']=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$report['organization_id'])));}
        if(Auth::can('eoc.view')&&$report['activation_id']){$sql='SELECT objective_number,title,description,priority,status,assigned_to,target_at,completed_at,completion_notes,sensitivity FROM eoc_operational_objectives WHERE activation_id=?';$args=[$report['activation_id']];if($report['operational_period_id']){$sql.=' AND (operational_period_id IS NULL OR operational_period_id=?)';$args[]=$report['operational_period_id'];}$sql.=" AND status<>'cancelled' ORDER BY FIELD(status,'in_progress','planned','deferred','completed'),FIELD(priority,'high','medium','low'),objective_number";$stmt=$pdo->prepare($sql);$stmt->execute($args);$context['objectives']=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$report['organization_id'])));}
        if(Auth::can('eoc.view')&&$report['activation_id']){$sql='SELECT rr.request_number,rr.resource_name,rr.quantity,rr.quantity_unit,rr.priority,rr.status,rr.requested_by,rr.assigned_resource,rr.needed_at,rr.sensitivity,requester.name requesting_organization_name,supplier.name supplying_organization_name FROM eoc_resource_requests rr JOIN organizations requester ON requester.id=rr.requesting_organization_id LEFT JOIN organizations supplier ON supplier.id=rr.supplying_organization_id WHERE rr.activation_id=?';$args=[$report['activation_id']];if($report['operational_period_id']){$sql.=' AND (rr.operational_period_id IS NULL OR rr.operational_period_id=?)';$args[]=$report['operational_period_id'];}$sql.=" AND rr.status NOT IN ('cancelled','denied') ORDER BY FIELD(rr.status,'requested','approved','assigned','en_route','on_scene','fulfilled','released'),FIELD(rr.priority,'immediate','high','routine','low'),rr.request_number";$stmt=$pdo->prepare($sql);$stmt->execute($args);$context['resource_requests']=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$report['organization_id'])));}
        if(Auth::can('eoc.view')&&$report['activation_id']){$sql='SELECT entry_number,occurred_at,category,summary,details,responsible_party,sensitivity FROM eoc_log_entries WHERE activation_id=? AND superseded_at IS NULL AND is_significant=1 AND occurred_at BETWEEN ? AND ?';$args=[$report['activation_id'],$report['period_start'],$report['period_end']];if($report['operational_period_id']){$sql.=' AND (operational_period_id IS NULL OR operational_period_id=?)';$args[]=$report['operational_period_id'];}$sql.=' ORDER BY occurred_at DESC,entry_number DESC LIMIT 25';$stmt=$pdo->prepare($sql);$stmt->execute($args);$context['eoc_log_entries']=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$report['organization_id'])));}
        if(Auth::can('eoc.view')&&$report['activation_id']){$sql='SELECT sa.person_name,sa.position_title,sa.section_name,sa.status,sa.location_mode,sa.work_location,sa.check_in_at,sa.release_at,sa.sensitivity,o.name organization_name FROM eoc_staffing_assignments sa JOIN organizations o ON o.id=sa.organization_id WHERE sa.activation_id=? AND sa.status IN (\'assigned\',\'checked_in\')';$args=[$report['activation_id']];if($report['operational_period_id']){$sql.=' AND (sa.operational_period_id IS NULL OR sa.operational_period_id=?)';$args[]=$report['operational_period_id'];}$sql.=' ORDER BY sa.section_name,sa.position_title,sa.person_name';$stmt=$pdo->prepare($sql);$stmt->execute($args);$context['staffing']=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$report['organization_id'])));}
        if(Auth::can('eoc.view')&&$report['activation_id']){$sql='SELECT h.handoff_at,h.status,h.outgoing_supervisor,h.incoming_supervisor,h.current_situation,h.priorities,h.safety_concerns,h.unmet_needs,h.outstanding_resources,h.staffing_changes,h.facility_equipment_issues,h.follow_up_actions,h.sensitivity,op.period_number FROM eoc_operational_handoffs h LEFT JOIN operational_periods op ON op.id=h.operational_period_id WHERE h.activation_id=? AND h.status<>\'superseded\'';$args=[$report['activation_id']];if($report['operational_period_id']){$sql.=' AND (h.operational_period_id IS NULL OR h.operational_period_id=?)';$args[]=$report['operational_period_id'];}$sql.=' ORDER BY h.handoff_at DESC,h.id DESC LIMIT 10';$stmt=$pdo->prepare($sql);$stmt->execute($args);$context['handoffs']=array_values(array_filter($stmt->fetchAll(),fn(array $item):bool=>$item['sensitivity']!=='restricted'||AgencyScope::canViewRestricted((int)$report['organization_id'])));}
        $context['operational'] = SitrepOperationalContext::forIncident((int)($report['primary_incident_id'] ?? 0));
        return $context;
    }

    private function snapshot(array $report,string $reason,int $userId):void{$data=$report;unset($data['organization_logo_file']);$json=json_encode($data,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);Database::connection()->prepare('INSERT INTO situation_report_revisions(situation_report_id,revision_number,snapshot_json,snapshot_sha256,change_reason,changed_by,created_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$report['id'],$report['revision_number'],$json,hash('sha256',$json),$reason,$userId]);}
    private function text(string $key,int $max,bool $required=false):?string{$value=trim((string)Request::input($key));if($required&&$value==='')throw new HttpException(422,ucwords(str_replace('_',' ',$key)).' is required.');if(mb_strlen($value)>$max)throw new HttpException(422,ucwords(str_replace('_',' ',$key)).' exceeds its permitted length.');return $value===''?null:$value;}
    private function date(string $key):string{$value=trim((string)Request::input($key));$date=\DateTimeImmutable::createFromFormat('!Y-m-d\TH:i',$value);$errors=\DateTimeImmutable::getLastErrors();if(!$date||($errors!==false&&($errors['warning_count']>0||$errors['error_count']>0))||$date->format('Y-m-d\TH:i')!==$value)throw new HttpException(422,'Enter valid reporting-period dates and times.');return $date->format('Y-m-d H:i:s');}
    private function url(string $key):?string{$value=trim((string)Request::input($key));if($value==='')return null;if(mb_strlen($value)>1000||filter_var($value,FILTER_VALIDATE_URL)===false||strtolower((string)parse_url($value,PHP_URL_SCHEME))!=='https')throw new HttpException(422,'Map reference must be a valid HTTPS URL.');return $value;}
}
