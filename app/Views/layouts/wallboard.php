<?php
use App\Core\Config;
use App\Core\Migrations;
use App\Core\Url;
use App\Core\View;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="color-scheme" content="dark">
    <title>Situational Awareness · <?=View::e(Config::get('app.name'))?></title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="<?=View::e(Url::to('public/assets/app.css?v='.Migrations::APP_VERSION))?>" rel="stylesheet">
<?php require __DIR__.'/app-icons.php'; ?></head>
<body class="m-0 bg-dark">
<?=$content?>
</body>
</html>
