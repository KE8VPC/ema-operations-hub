<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures;
use App\Core\Auth;use App\Core\Database;use App\Core\HttpException;
final class Procedures
{
 public const TYPES=['policy'=>'Policy','procedure'=>'Procedure','mou'=>'MOU / Agreement','form'=>'Form / Template','plan'=>'Emergency Plan','checklist'=>'Checklist','resource'=>'Resource Listing','code'=>'Code / Reference','training'=>'Training Document','after_action'=>'After-Action / Improvement','custom'=>'Custom'];
 public const STATUSES=['draft'=>'Draft','under_review'=>'Under review','published'=>'Published (legacy)','approved'=>'Approved','superseded'=>'Superseded','archived'=>'Archived','deleted'=>'Deleted (retained in history)'];
 private static ?array $organizations=null;
 public static function organizations():array
 {
  if(self::$organizations!==null)return self::$organizations;$pdo=Database::connection();if(Auth::isSystemAdmin()){if(\App\Core\SingleAgencyMode::enabled())return self::$organizations=\App\Core\SingleAgencyMode::organizations('id,name,is_active',true);$rows=$pdo->query('SELECT id,name,is_active FROM organizations ORDER BY name')->fetchAll();foreach($rows as &$row)if(!$row['is_active'])$row['name'].=' (inactive)';unset($row);return self::$organizations=$rows;}if(\App\Core\SingleAgencyMode::enabled()){$ids=\App\Core\AgencyScope::organizationIds();$id=\App\Core\SingleAgencyMode::organizationId();if(!$id||!in_array($id,$ids,true))return self::$organizations=[];$q=$pdo->prepare('SELECT id,name FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);return self::$organizations=$q->fetchAll();}if(\App\Core\AgencyWorkspace::ready()&&!\App\Core\AgencyPreview::active()){$id=(int)(Auth::user()['organization_id']??0);$q=$pdo->prepare('SELECT id,name FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);return self::$organizations=$q->fetchAll();}$s=$pdo->prepare('SELECT o.id,o.name FROM organizations o WHERE o.is_active=1 AND EXISTS(SELECT 1 FROM user_organizations u WHERE u.organization_id=o.id AND u.user_id=? AND u.is_active=1) ORDER BY o.name');$s->execute([Auth::user()['id']]);return self::$organizations=$s->fetchAll();
 }
 public static function requireOrganization(int $id):void{foreach(self::organizations() as $org)if((int)$org['id']===$id)return;throw new HttpException(403,'This organization is not available to your account.');}
 public static function categories():array
 {
  $ids=array_map('intval',array_column(self::organizations(),'id'));if(!$ids)return [];$s=Database::connection()->prepare('SELECT c.*,o.name organization_name,p.name parent_name FROM document_library_categories c JOIN organizations o ON o.id=c.organization_id LEFT JOIN document_library_categories p ON p.id=c.parent_id WHERE c.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).') AND c.is_active=1 ORDER BY o.name,COALESCE(p.sort_order,c.sort_order),p.name,c.sort_order,c.name');$s->execute($ids);return $s->fetchAll();
 }
 public static function listing(string $query,string $type='',int $category=0,bool $manage=false):array
 {
  $ids=array_map('intval',array_column(self::organizations(),'id'));if(!$ids)return [];$args=$ids;$sql='SELECT p.*,o.name organization_name,o.logo_file organization_logo_file,o.report_header_text organization_report_header,c.name category_name,c.code category_code,parent.title parent_title FROM help_local_procedures p JOIN organizations o ON o.id=p.organization_id LEFT JOIN document_library_categories c ON c.id=p.category_id LEFT JOIN help_local_procedures parent ON parent.id=p.parent_document_id WHERE p.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';
  if(!$manage)$sql.=" AND (p.status IN ('published','approved') OR (p.status IN ('draft','under_review') AND p.approved_revision_number IS NOT NULL))";
  if($manage)$sql.=' AND '.self::managementVisibilitySql('p');
  if($manage&&$type!==''&&isset(self::TYPES[$type])){$sql.=' AND p.document_type=?';$args[]=$type;}if($manage&&$category){$sql.=' AND p.category_id=?';$args[]=$category;}if($manage&&$query!==''){$sql.=' AND (LOCATE(?,p.title)>0 OR LOCATE(?,p.body)>0 OR LOCATE(?,COALESCE(p.summary,\'\'))>0 OR LOCATE(?,COALESCE(p.tags,\'\'))>0 OR LOCATE(?,COALESCE(p.document_code,\'\'))>0)';array_push($args,$query,$query,$query,$query,$query);}$sql.=' ORDER BY o.name,COALESCE(c.sort_order,999),COALESCE(p.document_code,\'\'),p.title,p.id LIMIT 250';$s=Database::connection()->prepare($sql);$s->execute($args);$rows=$s->fetchAll();if(!$manage){foreach($rows as &$row)$row=self::approvedSnapshot($row);unset($row);$canRestricted=Auth::can('procedures.restricted');$rows=array_values(array_filter($rows,static function(array $row)use($query,$type,$category,$canRestricted):bool{if(($row['visibility']??'organization')==='restricted'&&!$canRestricted)return false;if($type!==''&&($row['document_type']??'')!==$type)return false;if($category&&(int)($row['category_id']??0)!==$category)return false;if($query==='')return true;$haystack=implode("\n",[(string)($row['title']??''),(string)($row['body']??''),(string)($row['summary']??''),(string)($row['tags']??''),(string)($row['document_code']??'')]);return mb_stripos($haystack,$query)!==false;}));}return array_map(static fn(array $row):array=>self::withParentTitle($row,$manage),$rows);
 }

 public static function search(string $query,int $agency=0,int $page=1):array
 {
  Auth::requirePermission('procedures.view');
  if($page<1||$page>\App\Core\HubSearch::MAX_PAGE)throw new HttpException(422,'Select a valid search page.');
  $ids=array_map('intval',array_column(self::organizations(),'id'));
  if($agency)$ids=array_values(array_intersect($ids,[$agency]));
  if(!$ids)return [];
  // Match the approved revision, never the unpublished working copy.
  $has='p.approved_revision_number IS NOT NULL';
  $title="CASE WHEN $has THEN r.title ELSE p.title END";
  $body="CASE WHEN $has THEN r.body ELSE p.body END";
  $field=static fn(string $key):string=>"CASE WHEN $has THEN COALESCE(JSON_UNQUOTE(JSON_EXTRACT(r.metadata_json,'$.".$key."')),p.".$key.") ELSE p.".$key." END";
  $code=$field('document_code');$visibility=$field('visibility');
  $sql="SELECT p.id,p.organization_id,$title title,$code detail FROM help_local_procedures p LEFT JOIN document_library_revisions r ON r.document_id=p.id AND r.revision_number=p.approved_revision_number WHERE p.organization_id IN (".implode(',',array_fill(0,count($ids),'?')).") AND (p.status IN ('published','approved') OR (p.status IN ('draft','under_review') AND $has)) AND (p.approved_revision_number IS NULL OR r.document_id IS NOT NULL)";
  if(!Auth::can('procedures.restricted'))$sql.=" AND COALESCE($visibility,'organization')<>'restricted'";
  $fields=[$title,$body,$field('summary'),$field('tags'),$code];
  $sql.=' AND ('.implode(' OR ',array_map(static fn($f)=>"LOCATE(?,COALESCE($f,''))>0",$fields)).') ORDER BY p.id DESC LIMIT 51 OFFSET '.(($page-1)*\App\Core\HubSearch::PAGE_SIZE);
  $q=Database::connection()->prepare($sql);$q->execute([...$ids,...array_fill(0,count($fields),$query)]);$rows=$q->fetchAll();foreach($rows as &$row)$row['url']='procedures/view?id='.(int)$row['id'];return $rows;
 }

 public static function sectionPage(array $types,string $query,int $page,bool $manage=false):array
 {
  Auth::requirePermission('procedures.view');$manage=$manage&&Auth::can('procedures.manage');
  if(!$types||array_diff($types,array_keys(self::TYPES)))throw new HttpException(422,'Select a valid document section.');
  $ids=array_map('intval',array_column(self::organizations(),'id'));$empty=['rows'=>[],'total'=>0,'page'=>1,'pages'=>1];if(!$ids)return $empty;
  $has='p.approved_revision_number IS NOT NULL';
  $field=static fn(string $key):string=>"CASE WHEN $has THEN COALESCE(JSON_UNQUOTE(JSON_EXTRACT(r.metadata_json,'$.".$key."')),p.".$key.") ELSE p.".$key." END";
  $title=$manage?'p.title':"CASE WHEN $has THEN r.title ELSE p.title END";
  $body=$manage?'p.body':"CASE WHEN $has THEN r.body ELSE p.body END";
  $type=$manage?'p.document_type':$field('document_type');$code=$manage?'p.document_code':$field('document_code');
  $where='p.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';$args=$ids;
  $where.=$manage?" AND p.status IN ('draft','under_review','published','approved')":" AND (p.status IN ('published','approved') OR (p.status IN ('draft','under_review') AND $has)) AND (p.approved_revision_number IS NULL OR r.document_id IS NOT NULL)";
  if(!Auth::can('procedures.restricted')){$where.=" AND COALESCE(".$field('visibility').",'organization')<>'restricted'";if($manage)$where.=" AND p.visibility<>'restricted'";}
  $where.=" AND $type IN (".implode(',',array_fill(0,count($types),'?')).')';$args=[...$args,...$types];
  if($query!==''){$where.=" AND (LOCATE(?,$title)>0 OR LOCATE(?,$body)>0 OR LOCATE(?,COALESCE($code,''))>0)";array_push($args,$query,$query,$query);}
  $from=' FROM help_local_procedures p JOIN organizations o ON o.id=p.organization_id LEFT JOIN document_library_revisions r ON r.document_id=p.id AND r.revision_number=p.approved_revision_number WHERE '.$where;
  $pdo=Database::connection();$q=$pdo->prepare('SELECT COUNT(*)'.$from);$q->execute($args);$total=(int)$q->fetchColumn();$pages=max(1,(int)ceil($total/20));$page=max(1,min($page,$pages));$offset=($page-1)*20;
  $revision=$manage?'p.revision':"COALESCE(p.approved_revision_number,p.revision)";$status=$manage?'p.status':"CASE WHEN $has THEN 'approved' ELSE p.status END";
  $q=$pdo->prepare("SELECT p.id,p.organization_id,o.name organization_name,$title title,$code document_code,$type document_type,$status status,$revision revision".$from.' ORDER BY p.id DESC LIMIT 20 OFFSET '.$offset);$q->execute($args);return ['rows'=>$q->fetchAll(),'total'=>$total,'page'=>$page,'pages'=>$pages];
 }
 public static function document(int $id,bool $manage=false,bool $includeParent=true):array
 {
  $s=Database::connection()->prepare('SELECT p.*,o.name organization_name,o.logo_file organization_logo_file,o.report_header_text organization_report_header,c.name category_name,c.code category_code,parent.title parent_title,u.name approver_name FROM help_local_procedures p JOIN organizations o ON o.id=p.organization_id LEFT JOIN document_library_categories c ON c.id=p.category_id LEFT JOIN help_local_procedures parent ON parent.id=p.parent_document_id LEFT JOIN users u ON u.id=p.approved_by WHERE p.id=?');$s->execute([$id]);$row=$s->fetch();if(!$row)throw new HttpException(404,'Document not found.');if(!DocumentChangePolicy::owner((int)$row['organization_id'])&&!DocumentChangePolicy::canReviewDocument($id,(int)$row['organization_id']))throw new HttpException(404,'Document not found.');if($row['status']==='deleted'&&!$manage)throw new HttpException(404,'Document not found.');if($manage&&!empty($row['approved_revision_number'])){$v=Database::connection()->prepare('SELECT metadata_json FROM document_library_revisions WHERE document_id=? AND revision_number=?');$v->execute([$id,$row['approved_revision_number']]);$m=json_decode((string)$v->fetchColumn(),true);if(($m['visibility']??'')==='restricted'&&!Auth::can('procedures.restricted'))throw new HttpException(403,'Restricted document permission is required.');}if(!$manage){$available=in_array($row['status'],['published','approved'],true)||(in_array($row['status'],['draft','under_review'],true)&&!empty($row['approved_revision_number']));if(!$available)throw new HttpException(404,'Document not found.');$row=self::approvedSnapshot($row);}if($row['visibility']==='restricted'&&!Auth::can('procedures.restricted'))throw new HttpException(403,'You do not have permission to view this restricted document.');return $includeParent?self::withParentTitle($row,$manage):array_replace($row,['parent_title'=>null]);
 }
 private static function approvedSnapshot(array $row):array
 {
  $approved=(int)($row['approved_revision_number']??0);if(!$approved)return $row;$pdo=Database::connection();$s=$pdo->prepare('SELECT title,body,metadata_json,created_at FROM document_library_revisions WHERE document_id=? AND revision_number=?');$s->execute([$row['id'],$approved]);$snapshot=$s->fetch();if(!$snapshot)throw new HttpException(409,'The approved document snapshot is unavailable. Contact a Site Administrator.');$metadata=json_decode((string)$snapshot['metadata_json'],true);if(is_array($metadata))foreach(['document_type','category_id','parent_document_id','document_code','hierarchy_style','summary','tags','visibility','approval_authority','effective_date','review_date'] as $key)if(array_key_exists($key,$metadata))$row[$key]=$metadata[$key];$row['category_name']=null;$row['category_code']=null;if(!empty($row['category_id'])){$q=$pdo->prepare('SELECT name,code FROM document_library_categories WHERE id=? AND organization_id=?');$q->execute([$row['category_id'],$row['organization_id']]);if($category=$q->fetch()){$row['category_name']=$category['name'];$row['category_code']=$category['code'];}}$row['parent_title']=null;if(!empty($row['parent_document_id'])){$q=$pdo->prepare('SELECT title FROM help_local_procedures WHERE id=? AND organization_id=?');$q->execute([$row['parent_document_id'],$row['organization_id']]);$row['parent_title']=$q->fetchColumn()?:null;}$row['title']=$snapshot['title'];$row['body']=$snapshot['body'];$row['revision']=$approved;$row['status']='approved';$row['displaying_approved_snapshot']=true;return $row;
 }
 public static function managementVisibilitySql(string $alias):string
 {
  if(!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/D',$alias))throw new \LogicException('Invalid document alias.');
  if(Auth::can('procedures.restricted'))return '1=1';
  return "COALESCE($alias.visibility,'organization')<>'restricted' AND NOT EXISTS (SELECT 1 FROM document_library_revisions restricted_revision WHERE restricted_revision.document_id=$alias.id AND restricted_revision.revision_number=$alias.approved_revision_number AND JSON_UNQUOTE(JSON_EXTRACT(restricted_revision.metadata_json,'$.visibility'))='restricted')";
 }
 private static function withParentTitle(array $row,bool $manage):array
 {
  $row['parent_title']=null;$parent=(int)($row['parent_document_id']??0);
  if($parent&&$parent!==(int)$row['id'])try{$document=self::document($parent,$manage,false);if((int)$document['organization_id']===(int)$row['organization_id'])$row['parent_title']=$document['title'];}catch(HttpException){}
  return $row;
 }
 public static function managementPage(string $query,string $status,string $type,int $page):array
 {
  $ids=array_map('intval',array_column(self::organizations(),'id'));if(!$ids)return ['rows'=>[],'total'=>0,'page'=>1,'pages'=>1];$where='p.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';$args=$ids;$where.=' AND '.self::managementVisibilitySql('p');if($status!==''){$where.=' AND p.status=?';$args[]=$status;}else $where.=" AND p.status<>'deleted'";if($type!==''){$where.=' AND p.document_type=?';$args[]=$type;}if($query!==''){$where.=' AND (LOCATE(?,p.title)>0 OR LOCATE(?,p.body)>0 OR LOCATE(?,COALESCE(p.document_code,\'\'))>0)';array_push($args,$query,$query,$query);}$pdo=Database::connection();$s=$pdo->prepare('SELECT COUNT(*) FROM help_local_procedures p WHERE '.$where);$s->execute($args);$total=(int)$s->fetchColumn();$pages=max(1,(int)ceil($total/25));$page=max(1,min($page,$pages));$offset=($page-1)*25;$s=$pdo->prepare('SELECT p.id,p.title,p.document_code,p.document_type,p.status,p.revision,o.name organization_name FROM help_local_procedures p JOIN organizations o ON o.id=p.organization_id WHERE '.$where.' ORDER BY o.name,p.document_type,COALESCE(p.document_code,\'\'),p.title,p.id LIMIT 25 OFFSET '.$offset);$s->execute($args);return ['rows'=>$s->fetchAll(),'total'=>$total,'page'=>$page,'pages'=>$pages];
 }
}
