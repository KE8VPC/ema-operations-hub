<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures;
use App\Core\Database;

final class AgreementMetadata
{
 public const STATUSES=['pending'=>'Pending execution','active'=>'Active','renewal_due'=>'Renewal due','expired'=>'Expired','terminated'=>'Terminated'];

 public static function forRevision(array $document):?array
 {
  if(($document['document_type']??'')!=='mou')return null;
  $s=Database::connection()->prepare('SELECT a.*,u.name updated_by_name FROM document_library_agreement_revisions a LEFT JOIN users u ON u.id=a.updated_by WHERE a.document_id=? AND a.revision_number<=? ORDER BY a.revision_number DESC LIMIT 1');
  $s->execute([(int)$document['id'],(int)$document['revision']]);
  return $s->fetch()?:null;
 }

 public static function save(array $document,array $data,int $userId):void
 {
  $pdo=Database::connection();$pdo->beginTransaction();try{DocumentChangePolicy::lockWritable($pdo,$document);
  $s=$pdo->prepare('INSERT INTO document_library_agreement_revisions(document_id,revision_number,agreement_status,parties,executed_date,effective_date,expiration_date,renewal_notice_date,auto_renews,termination_date,signatories,external_reference,notes,updated_by,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE agreement_status=VALUES(agreement_status),parties=VALUES(parties),executed_date=VALUES(executed_date),effective_date=VALUES(effective_date),expiration_date=VALUES(expiration_date),renewal_notice_date=VALUES(renewal_notice_date),auto_renews=VALUES(auto_renews),termination_date=VALUES(termination_date),signatories=VALUES(signatories),external_reference=VALUES(external_reference),notes=VALUES(notes),updated_by=VALUES(updated_by),updated_at=NOW()');
  $s->execute([(int)$document['id'],(int)$document['revision'],$data['agreement_status'],$data['parties'],$data['executed_date'],$data['effective_date'],$data['expiration_date'],$data['renewal_notice_date'],$data['auto_renews'],$data['termination_date'],$data['signatories'],$data['external_reference'],$data['notes'],$userId]);$pdo->commit();}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
 }
}
