<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);
$home=(string)file_get_contents($root.'/app/Controllers/HomeController.php');
$incidents=(string)file_get_contents($root.'/app/Controllers/IncidentController.php');
$map=(string)file_get_contents($root.'/modules/operational-map/src/MapData.php');
$scope=(string)file_get_contents($root.'/app/Core/AgencyScope.php');
$migration=(string)file_get_contents($root.'/database/migrations/059_operational_query_indexes.sql');
$count=0;
function checkQuery(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
checkQuery(str_contains($home,'SUM(s.is_closed=0)')&&str_contains($home,'critical_count'),'Dashboard incident metrics use SQL aggregation');
checkQuery(str_contains($home,'SELECT COUNT(*) FROM incident_activity'),'Significant event metric uses a database count');
checkQuery(!str_contains($home,'visibleIncidents')&&!str_contains($home,'visibleActivity'),'Dashboard no longer loads rows only to count or trim them');
checkQuery(str_contains($scope,'restrictionSql'),'Restricted-record scope has one server-side SQL policy');
checkQuery(str_contains($incidents,"AND \$restriction")&&!str_contains($incidents,'$incidents = array_values(array_filter'),'Incident list applies restricted scope before retrieval');
checkQuery(str_contains($map,"AgencyScope::incidentSql('i')")&&str_contains($map,"AgencyScope::restrictionSql('i')"),'Map incidents and assessments apply incident access in SQL');
checkQuery(!str_contains($map,"AgencyScope::incidentCan(\$incidentId, 'view')"),'Map datasets avoid per-row incident access queries');
foreach(['incidents_operational_dashboard_idx','activity_significant_recent_idx','eoc_operational_active_idx','user_org_view_capability_idx'] as $index)checkQuery(str_contains($migration,$index),'Migration defines '.$index);
checkQuery(substr_count($migration,'information_schema.STATISTICS')===4,'Every performance index is idempotently guarded');
checkQuery(!preg_match('/PREPARE[^\r\n]*;[ \t]*(?:EXECUTE|DEALLOCATE)/',$migration),'Prepared-statement commands are separated for the application SQL runner');
echo "$count operational-query performance checks passed. Static/local evidence; hosted MySQL timing remains required.\n";
