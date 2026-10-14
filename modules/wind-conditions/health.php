<?php
$n=(int)\App\Core\Database::connection()->query("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN('wind_stations','wind_agency_stations','wind_readings','wind_forecasts')")->fetchColumn();
return ['status'=>$n===4&&function_exists('curl_init')&&function_exists('mb_substr')?'healthy':'error','message'=>$n!==4?'Apply the Wind and conditions module migration.':'Agency station observations, manual readings and separate forecasts; PHP cURL and mbstring required.'];
