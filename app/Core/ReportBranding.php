<?php
declare(strict_types=1);
namespace App\Core;
final class ReportBranding
{
 public static function fromData(array $data):array
 {
  $id=0;
  foreach(['incident','activation','assessment','snapshot','workspace','report'] as $key){$row=$data[$key]??null;if(is_array($row)&&(!empty($row['organization_id'])||!empty($row['owner_organization_id']))){$id=(int)($row['organization_id']??$row['owner_organization_id']);break;}}
  if(!$id&&isset($data['rows'])&&is_array($data['rows'])){$ids=array_unique(array_filter(array_column($data['rows'],'organization_id')));if(count($ids)===1)$id=(int)reset($ids);}
  if(!$id)return [];$q=Database::connection()->prepare('SELECT report_header_text,report_footer_text FROM organizations WHERE id=?');$q->execute([$id]);return $q->fetch()?:[];
 }
}
