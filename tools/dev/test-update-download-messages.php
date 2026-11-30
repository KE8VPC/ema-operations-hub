<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/app/Updates/Trust.php';
use App\Updates\Trust;
$cases=[
 ['https://github.com/KE8VPC/opshub-releases/releases/download/stable/latest.json',404,'No release feed is published for GitHub · Stable'],
 ['https://github.com/KE8VPC/opshub-releases/releases/download/preview/latest.json',404,'No release feed is published for GitHub · Preview'],
 ['https://github.com/KE8VPC/opshub-releases/releases/download/stable/from-123.json',404,'no compatible upgrade path'],
 ['https://github.com/KE8VPC/opshub-releases/releases/download/build-123/release.zip',404,'release ZIP is unavailable'],
 ['https://example.com/stable/latest.json',404,'Release download failed (HTTP 404)'],
 ['https://github.com/KE8VPC/opshub-releases/releases/download/stable/latest.json',403,'Release download failed (HTTP 403)'],
];
foreach($cases as [$url,$status,$message])if(!str_contains(Trust::downloadError($url,$status),$message))throw new RuntimeException('Incorrect download diagnostic');
$feed=['build'=>2,'base_build'=>1,'expires'=>99,'sequence'=>2,'package_bytes'=>1];
try{Trust::offer($feed,1,100);throw new RuntimeException('Expired feed accepted');}catch(RuntimeException $e){if(!str_contains($e->getMessage(),'publisher must renew'))throw $e;}
echo "7 download/expiration diagnostic checks passed; expired feeds remain rejected.\n";
