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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="<?=View::e(Url::to('public/assets/app.css?v='.Migrations::APP_VERSION))?>" rel="stylesheet">
<?php require __DIR__.'/app-icons.php'; ?></head>
<body class="m-0 bg-dark">
<?=$content?>
</body>
</html>
