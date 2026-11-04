<?php
declare(strict_types=1);
namespace App\Core {class Config {public static function get($key,$default=null){return ['app.base_url'=>'https://example.org/hub','app.base_path'=>'/hub'][$key]??$default;}}}
namespace {
    $temp=sys_get_temp_dir().'/opshub-assets-test-'.bin2hex(random_bytes(6));mkdir($temp,0700);mkdir($temp.'/app',0700);define('ROOT_PATH',$temp);require dirname(__DIR__,2).'/app/Core/Url.php';$count=0;
    try{foreach([1,2] as $build){file_put_contents($temp.'/app/release.json',json_encode(['build'=>$build,'version'=>'1.3.57']));
        foreach(['public/assets/app.css'=>'https://example.org/hub/public/assets/app.css?build='.$build,'public/assets/app.css?v=1.3.57'=>'https://example.org/hub/public/assets/app.css?v=1.3.57&build='.$build,'public/assets/icons.svg#map'=>'https://example.org/hub/public/assets/icons.svg?build='.$build.'#map','incidents/view?id=2'=>'https://example.org/hub/incidents/view?id=2'] as $input=>$expected){if(App\Core\Url::to($input)!==$expected)throw new RuntimeException('Asset URL changed incorrectly.');$count++;}}
        unlink($temp.'/app/release.json');if(App\Core\Url::to('public/assets/app.css')!=='https://example.org/hub/public/assets/app.css')throw new RuntimeException('Legacy bootstrap without metadata failed.');$count++;
        echo "PASS $count asset URL build-cache, query/fragment and operational-link checks.\n";
    }finally{if(is_file($temp.'/app/release.json'))unlink($temp.'/app/release.json');rmdir($temp.'/app');rmdir($temp);}
}
