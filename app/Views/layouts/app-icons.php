<?php
$fieldIconContext = \App\Core\Request::path() === '/field-assessment';
$iconUrl = static fn(string $name): string => \App\Core\View::e(\App\Core\Url::to('public/assets/icons/'.$name));
?>
<link rel="icon" type="image/png" sizes="32x32" href="<?=$iconUrl('ops-hub-32-v1.png')?>">
<link rel="icon" type="image/png" sizes="16x16" href="<?=$iconUrl('ops-hub-16-v1.png')?>">
<link rel="apple-touch-icon" sizes="180x180" href="<?=$iconUrl('ops-hub-180-v1.png')?>">
<link rel="manifest" href="<?=\App\Core\View::e(\App\Core\Url::to($fieldIconContext?'field-assessment/manifest.webmanifest':'site.webmanifest'))?>">
<meta name="theme-color" content="<?=$fieldIconContext?'#0d6efd':'#083653'?>">
