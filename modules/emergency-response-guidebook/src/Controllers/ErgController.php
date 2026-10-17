<?php
declare(strict_types=1);
namespace Modules\EmergencyResponseGuidebook\Controllers;

use App\Core\AgencyScope;
use App\Core\Audit;
use App\Core\Auth;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\HttpException;
use App\Core\Request;
use App\Core\Session;
use App\Core\Url;
use App\Core\View;

final class ErgController
{
    public function index():void
    {
        $pdo=Database::connection();
        $q=trim((string)Request::input('q'));
        $guide=(int)Request::input('guide');
        $green=Request::input('green')==='1';
        $sql="SELECT m.id,m.un_na_number,m.material_name,m.guide_number,m.polymerization_hazard,m.green_table_applicable,m.pdf_page,m.printed_page FROM erg_materials m JOIN erg_editions e ON e.id=m.edition_id WHERE m.is_enabled=1 AND e.is_enabled=1";
        $args=[];
        if($q!==''){
            if(preg_match('/^(?:UN|NA)?\s*(\d{4})$/i',$q,$match)){$sql.=' AND m.un_na_number=?';$args[]=$match[1];}
            else{$sql.=' AND (m.material_name LIKE ? OR m.normalized_name LIKE ?)';$term='%'.$q.'%';array_push($args,$term,$term);}
        }
        if($guide>=111&&$guide<=174){$sql.=' AND m.guide_number=?';$args[]=$guide;}
        if($green)$sql.=' AND m.green_table_applicable=1';
        $sql.=' ORDER BY m.un_na_number,m.material_name LIMIT 250';
        $stmt=$pdo->prepare($sql);$stmt->execute($args);$materials=$stmt->fetchAll();
        $edition=$pdo->query("SELECT * FROM erg_editions WHERE edition_key='erg-2024-en' AND is_enabled=1")->fetch();
        View::renderModule('emergency-response-guidebook','index',compact('materials','edition','q','guide','green'));
    }

    public function material():void
    {
        $id=(int)Request::input('id');$pdo=Database::connection();
        $stmt=$pdo->prepare('SELECT m.*,e.title edition_title,e.edition_year,e.publisher,e.official_url,e.source_status,e.source_sha256,g.id guide_id,g.title guide_title FROM erg_materials m JOIN erg_editions e ON e.id=m.edition_id LEFT JOIN erg_guides g ON g.edition_id=m.edition_id AND g.guide_number=m.guide_number WHERE m.id=? AND m.is_enabled=1 AND e.is_enabled=1');$stmt->execute([$id]);$material=$stmt->fetch();if(!$material)throw new HttpException(404,'ERG material not found.');
        [$scope,$args]=AgencyScope::incidentSql('i');
        $stmt=$pdo->prepare("SELECT i.id,i.organization_id,i.is_restricted,i.incident_number,i.name,l.operational_notes,l.linked_at FROM erg_incident_links l JOIN incidents i ON i.id=l.incident_id WHERE l.material_id=? AND $scope ORDER BY l.linked_at DESC");$stmt->execute([$id,...$args]);$linkedIncidents=array_values(array_filter($stmt->fetchAll(),fn(array $incident):bool=>!$incident['is_restricted']||AgencyScope::canViewRestricted((int)$incident['organization_id'])));
        $availableIncidents=[];
        if(Auth::can('erg.link')){$stmt=$pdo->prepare("SELECT i.id,i.organization_id,i.is_restricted,i.incident_number,i.name FROM incidents i WHERE i.voided_at IS NULL AND $scope ORDER BY i.opened_at DESC LIMIT 100");$stmt->execute($args);$availableIncidents=array_values(array_filter($stmt->fetchAll(),fn(array $incident):bool=>(!$incident['is_restricted']||AgencyScope::canViewRestricted((int)$incident['organization_id']))&&AgencyScope::incidentCan((int)$incident['id'],'collaborate')));}
        View::renderModule('emergency-response-guidebook','material',compact('material','linkedIncidents','availableIncidents'));
    }

    public function guide():void
    {
        $number=(int)Request::input('number');
        $stmt=Database::connection()->prepare('SELECT g.*,e.title edition_title,e.publisher,e.official_url,e.source_status FROM erg_guides g JOIN erg_editions e ON e.id=g.edition_id WHERE g.guide_number=? AND g.is_enabled=1 AND e.is_enabled=1 ORDER BY e.edition_year DESC LIMIT 1');$stmt->execute([$number]);$guide=$stmt->fetch();if(!$guide)throw new HttpException(404,'ERG guide not found.');
        $stmt=Database::connection()->prepare('SELECT id,un_na_number,material_name,polymerization_hazard,green_table_applicable FROM erg_materials WHERE edition_id=? AND guide_number=? AND is_enabled=1 ORDER BY un_na_number,material_name LIMIT 250');$stmt->execute([$guide['edition_id'],$number]);$materials=$stmt->fetchAll();
        View::renderModule('emergency-response-guidebook','guide',compact('guide','materials'));
    }

    public function manage():void
    {
        $pdo=Database::connection();$editions=$pdo->query('SELECT e.*,(SELECT COUNT(*) FROM erg_materials m WHERE m.edition_id=e.id) material_count,(SELECT COUNT(*) FROM erg_guides g WHERE g.edition_id=e.id) guide_count FROM erg_editions e ORDER BY e.edition_year DESC,e.language_code')->fetchAll();$validations=$pdo->query('SELECT v.*,e.title edition_title FROM erg_validation_results v JOIN erg_editions e ON e.id=v.edition_id ORDER BY v.checked_at DESC,v.check_key')->fetchAll();$imports=$pdo->query('SELECT r.*,e.title edition_title,u.name importer_name FROM erg_import_runs r JOIN erg_editions e ON e.id=r.edition_id LEFT JOIN users u ON u.id=r.imported_by ORDER BY r.imported_at DESC LIMIT 20')->fetchAll();
        $greenReviews=$pdo->query("SELECT r.*,e.title edition_title,u.name reviewer_name FROM erg_green_reviews r JOIN erg_editions e ON e.id=r.edition_id LEFT JOIN users u ON u.id=r.reviewed_by ORDER BY r.table_key")->fetchAll();
        $greenCounts=['table1'=>(int)$pdo->query('SELECT COUNT(*) FROM erg_green_table1_groups')->fetchColumn(),'table3'=>(int)$pdo->query('SELECT COUNT(*) FROM erg_green_table3_rows')->fetchColumn()];
        $table1Samples=$pdo->query("SELECT * FROM erg_green_table1_groups ORDER BY CAST(SUBSTRING_INDEX(un_na_numbers,'\\n',1) AS UNSIGNED),id LIMIT 12")->fetchAll();
        $table3Rows=$pdo->query('SELECT * FROM erg_green_table3_rows ORDER BY pdf_page,id')->fetchAll();
        View::renderModule('emergency-response-guidebook','manage',compact('editions','validations','imports','greenReviews','greenCounts','table1Samples','table3Rows'));
    }

    public function reviewGreen():void
    {
        Csrf::verify();$table=(string)Request::input('table_key');$status=(string)Request::input('review_status');$notes=$this->text('review_notes',2000);
        if(!in_array($table,['table1','table3'],true)||!in_array($status,['pending','approved','rejected'],true))throw new HttpException(422,'Select a valid Green Table and review status.');
        $editionId=(int)Database::connection()->query("SELECT id FROM erg_editions WHERE edition_key='erg-2024-en' LIMIT 1")->fetchColumn();if($editionId<1)throw new HttpException(422,'The ERG 2024 edition is unavailable.');
        if($status==='approved'){$stmt=Database::connection()->prepare("SELECT COUNT(*) FROM erg_validation_results WHERE edition_id=? AND check_key IN ('green-table1-name-cross-index','green-table1-group-count','green-table3-row-count','green-fixed-anchor-checks') AND status='pass'");$stmt->execute([$editionId]);if((int)$stmt->fetchColumn()!==4)throw new HttpException(422,'Green Table extraction validation must pass before approval.');}
        Database::connection()->prepare('INSERT INTO erg_green_reviews(edition_id,table_key,review_status,review_notes,reviewed_by,reviewed_at,updated_at) VALUES(?,?,?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE review_status=VALUES(review_status),review_notes=VALUES(review_notes),reviewed_by=VALUES(reviewed_by),reviewed_at=NOW(),updated_at=NOW()')->execute([$editionId,$table,$status,$notes,(int)Auth::user()['id']]);
        Audit::log('erg.green_table_reviewed','erg_edition',$editionId,['table_key'=>$table,'review_status'=>$status]);Session::flash('success','Green Table review status saved. Operational calculations remain disabled.');Url::redirect('admin/erg');
    }

    public function link():void
    {
        Auth::requirePermission('erg.link');Csrf::verify();$materialId=(int)Request::input('material_id');$incidentId=(int)Request::input('incident_id');$this->requireIncident($incidentId,true);$notes=$this->text('operational_notes',1000);
        $stmt=Database::connection()->prepare("SELECT m.material_name,m.un_na_number,m.guide_number,e.title,e.source_status FROM erg_materials m JOIN erg_editions e ON e.id=m.edition_id WHERE m.id=? AND m.is_enabled=1 AND e.is_enabled=1 AND e.source_status NOT IN ('withdrawn','superseded')");$stmt->execute([$materialId]);$material=$stmt->fetch();if(!$material)throw new HttpException(422,'Select an enabled ERG material from a usable edition.');
        Database::connection()->prepare('INSERT INTO erg_incident_links(material_id,incident_id,edition_label,guide_number,material_snapshot,un_na_snapshot,operational_notes,linked_by,linked_at) VALUES(?,?,?,?,?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE operational_notes=VALUES(operational_notes),linked_by=VALUES(linked_by),linked_at=NOW()')->execute([$materialId,$incidentId,$material['title'],$material['guide_number'],$material['material_name'],$material['un_na_number'],$notes,(int)Auth::user()['id']]);
        Audit::log('erg.material_linked','incident',$incidentId,['material_id'=>$materialId,'un_na_number'=>$material['un_na_number'],'guide_number'=>$material['guide_number']]);Session::flash('success','ERG material linked to the incident.');Url::redirect('erg/material?id='.$materialId);
    }

    public function unlink():void
    {
        Auth::requirePermission('erg.link');Csrf::verify();$materialId=(int)Request::input('material_id');$incidentId=(int)Request::input('incident_id');$this->requireIncident($incidentId,true);Database::connection()->prepare('DELETE FROM erg_incident_links WHERE material_id=? AND incident_id=?')->execute([$materialId,$incidentId]);Audit::log('erg.material_unlinked','incident',$incidentId,['material_id'=>$materialId]);Session::flash('success','ERG material unlinked from the incident.');Url::redirect('erg/material?id='.$materialId);
    }

    public function incidentLinks():void
    {
        $incidentId=(int)Request::input('incident_id');$this->requireIncident($incidentId);$stmt=Database::connection()->prepare('SELECT l.*,m.id material_id,e.official_url FROM erg_incident_links l JOIN erg_materials m ON m.id=l.material_id JOIN erg_editions e ON e.id=m.edition_id WHERE l.incident_id=? ORDER BY l.linked_at DESC');$stmt->execute([$incidentId]);$links=$stmt->fetchAll();View::renderModulePartial('emergency-response-guidebook','incident-links',compact('links','incidentId'));
    }

    public function export():void
    {
        $rows=Database::connection()->query('SELECT e.edition_year,m.un_na_number,m.material_name,m.guide_number,m.polymerization_hazard,m.green_table_applicable,m.pdf_page,m.printed_page,e.source_status,e.official_url FROM erg_materials m JOIN erg_editions e ON e.id=m.edition_id ORDER BY CAST(m.un_na_number AS UNSIGNED),m.material_name')->fetchAll();$out=fopen('php://temp','w+b');if($out===false)throw new \RuntimeException('CSV output is unavailable.');fwrite($out,"\xEF\xBB\xBF");$headers=array_keys($rows[0]??['edition_year'=>'','un_na_number'=>'','material_name'=>'','guide_number'=>'','polymerization_hazard'=>'','green_table_applicable'=>'','pdf_page'=>'','printed_page'=>'','source_status'=>'','official_url'=>'']);fputcsv($out,$headers,',','"','');foreach($rows as $row)fputcsv($out,array_map(fn(mixed $value):string=>$this->csvCell($value),$row),',','"','');rewind($out);$csv=stream_get_contents($out);fclose($out);if($csv===false)throw new \RuntimeException('CSV generation failed.');Audit::log('erg.materials_exported','erg_material',null,['records'=>count($rows),'bytes'=>strlen($csv)]);header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="erg-materials-'.date('Ymd-His').'.csv"');header('Content-Length: '.strlen($csv));header('X-Content-Type-Options: nosniff');header('Cache-Control: no-store, private');echo $csv;exit;
    }

    private function requireIncident(int $id,bool $edit=false):void{$stmt=Database::connection()->prepare('SELECT organization_id,is_restricted FROM incidents WHERE id=? AND voided_at IS NULL');$stmt->execute([$id]);$incident=$stmt->fetch();if(!$incident||!AgencyScope::incidentCan($id,'view')||($incident['is_restricted']&&!AgencyScope::canViewRestricted((int)$incident['organization_id'])))throw new HttpException(404,'Incident not found.');if($edit&&!AgencyScope::incidentCan($id,'collaborate'))throw new HttpException(403,'Incident collaboration access is required to change HazMat references.');}
    private function text(string $key,int $max):?string{$value=trim((string)Request::input($key));if(mb_strlen($value)>$max)throw new HttpException(422,'Operational notes are too long.');return $value===''?null:$value;}
    private function csvCell(mixed $value):string{return \App\Core\Csv::cell($value,true);}
}
