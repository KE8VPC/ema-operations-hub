<?php
declare(strict_types=1);

define('ROOT_PATH',dirname(__DIR__,2));
require ROOT_PATH.'/app/Updates/Trust.php';
require ROOT_PATH.'/app/Updates/GitHubReleases.php';
require ROOT_PATH.'/app/Updates/Service.php';
require ROOT_PATH.'/app/Core/Migrations.php';

use App\Core\Migrations;
use App\Updates\{GitHubReleases,Service,Trust};

$checks=0;
function expect(bool $ok):void
{
    global $checks;
    if(!$ok)throw new RuntimeException('Release check failed.');
    $checks++;
}
function reject(callable $fn):void
{
    try{$fn();}catch(RuntimeException){expect(true);return;}
    throw new RuntimeException('Unsafe input was accepted.');
}
$repo='KE8VPC/opshub-releases';
$prefix='https://github.com/'.$repo.'/releases/download/';
expect(GitHubReleases::feed($repo,'stable')===$prefix.'stable/latest.json');
expect(GitHubReleases::feed($repo,'preview',2026111503)===$prefix.'preview/from-2026111503.json');
reject(fn()=>GitHubReleases::feed($repo,'../../stable'));
reject(fn()=>GitHubReleases::feed('github.com@evil.example/repo','stable'));
GitHubReleases::requireAsset($prefix.'build-2026111504/release.zip',$repo);
foreach([
    'https://github.com/KE8VPC/other-repo/releases/download/stable/latest.json',
    $prefix.'stable/latest.json?foo=bar',
    $prefix.'stable/%2e%2e/latest.json',
    $prefix.'stable/other.exe',
] as $url)reject(fn()=>GitHubReleases::requireAsset($url,$repo));
$cdn='https://release-assets.githubusercontent.com/github-production-release-asset-2e65be/';
expect(GitHubReleases::redirectHost($cdn.'123-abc?sig=example')==='release-assets.githubusercontent.com');
foreach([
    str_replace('https:','http:',$cdn).'abc',
    str_replace('.com/','.com.evil.example/',$cdn).'abc',
    str_replace('.com/','.com:444/',$cdn).'abc',
    str_replace('://','://user@',$cdn).'abc',
    $cdn.'abc#fragment',
    $cdn."abc\n",
    $cdn.'bad\\url',
] as $url)reject(fn()=>GitHubReleases::redirectHost($url));
$codeOnly=new ReflectionMethod(Service::class,'requireCodeOnly');
$codeOnly->invoke(null,['version'=>Migrations::APP_VERSION,'files'=>[['path'=>'app/Views/example.php']]]);
reject(fn()=>$codeOnly->invoke(null,['version'=>'99.0.0','files'=>[]]));
reject(fn()=>$codeOnly->invoke(null,['version'=>Migrations::APP_VERSION,'files'=>[['path'=>'modules/weather/migrations/999.sql']]]));
if(in_array('--live',$_SERVER['argv'],true)){
    $file=sys_get_temp_dir().'/opshub-public-test-'.bin2hex(random_bytes(12)).'.zip';
    try{
        Trust::downloadGitHub('https://github.com/BurntSushi/ripgrep/releases/download/14.1.1/ripgrep-14.1.1-x86_64-pc-windows-msvc.zip',$file,8*1024*1024,'BurntSushi/ripgrep');
        expect(file_get_contents($file,false,null,0,4)==="PK\x03\x04");
    }finally{if(is_file($file))unlink($file);}
}
echo "$checks GitHub release routing and unattended eligibility checks passed.\n";
