<?php
declare(strict_types=1);
namespace App\Core {
    final class Csrf { public static function field(): string { return '<input type="hidden" name="_csrf" value="local-fixture">'; } }
    final class Url { public static function to(string $path): string { return 'http://gis-review.test/'.$path; } }
    final class View { public static function e(mixed $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); } }
    final class Request { public static function input(string $key): mixed { return null; } }
}
namespace {
    define('ROOT_PATH', dirname(__DIR__,3));
    $run=['id'=>1,'source_id'=>1,'display_name'=>'Fictional townships','state'=>'review','primary_label_field'=>'NAME','secondary_label_field'=>null];
    $fields=['NAME','source_id'];
    echo '<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><link rel="stylesheet" href="http://gis-review.test/bootstrap.min.css"></head><body><main class="container py-3">';
    require ROOT_PATH.'/modules/operational-map/Views/gis-review.php';
    echo '</main></body></html>';
}
