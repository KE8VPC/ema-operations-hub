<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

final class RouteResolver
{
 public function resolve(\PDO $pdo,int $connectionId,array $parsed,array $context=[]):array
 {
  $q=$pdo->prepare('SELECT id,organization_id,connection_name FROM cad_provider_connections WHERE id=?');$q->execute([$connectionId]);$connection=$q->fetch();if(!$connection)throw new \InvalidArgumentException('Select a valid fictional connection.');
  $values=['agency'=>$this->value($context['agency']??$parsed['external_agency_key']??null),'pagegroup'=>$this->value($context['pagegroup']??null),'unit'=>$this->value($context['unit']??$parsed['unit_text']??null),'cad_code'=>$this->value($context['cad_code']??$parsed['event_type']??null)];
  $q=$pdo->prepare("SELECT * FROM cad_connection_routes WHERE connection_id=? AND is_active=1 AND match_kind<>'fallback' ORDER BY priority,id");$q->execute([$connectionId]);
  foreach($q->fetchAll() as $route){$candidate=$values[$route['match_kind']]??null;if($candidate!==null&&mb_strtolower($candidate)===mb_strtolower(trim((string)$route['match_value'])))return $this->result((int)$route['organization_id'],'explicit_rule','Matched '.str_replace('_',' ',$route['match_kind']).' “'.$candidate.'”.',(int)$route['id'],null,$values);}
  foreach(['agency','pagegroup','unit'] as $kind){$candidate=$values[$kind];if($candidate===null)continue;$types=$kind==='agency'?['agency']:($kind==='pagegroup'?['pagegroup','team']:['unit','team']);$marks=implode(',',array_fill(0,count($types),'?'));$q=$pdo->prepare("SELECT id,organization_id,display_name FROM cad_connection_members WHERE connection_id=? AND is_active=1 AND member_type IN ($marks) AND LOWER(external_key)=LOWER(?) AND organization_id IS NOT NULL ORDER BY id LIMIT 1");$q->execute([$connectionId,...$types,$candidate]);$member=$q->fetch();if($member)return $this->result((int)$member['organization_id'],'member_default','Matched catalog member “'.$member['display_name'].'”.',null,(int)$member['id'],$values);}
  if($connection['organization_id'])return $this->result((int)$connection['organization_id'],'connection_default','Used the connection owning organization.',null,null,$values);
  $q=$pdo->prepare("SELECT * FROM cad_connection_routes WHERE connection_id=? AND is_active=1 AND match_kind='fallback' ORDER BY priority,id LIMIT 1");$q->execute([$connectionId]);$fallback=$q->fetch();if($fallback)return $this->result((int)$fallback['organization_id'],'explicit_rule','No specific match; used the configured fallback.',(int)$fallback['id'],null,$values);
  return $this->result(null,'unmatched','No explicit rule, member default, connection default, or fallback matched.',null,null,$values);
 }
 private function value(mixed $value):?string{$value=trim((string)$value);return $value===''?null:mb_substr($value,0,190);}
 private function result(?int $organization,string $type,string $explanation,?int $route,?int $member,array $context):array{return ['organization_id'=>$organization,'resolution_type'=>$type,'explanation'=>$explanation,'matched_route_id'=>$route,'matched_member_id'=>$member,'context'=>$context];}
}
