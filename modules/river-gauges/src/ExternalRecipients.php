<?php
declare(strict_types=1);
namespace Modules\RiverGauges;
use App\Core\{Database,HttpException};
final class ExternalRecipients
{
 public static function parse(string $raw):array
 {
  if(strlen($raw)>5000)throw new HttpException(422,'Enter up to 20 outside email addresses.');
  $emails=[];
  foreach(preg_split('/[\r\n,;]+/',$raw) as $value){$value=strtolower(trim($value));if($value==='')continue;
   if(strlen($value)>190||filter_var($value,FILTER_VALIDATE_EMAIL)===false)throw new HttpException(422,'Check the outside email addresses. Enter one email address per line, without names.');$emails[$value]=$value;
  }
  if(count($emails)>20)throw new HttpException(422,'Each alert level can have up to 20 outside email addresses.');
  $pdo=Database::connection();$q=$pdo->prepare('SELECT 1 FROM users WHERE email=? LIMIT 1');
  foreach($emails as $email){$q->execute([$email]);if($q->fetchColumn())throw new HttpException(422,'Outside recipients must not have an OPSHUB account. Account holders should use River gauge alerts in their notification preferences.');}
  return array_values($emails);
 }
 public static function forRule(int $rule):array
 {
  $q=Database::connection()->prepare('SELECT email FROM river_gauge_alert_recipients WHERE rule_id=? ORDER BY email');$q->execute([$rule]);return $q->fetchAll(\PDO::FETCH_COLUMN);
 }
 public static function save(int $rule,array $emails):void
 {
  $pdo=Database::connection();$pdo->prepare('DELETE FROM river_gauge_alert_recipients WHERE rule_id=?')->execute([$rule]);$q=$pdo->prepare('INSERT INTO river_gauge_alert_recipients(rule_id,email) VALUES(?,?)');foreach($emails as $email)$q->execute([$rule,$email]);
 }
}
