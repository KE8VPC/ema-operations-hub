<?php
declare(strict_types=1);
namespace Modules\Active911Cad;
use App\Core\{Auth,SingleAgencyMode};
final class EventScope
{
 public static function sql(string $alias='e'):array
 {
  if(!preg_match('/^[a-z][a-z0-9_]*$/D',$alias))throw new \InvalidArgumentException('Invalid event alias.');
  $id=SingleAgencyMode::organizationId();if($id<1||!Auth::user())return ['1=0',[]];
  // An unresolved call is local only when its source connection belongs here.
  return ["($alias.organization_id=? OR ($alias.organization_id IS NULL AND EXISTS(SELECT 1 FROM cad_event_sources local_source JOIN cad_provider_connections local_connection ON local_connection.id=local_source.connection_id WHERE local_source.cad_event_id=$alias.id AND local_connection.organization_id=?)))",[$id,$id]];
 }
}
