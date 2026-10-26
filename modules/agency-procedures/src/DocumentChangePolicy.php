<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures;
use App\Core\{Auth,Database,HttpException,Audit};

final class DocumentChangePolicy
{
    public static function memberships():array
    {
        if(\App\Core\SingleAgencyMode::enabled())return \App\Core\AgencyScope::organizationIds();
        if(\App\Core\AgencyWorkspace::ready()&&!\App\Core\AgencyPreview::active())return \App\Core\AgencyScope::organizationIds();
        $q=Database::connection()->prepare('SELECT u.organization_id FROM user_organizations u JOIN organizations o ON o.id=u.organization_id WHERE u.user_id=? AND u.is_active=1 AND o.is_active=1');$q->execute([(int)Auth::user()['id']]);return array_map('intval',$q->fetchAll(\PDO::FETCH_COLUMN));
    }
    public static function owner(int $organizationId):bool{if(\App\Core\SingleAgencyMode::enabled()&&!\App\Core\SingleAgencyMode::allowsOrganization($organizationId))return false;return Auth::isSystemAdmin()?(!\App\Core\SingleAgencyMode::enabled()||$organizationId===\App\Core\SingleAgencyMode::organizationId()):in_array($organizationId,self::memberships(),true);}
    public static function ready():bool
    {
        $pdo=Database::connection();$sql=$pdo->getAttribute(\PDO::ATTR_DRIVER_NAME)==='sqlite'?"SELECT name FROM sqlite_master WHERE type='table' AND name='document_library_change_requests'":"SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='document_library_change_requests'";return (bool)$pdo->query($sql)->fetchColumn();
    }
    public static function latest(int $documentId):?array
    {
        if(!self::ready())return null;$q=Database::connection()->prepare('SELECT * FROM document_library_change_requests WHERE document_id=? ORDER BY id DESC LIMIT 1');$q->execute([$documentId]);return $q->fetch()?:null;
    }
    public static function authorization(array $document):?array
    {
        if(!self::ready())return null;$q=Database::connection()->prepare("SELECT * FROM document_library_change_requests WHERE document_id=? AND base_revision=? AND request_type='revision' AND status='approved' ORDER BY id DESC LIMIT 1");$q->execute([(int)$document['id'],(int)($document['approved_revision_number']??0)]);return $q->fetch()?:null;
    }
    public static function requireWritable(array $document):void
    {
        Auth::requirePermission('procedures.manage');
        if(!self::owner((int)$document['organization_id']))throw new HttpException(403,'Only the owning agency can edit this draft.');
        if(!Auth::can('procedures.restricted')){
            $q=Database::connection()->prepare('SELECT p.id FROM help_local_procedures p WHERE p.id=? AND '.Procedures::managementVisibilitySql('p'));$q->execute([$document['id']]);
            if(!$q->fetchColumn())throw new HttpException(403,'Restricted document permission is required to change this document.');
        }
        if(($document['status']??'')!=='draft')throw new HttpException(409,'Approved documents are locked. Request permission to revise before changing them.');
        if(!empty($document['approved_revision_number'])&&!self::authorization($document))throw new HttpException(409,'This replacement draft needs an approved revision request before it can be edited.');
    }
    public static function lockWritable(\PDO $pdo,array $document):void
    {
        $q=$pdo->prepare('SELECT * FROM help_local_procedures WHERE id=? FOR UPDATE');$q->execute([$document['id']]);$current=$q->fetch();
        if(!$current||(int)$current['revision']!==(int)$document['revision'])throw new HttpException(409,'The document changed. Reload before saving.');self::requireWritable($current);
    }
    private static function external(array $request):bool
    {
        if(\App\Core\SingleAgencyMode::enabled()){
            if(!\App\Core\SingleAgencyMode::allowsOrganization((int)$request['owner_organization_id'])||!Auth::can('procedures.approve'))return false;
            if(Auth::isSystemAdmin())return true; // Preserve the explicit administrator override.
            $actor=(int)Auth::user()['id'];
            return $actor!==(int)($request['requested_by']??0)
                && \App\Core\SingleAgencyMode::allowsUser($actor)
                && self::owner((int)$request['owner_organization_id']);
        }
        if(!Auth::can('procedures.approve'))return false;if(Auth::isSystemAdmin())return !\App\Core\SingleAgencyMode::enabled()||self::owner((int)$request['owner_organization_id']);$ids=self::memberships();return !in_array((int)$request['owner_organization_id'],$ids,true)&&!empty($request['reviewer_organization_id'])&&in_array((int)$request['reviewer_organization_id'],$ids,true);
    }
    public static function canReviewRequest(array $request):bool{return self::external($request);}
    public static function canReviewDocument(int $documentId,int $owner):bool
    {
        if(!self::ready()||!Auth::can('procedures.approve'))return false;
        $q=Database::connection()->prepare("SELECT * FROM document_library_change_requests WHERE document_id=? AND status IN ('pending','approved') ORDER BY id DESC");$q->execute([$documentId]);foreach($q->fetchAll() as $request)if((int)$request['owner_organization_id']===$owner&&self::external($request))return true;return false;
    }
    public static function canApproveRevision(array $document):bool
    {
        if(!Auth::can('procedures.approve'))return false;
        if(empty($document['approved_revision_number']))return self::owner((int)$document['organization_id']);
        if(\App\Core\SingleAgencyMode::enabled()&&!Auth::isSystemAdmin()&&(int)($document['submitted_by']??0)===(int)Auth::user()['id'])return false;
        $request=self::authorization($document);return $request!==null&&self::external($request);
    }
    public static function requireApproval(array $document):void
    {
        if(!self::canApproveRevision($document))throw new HttpException(403,'Another authorized local approver or an administrator must approve the replacement revision after its revision request is approved.');
    }
    public static function completed(array $document):void
    {
        if(empty($document['approved_revision_number']))return;$request=self::authorization($document);if(!$request)throw new HttpException(409,'The revision authorization is unavailable.');
        Database::connection()->prepare("UPDATE document_library_change_requests SET status='completed',completed_at=NOW() WHERE id=? AND status='approved'")->execute([$request['id']]);
    }
    public static function copyRelationships(\PDO $pdo,int $documentId,int $from,int $to):void
    {
        if(!self::ready())return;
        $pdo->prepare('INSERT INTO document_library_relationships(document_id,revision_number,related_document_id,relationship_type,note,created_by,created_at) SELECT document_id,?,related_document_id,relationship_type,note,created_by,NOW() FROM document_library_relationships WHERE document_id=? AND revision_number=?')->execute([$to,$documentId,$from]);
    }
    public static function requests():array
    {
        if(!self::ready())return [];
        $ids=self::memberships();$args=[];$where='1=0';if(Auth::isSystemAdmin())$where='1=1';elseif($ids){$marks=implode(',',array_fill(0,count($ids),'?'));$where='(r.owner_organization_id IN ('.$marks.'))';$args=$ids;if(Auth::can('procedures.approve')){$where.=' OR (r.reviewer_organization_id IN ('.$marks.') AND r.owner_organization_id NOT IN ('.$marks.'))';array_push($args,...$ids,...$ids);}}if(\App\Core\SingleAgencyMode::enabled()){$where='r.owner_organization_id=?';$args=[\App\Core\SingleAgencyMode::organizationId()];}$q=Database::connection()->prepare('SELECT r.*,d.title,d.status document_status,(SELECT metadata_json FROM document_library_revisions s WHERE s.document_id=d.id AND s.revision_number=d.approved_revision_number) approved_metadata,o.name owner_name,reviewer.name reviewer_name,u.name requester_name FROM document_library_change_requests r JOIN help_local_procedures d ON d.id=r.document_id JOIN organizations o ON o.id=r.owner_organization_id LEFT JOIN organizations reviewer ON reviewer.id=r.reviewer_organization_id LEFT JOIN users u ON u.id=r.requested_by WHERE ('.$where.') AND (d.visibility<>\'restricted\' OR ?=1) ORDER BY CASE WHEN r.status=\'pending\' THEN 0 WHEN r.status=\'approved\' THEN 1 ELSE 2 END,r.id DESC LIMIT 100');$args[]=Auth::can('procedures.restricted')?1:0;$q->execute($args);$rows=$q->fetchAll();
        $out=[];foreach($rows as $row){$metadata=json_decode((string)($row['approved_metadata']??''),true);if(($metadata['visibility']??'')==='restricted'&&!Auth::can('procedures.restricted'))continue;if(self::owner((int)$row['owner_organization_id'])||self::external($row)){$out[]=$row;if(count($out)>=100)break;}}return $out;
    }
    public static function request(int $id):array
    {
        $q=Database::connection()->prepare('SELECT * FROM document_library_change_requests WHERE id=?');$q->execute([$id]);$request=$q->fetch();if(!$request||(!self::owner((int)$request['owner_organization_id'])&&!self::external($request)))throw new HttpException(404,'Change request not found.');if(!Auth::can('procedures.restricted')){$v=Database::connection()->prepare('SELECT visibility,(SELECT metadata_json FROM document_library_revisions s WHERE s.document_id=d.id AND s.revision_number=d.approved_revision_number) metadata_json FROM help_local_procedures d WHERE id=?');$v->execute([$request['document_id']]);$d=$v->fetch();$m=json_decode((string)($d['metadata_json']??''),true);if(($d['visibility']??'')==='restricted'||($m['visibility']??'')==='restricted')throw new HttpException(403,'Restricted document permission is required.');}return $request;
    }
    public static function create(array $document,string $type,string $reason,?int $reviewer):int
    {
        Auth::requirePermission('procedures.manage');if(!self::ready())throw new HttpException(409,'Apply document module migration 011 first.');
        if(!self::owner((int)$document['organization_id']))throw new HttpException(403,'Only the owning agency may request this change.');
        if(!in_array($type,['revision','deletion'],true)||mb_strlen(trim($reason))<5||mb_strlen($reason)>1000)throw new HttpException(422,'Choose a request type and explain the change in 5 to 1,000 characters.');
        if(\App\Core\SingleAgencyMode::enabled()&&$reviewer)throw new HttpException(422,'This installation uses local review; outside-agency reviewer assignments are retired.');
        if($reviewer){$q=Database::connection()->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$q->execute([$reviewer]);if(!$q->fetchColumn()||$reviewer===(int)$document['organization_id'])throw new HttpException(422,'Select Site Administrator or another active agency for review.');}
        $pdo=Database::connection();$pdo->beginTransaction();try{
            $q=$pdo->prepare('SELECT * FROM help_local_procedures WHERE id=? FOR UPDATE');$q->execute([$document['id']]);$current=$q->fetch();
            if(!$current||(int)$current['organization_id']!==(int)$document['organization_id'])throw new HttpException(409,'Document changed. Reload it.');
            if(empty($current['approved_revision_number']))throw new HttpException(409,'The approved snapshot must be restored before requesting changes.');$protected=in_array($current['status'],['approved','published'],true)||(!empty($current['approved_revision_number'])&&in_array($current['status'],['draft','under_review'],true));
            if(!$protected||($type==='deletion'&&!in_array($current['status'],['approved','published'],true)))throw new HttpException(409,'Request deletion or revision from the current approved document.');
            $q=$pdo->prepare("SELECT id FROM document_library_change_requests WHERE document_id=? AND status IN ('pending','approved')");$q->execute([$current['id']]);if($q->fetchColumn())throw new HttpException(409,'This document already has an open change request.');
            $pdo->prepare("INSERT INTO document_library_change_requests(document_id,owner_organization_id,reviewer_organization_id,base_revision,request_type,status,reason,requested_by,requested_at) VALUES(?,?,?,?,?,'pending',?,?,NOW())")->execute([$current['id'],$current['organization_id'],$reviewer,(int)($current['approved_revision_number']?:$current['revision']),$type,trim($reason),(int)Auth::user()['id']]);$id=(int)$pdo->lastInsertId();$pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
        Audit::log('document.change_requested','help_local_procedure',(int)$document['id'],['request_id'=>$id,'request_type'=>$type,'reviewer_organization_id'=>$reviewer]);return $id;
    }
    public static function decide(int $id,string $decision,string $note):void
    {
        Auth::requirePermission('procedures.approve');$request=self::request($id);if(!self::external($request))throw new HttpException(403,'Another authorized local approver or an administrator must decide this request.');
        if(!in_array($decision,['approve','reject'],true)||mb_strlen($note)>1000||($decision==='reject'&&mb_strlen(trim($note))<5))throw new HttpException(422,'Choose a decision. A rejection needs a reason of at least five characters.');
        $pdo=Database::connection();$pdo->beginTransaction();try{
            $q=$pdo->prepare('SELECT * FROM help_local_procedures WHERE id=? FOR UPDATE');$q->execute([$request['document_id']]);$document=$q->fetch();if($document&&$document['visibility']==='restricted'&&!Auth::can('procedures.restricted'))throw new HttpException(403,'Restricted document permission is required.');$q=$pdo->prepare('SELECT * FROM document_library_change_requests WHERE id=? FOR UPDATE');$q->execute([$id]);$request=$q->fetch();
            if($document&&!empty($document['approved_revision_number'])){ $v=$pdo->prepare('SELECT metadata_json FROM document_library_revisions WHERE document_id=? AND revision_number=?');$v->execute([$document['id'],$document['approved_revision_number']]);$m=json_decode((string)$v->fetchColumn(),true);if(($m['visibility']??'')==='restricted'&&!Auth::can('procedures.restricted'))throw new HttpException(403,'Restricted document permission is required.');}if(!$document||!$request||$request['status']!=='pending'||!self::external($request))throw new HttpException(409,'This request changed or was already decided.');
            if($decision==='reject')$status='rejected';else{
                if((int)($document['approved_revision_number']?:$document['revision'])!==(int)$request['base_revision'])throw new HttpException(409,'The approved revision changed. A new request is required.');
                if($request['request_type']==='deletion'){
                    if(!in_array($document['status'],['approved','published'],true))throw new HttpException(409,'The document is no longer in the approved state.');
                    $pdo->prepare("UPDATE help_local_procedures SET status='deleted',updated_by=?,updated_at=NOW() WHERE id=?")->execute([Auth::user()['id'],$document['id']]);$status='completed';$target='deleted';
                }else{
                    if(!in_array($document['status'],['approved','published','draft','under_review'],true))throw new HttpException(409,'The document is no longer available for revision.');
                    if(in_array($document['status'],['approved','published'],true)){
                        $next=(int)$document['revision']+1;$q=$pdo->prepare('INSERT INTO document_library_revisions(document_id,revision_number,title,body,metadata_json,change_note,created_by,created_at) SELECT document_id,?,title,body,metadata_json,?,?,NOW() FROM document_library_revisions WHERE document_id=? AND revision_number=?');$q->execute([$next,$request['reason'],Auth::user()['id'],$document['id'],$request['base_revision']]);if($q->rowCount()!==1)throw new HttpException(409,'The approved snapshot is unavailable.');self::copyRelationships($pdo,(int)$document['id'],(int)$request['base_revision'],$next);
                        $pdo->prepare("UPDATE help_local_procedures SET revision=?,status='draft',submitted_by=NULL,submitted_at=NULL,updated_by=?,updated_at=NOW() WHERE id=?")->execute([$next,Auth::user()['id'],$document['id']]);
                    }else $pdo->prepare("UPDATE help_local_procedures SET status='draft',submitted_by=NULL,submitted_at=NULL,updated_by=?,updated_at=NOW() WHERE id=?")->execute([Auth::user()['id'],$document['id']]);
                    $status='approved';$target='draft';
                }
                $pdo->prepare('INSERT INTO document_library_workflow_events(document_id,revision_number,from_status,to_status,reason,acted_by,created_at) VALUES(?,?,?,?,?,?,NOW())')->execute([$document['id'],$next??$document['revision'],$document['status'],$target,$request['reason'],Auth::user()['id']]);
            }
            $pdo->prepare('UPDATE document_library_change_requests SET status=?,reviewed_by=?,reviewed_organization_id=?,review_note=?,reviewed_at=NOW(),completed_at=? WHERE id=?')->execute([$status,Auth::user()['id'],Auth::isSystemAdmin()?null:(\App\Core\SingleAgencyMode::enabled()?(int)$request['owner_organization_id']:$request['reviewer_organization_id']),trim($note)?:null,$status==='completed'?date('Y-m-d H:i:s'):null,$id]);$pdo->commit();
        }catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
        Audit::log('document.change_request_decided','help_local_procedure',(int)$request['document_id'],['request_id'=>$id,'decision'=>$decision,'request_type'=>$request['request_type'],'review_note'=>$note]);
    }
    public static function cancel(int $id):void
    {
        $request=self::request($id);if(!Auth::can('procedures.manage')||!self::owner((int)$request['owner_organization_id']))throw new HttpException(403,'Only an authorized member of the owning agency may cancel its request.');
        $q=Database::connection()->prepare("UPDATE document_library_change_requests SET status='cancelled',completed_at=NOW() WHERE id=? AND status='pending'");$q->execute([$id]);if($q->rowCount()!==1)throw new HttpException(409,'Only a pending request can be cancelled.');Audit::log('document.change_request_cancelled','help_local_procedure',(int)$request['document_id'],['request_id'=>$id]);
    }
}
