<?php
namespace App\Core {
 class Csrf {public static function field(){return '<input type="hidden" name="_csrf" value="fixture">';}}
 class View {public static function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}}
 class Url {public static function to($v){return 'http://gis-review.test/'.$v;}}
 class Request {public static function input($key){return null;}}
}
namespace {
define('ROOT_PATH',dirname(__DIR__,2));
$run=['id'=>2,'source_id'=>1,'display_name'=>'Township boundaries','state'=>'approved','primary_label_field'=>'NAME','secondary_label_field'=>null];$fields=['NAME','source_id'];
echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></head><body class="p-3">';
require dirname(__DIR__,2).'/modules/operational-map/Views/gis-review.php';
echo '</body></html>';
}
