<?php
declare(strict_types=1);
$root=dirname(__DIR__,2);
$auth=(string)file_get_contents($root.'/app/Core/Auth.php');
$migrator=(string)file_get_contents($root.'/app/Core/ModuleMigrator.php');
$scope=(string)file_get_contents($root.'/app/Core/AgencyScope.php');
$sessions=(string)file_get_contents($root.'/app/Core/SessionRegistry.php');
$count=0;
function checkAuth(bool $ok,string $label):void{global $count;if(!$ok)throw new RuntimeException($label);++$count;echo "PASS $label\n";}
checkAuth(str_contains($auth,'private static ?array $permissions=null'),'Permission cache is request-local static state');
checkAuth(str_contains($auth,'SELECT DISTINCT p.slug'),'Permissions load in one set query');
checkAuth(str_contains($auth,'array_fill_keys($stmt->fetchAll(\\PDO::FETCH_COLUMN),true)'),'Permission membership uses an in-memory key set');
checkAuth(!str_contains($auth,'p.slug=?'),'Individual permission checks no longer query MySQL');
checkAuth(str_contains($auth,'private static array $systemAdmin=[]'),'System Administrator decisions are cached per user for the request');
checkAuth(substr_count($auth,'self::$permissions=null')>=2&&substr_count($auth,'self::$systemAdmin=[]')>=2,'Login-state refresh and logout clear authorization caches');
checkAuth(str_contains($migrator,'SELECT module_id,migration,checksum FROM module_migrations'),'Module migration ledger loads for all modules in one query');
checkAuth(str_contains($migrator,'private static array $pendingCache=[]'),'Module pending results are reused within the request');
checkAuth(str_contains($migrator,"hash_equals(\$checksum,hash_file('sha256'"),'Applied migration checksums remain enforced');
checkAuth(str_contains($scope,'private static array $organizationCache = []')&&str_contains($scope,"\$cacheKey = \$userId . ':' . \$capability"),'Organization capability scopes are reused within the request');
checkAuth(str_contains($scope,'private static array $incidentAccessCache = []'),'Repeated access checks for one incident are reused within the request');
checkAuth(str_contains($sessions,'inactive_seconds')&&str_contains($sessions,">= 60"),'Session activity writes are throttled to one-minute intervals');
checkAuth(str_contains($sessions,'if (!$row || $row[\'revoked_at\']) return false')&&str_contains($sessions,'is_expired'),'Revocation and inactivity remain checked on every authenticated request');
echo "$count authorization performance checks passed. Static evidence; hosted timing remains required.\n";
