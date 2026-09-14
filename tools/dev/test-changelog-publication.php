<?php
declare(strict_types=1);
// Local disposable test server only. Temporary table shadows the fixture table.
require __DIR__.'/../../app/Core/Database.php';
$pdo=new PDO('mysql:host=127.0.0.1;port=33317;dbname=ema_smoke_ny_a;charset=utf8mb4','root','',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
$definition=$pdo->query('SHOW CREATE TABLE changelog_releases')->fetch(PDO::FETCH_NUM)[1];
$definition=preg_replace('/^CREATE TABLE/', 'CREATE TEMPORARY TABLE', $definition);
$definition=preg_replace('/^\s*CONSTRAINT[^\n]+\n/m', '', $definition);
$definition=preg_replace('/,\n\)/', "\n)", $definition);
$pdo->exec($definition);
$pdo->exec("INSERT INTO changelog_releases(version,title,status,is_public,is_pinned,release_date,created_at,updated_at) VALUES ('1.3.19','Preserve this title','ready_for_testing',0,1,'2026-08-30',NOW(),NOW()),('custom-history','Custom','planned',0,0,NULL,NOW(),NOW())");
$sql=file_get_contents(__DIR__.'/../../database/migrations/052_publish_existing_changelogs.sql');
App\Core\Database::executeScript($pdo,$sql);
App\Core\Database::executeScript($pdo,$sql);
function check(bool $ok,string $label):void { if(!$ok)throw new RuntimeException($label);echo "PASS $label\n"; }
check((int)$pdo->query("SELECT COUNT(*) FROM changelog_releases WHERE status<>'released' OR is_public<>1")->fetchColumn()===0,'Existing and custom entries published');
check((int)$pdo->query('SELECT COUNT(*) FROM changelog_releases')->fetchColumn()===3,'Retry does not duplicate entries');
$row=$pdo->query("SELECT * FROM changelog_releases WHERE version='1.3.19'")->fetch();
check($row['title']==='Preserve this title'&&$row['release_date']==='2026-08-30'&&(int)$row['is_pinned']===1,'Historical metadata preserved');
check($pdo->query("SELECT release_date FROM changelog_releases WHERE version='custom-history'")->fetchColumn()===null,'Unknown historical date remains unknown');
// Exercise the exact post-module installer statement against late-seeded entries.
$source=file_get_contents(__DIR__.'/../../app/Controllers/InstallerController.php');
preg_match('/\$pdo->exec\("(UPDATE changelog_releases[^"\n]+)"\);/',$source,$match);
check(isset($match[1]),'Installer publication statement found');
$pdo->exec("INSERT INTO changelog_releases(version,title,status,is_public,created_at,updated_at) VALUES ('procedures-0.1.1-alpha','Procedures','released',0,NOW(),NOW()),('damage-assessment-2.2.1-beta','Damage','released',0,NOW(),NOW()),('future-unapproved','Future','in_development',0,NOW(),NOW())");
$pdo->exec($match[1]);
check((int)$pdo->query("SELECT COUNT(*) FROM changelog_releases WHERE version IN ('procedures-0.1.1-alpha','damage-assessment-2.2.1-beta') AND status='released' AND is_public=1")->fetchColumn()===2,'Late module entries published');
check((int)$pdo->query("SELECT COUNT(*) FROM changelog_releases WHERE version='future-unapproved' AND status='in_development' AND is_public=0")->fetchColumn()===1,'Future release remains private');
$next=file_get_contents(__DIR__.'/../../database/migrations/053_changelog_without_pins.sql');
App\Core\Database::executeScript($pdo,$next);
App\Core\Database::executeScript($pdo,$next);
check((int)$pdo->query("SELECT COUNT(*) FROM changelog_releases WHERE version='1.3.40' AND status='ready_for_testing' AND is_public=0")->fetchColumn()===1,'053 creates one private testing entry and supports retry');
