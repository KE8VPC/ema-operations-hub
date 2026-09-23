<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures;
use App\Core\Auth;use App\Core\Database;use App\Core\HttpException;
final class Procedures
{
 public const TYPES=['policy'=>'Policy','procedure'=>'Procedure / SOP','mou'=>'MOU / Agreement','form'=>'Form / Template','plan'=>'Emergency Plan','checklist'=>'Checklist','resource'=>'Resource Listing','code'=>'Code / Reference','training'=>'Training Document','after_action'=>'After-Action / Improvement','custom'=>'Custom'];
 public const STATUSES=['draft'=>'Draft','under_review'=>'Under review','published'=>'Published (legacy)','approved'=>'Approved','superseded'=>'Superseded','archived'=>'Archived'];
 private static ?array $organizations=null;
 public static function organizations():array
 {
  if(self::$organizations!==null)return self::$organizations;$pdo=Database::connection();if(Auth::isSystemAdmin())return self::$organizations=$pdo->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll();$s=$pdo->prepare('SELECT o.id,o.name FROM organizations o WHERE o.is_active=1 AND EXISTS(SELECT 1 FROM user_organizations u WHERE u.organization_id=o.id AND u.user_id=? AND u.is_active=1) ORDER BY o.name');$s->execute([Auth::user()['id']]);return self::$organizations=$s->fetchAll();
 }
 public static function requireOrganization(int $id):void{foreach(self::organizations() as $org)if((int)$org['id']===$id)return;throw new HttpException(403,'This organization is not available to your account.');}
 public static function categories():array
 {
  $ids=array_map('intval',array_column(self::organizations(),'id'));if(!$ids)return [];$s=Database::connection()->prepare('SELECT c.*,o.name organization_name,p.name parent_name FROM document_library_categories c JOIN organizations o ON o.id=c.organization_id LEFT JOIN document_library_categories p ON p.id=c.parent_id WHERE c.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).') AND c.is_active=1 ORDER BY o.name,COALESCE(p.sort_order,c.sort_order),p.name,c.sort_order,c.name');$s->execute($ids);return $s->fetchAll();
 }
 public static function listing(string $query,string $type='',int $category=0,bool $manage=false):array
 {
  $ids=array_map('intval',array_column(self::organizations(),'id'));if(!$ids)return [];$args=$ids;$sql='SELECT p.*,o.name organization_name,o.logo_file organization_logo_file,o.report_header_text organization_report_header,c.name category_name,c.code category_code,parent.title parent_title FROM help_local_procedures p JOIN organizations o ON o.id=p.organization_id LEFT JOIN document_library_categories c ON c.id=p.category_id LEFT JOIN help_local_procedures parent ON parent.id=p.parent_document_id WHERE p.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';
  if(!$manage){$sql.=" AND p.status IN ('published','approved')";if(!Auth::can('procedures.restricted'))$sql.=" AND p.visibility='organization'";}
  if($type!==''&&isset(self::TYPES[$type])){$sql.=' AND p.document_type=?';$args[]=$type;}if($category){$sql.=' AND p.category_id=?';$args[]=$category;}if($query!==''){$sql.=' AND (LOCATE(?,p.title)>0 OR LOCATE(?,p.body)>0 OR LOCATE(?,COALESCE(p.summary,\'\'))>0 OR LOCATE(?,COALESCE(p.tags,\'\'))>0 OR LOCATE(?,COALESCE(p.document_code,\'\'))>0)';array_push($args,$query,$query,$query,$query,$query);}$sql.=' ORDER BY o.name,COALESCE(c.sort_order,999),COALESCE(p.document_code,\'\'),p.title,p.id LIMIT 250';$s=Database::connection()->prepare($sql);$s->execute($args);return $s->fetchAll();
 }
 public static function document(int $id,bool $manage=false):array
 {
  $s=Database::connection()->prepare('SELECT p.*,o.name organization_name,o.logo_file organization_logo_file,o.report_header_text organization_report_header,c.name category_name,c.code category_code,parent.title parent_title,u.name approver_name FROM help_local_procedures p JOIN organizations o ON o.id=p.organization_id LEFT JOIN document_library_categories c ON c.id=p.category_id LEFT JOIN help_local_procedures parent ON parent.id=p.parent_document_id LEFT JOIN users u ON u.id=p.approved_by WHERE p.id=?');$s->execute([$id]);$row=$s->fetch();if(!$row)throw new HttpException(404,'Document not found.');self::requireOrganization((int)$row['organization_id']);if(!$manage&&!in_array($row['status'],['published','approved'],true))throw new HttpException(404,'Document not found.');if($row['visibility']==='restricted'&&!Auth::can('procedures.restricted'))throw new HttpException(403,'You do not have permission to view this restricted document.');return $row;
 }
 public static function managementPage(string $query,string $status,string $type,int $page):array
 {
  $ids=array_map('intval',array_column(self::organizations(),'id'));if(!$ids)return ['rows'=>[],'total'=>0,'page'=>1,'pages'=>1];$where='p.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';$args=$ids;if($status!==''){$where.=' AND p.status=?';$args[]=$status;}if($type!==''){$where.=' AND p.document_type=?';$args[]=$type;}if($query!==''){$where.=' AND (LOCATE(?,p.title)>0 OR LOCATE(?,p.body)>0 OR LOCATE(?,COALESCE(p.document_code,\'\'))>0)';array_push($args,$query,$query,$query);}$pdo=Database::connection();$s=$pdo->prepare('SELECT COUNT(*) FROM help_local_procedures p WHERE '.$where);$s->execute($args);$total=(int)$s->fetchColumn();$pages=max(1,(int)ceil($total/25));$page=max(1,min($page,$pages));$offset=($page-1)*25;$s=$pdo->prepare('SELECT p.id,p.title,p.document_code,p.document_type,p.status,p.revision,o.name organization_name FROM help_local_procedures p JOIN organizations o ON o.id=p.organization_id WHERE '.$where.' ORDER BY o.name,p.document_type,COALESCE(p.document_code,\'\'),p.title,p.id LIMIT 25 OFFSET '.$offset);$s->execute($args);return ['rows'=>$s->fetchAll(),'total'=>$total,'page'=>$page,'pages'=>$pages];
 }
}
