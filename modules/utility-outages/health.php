<?php
$tables=(int)\App\Core\Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('utility_agency_settings','utility_provider_cache','utility_county_readings','utility_manual_observations','utility_snapshots','utility_snapshot_links')")->fetchColumn();
$extensions=function_exists('curl_init')&&function_exists('simplexml_load_string')&&function_exists('mb_substr');
return ['status'=>$tables===6&&$extensions?'healthy':'error','message'=>$tables!==6?'Apply the Utility Power Outages module and snapshot migrations.':(!$extensions?'Enable PHP cURL, SimpleXML and mbstring for utility provider checks.':'Agency monitoring uses cached provider readings and separate manual observations.')];
