<?php
declare(strict_types=1);
namespace App\Core;
final class EventBus
{
 public static function publish(string $type,string $entityType,?int $entityId,?int $organizationId,array $payload=[],string $sensitivity='internal'):int
 {
  $uuid=self::uuid();$stmt=Database::connection()->prepare('INSERT INTO event_outbox(event_uuid,event_type,organization_id,entity_type,entity_id,sensitivity,payload,occurred_at,created_at) VALUES(?,?,?,?,?,?,?,NOW(),NOW())');$stmt->execute([$uuid,$type,$organizationId,$entityType,$entityId,$sensitivity,json_encode($payload,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)]);return (int)Database::connection()->lastInsertId();
 }
 private static function uuid():string{$d=random_bytes(16);$d[6]=chr((ord($d[6])&0x0f)|0x40);$d[8]=chr((ord($d[8])&0x3f)|0x80);return vsprintf('%s%s-%s-%s-%s-%s%s%s',str_split(bin2hex($d),4));}
}
