<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);
$rules=(string)file_get_contents($root.'/.htaccess');
$layout=(string)file_get_contents($root.'/app/Views/layouts/app.php');
$wallboard=(string)file_get_contents($root.'/app/Views/layouts/wallboard.php');
$count=0;
function checkAsset(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
checkAsset(str_contains($rules,'<IfModule mod_deflate.c>')&&str_contains($rules,'AddOutputFilterByType DEFLATE'),'Compression is optional and host-compatible');
checkAsset(str_contains($rules,'<IfModule mod_expires.c>'),'Expires rules are optional when the module is unavailable');
checkAsset(str_contains($rules,'max-age=604800')&&str_contains($rules,'max-age=2592000'),'Text and image cache lifetimes are bounded');
checkAsset(!preg_match('/FilesMatch[^>]*php/i',$rules),'Dynamic PHP responses are outside asset cache rules');
checkAsset(substr_count($layout,'Migrations::APP_VERSION')>=3,'Main layout uses release-aware local stylesheet cache keys');
checkAsset(str_contains($wallboard,"app.css?v='.Migrations::APP_VERSION"),'Wallboard stylesheet uses a release-aware cache key');
checkAsset(str_contains($layout,'rel="preconnect" href="https://cdn.jsdelivr.net"'),'Main layout prepares the Bootstrap CDN connection');
checkAsset(str_contains($rules,'RewriteRule ^(?:app|config|database|docs|modules|plugins|storage|themes|tools|work)'),'Protected application paths remain denied');
echo "$count static-asset delivery checks passed. Static evidence; hosted response-header acceptance remains required.\n";
