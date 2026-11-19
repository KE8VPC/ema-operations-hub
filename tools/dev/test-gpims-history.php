<?php
declare(strict_types=1);

// Loopback-only disposable MySQL; temporary table and synthetic records only.
namespace App\Core {
    final class Database {
        public static \PDO $pdo;
        public static function connection(): \PDO { return self::$pdo; }
    }
    final class Auth {
        public static array $allowed = ['gpims.view', 'gpims.write'];
        public static function requirePermission(string $permission): void {
            if (!in_array($permission, self::$allowed, true)) throw new \RuntimeException('Denied');
        }
        public static function realUser(): array { return ['id'=>1]; }
    }
    final class Request {
        public static array $query = [];
        public static function input(string $key, mixed $default=null): mixed { return self::$query[$key] ?? $default; }
    }
    final class Url { public static function to(string $path): string { return '/opshub/'.$path; } }
    final class Csrf { public static function field(): string { return '<input type="hidden" name="_csrf" value="fictional">'; } }
    final class View {
        public static array $data;
        public static function e(string $value): string { return htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); }
        public static function renderModule(string $module, string $view, array $data): void {
            self::$data=$data;
            extract($data);
            require dirname(__DIR__,2).'/modules/gpims/Views/activity.php';
        }
    }
}
namespace Plugins\GpimsInventory {
    final class Connection { public static function agency(): int { return 1; } }
}
namespace {
    use App\Core\{Database, Auth, Request, View};
    use Modules\Gpims\{ActionHistory, Movement};
    use Modules\Gpims\Controllers\MovementController;
    $root=dirname(__DIR__,2);
    require $root.'/modules/gpims/src/Movement.php';
    require $root.'/modules/gpims/src/ActionHistory.php';
    require $root.'/modules/gpims/src/Controllers/MovementController.php';
    $pdo=new PDO('mysql:host=127.0.0.1;port=33317;charset=utf8mb4','root','',[
        PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES=>false,
    ]);
    $pdo->exec('CREATE DATABASE IF NOT EXISTS ema_smoke_gpims_history');
    $pdo->exec('USE ema_smoke_gpims_history');
    $migration=glob($root.'/modules/gpims/migrations/*.sql')[0];
    $ddl=explode(';',file_get_contents($migration),2)[0];
    $pdo->exec(str_replace('CREATE TABLE IF NOT EXISTS','CREATE TEMPORARY TABLE',$ddl));
    Database::$pdo=$pdo;
    $insert=$pdo->prepare('INSERT INTO gpims_inventory_actions
        (action_key,organization_id,operator_id,item_id,item_name,operation,request_path,connection_identity,state,transaction_id,created_at)
        VALUES (?,?,?,?,?,?,?,?,?,?,?)');
    for($i=1;$i<=125;$i++) {
        $insert->execute([sprintf('%032x',$i),1,$i%2+1,41,'Synthetic <item> '.$i,
            $i<=110?'restock':'use','items/41/restock','fixture','confirmed',1000+$i,'2026-01-01 12:00:00']);
    }
    $insert->execute([sprintf('%032x',126),2,1,41,'FOREIGN AGENCY','restock','fixture','fixture','confirmed',2000,'2026-01-02 12:00:00']);
    $insert->execute([sprintf('%032x',127),1,1,42,'Own pending','restock','fixture','fixture','pending',null,date('Y-m-d H:i:s')]);
    $insert->execute([sprintf('%032x',128),1,2,42,'Other pending','restock','fixture','fixture','pending',null,date('Y-m-d H:i:s')]);
    $count=0;
    function verify(bool $ok,string $message): void {
        if(!$ok)throw new RuntimeException($message);
        $GLOBALS['count']++;
    }
    function render(array $query): string {
        Request::$query=$query;
        ob_start();
        try {(new MovementController())->activity(); return (string)ob_get_contents();}
        finally {ob_end_clean();}
    }
    $seen=[];
    for($page=1;$page<=3;$page++) {
        $data=ActionHistory::page(1,$page,'confirmed','restock');
        verify($data['total']===110 && $data['pages']===3,'Count must respect both filters and agency.');
        verify(count($data['history'])===($page===3?10:50),'Bounded page size.');
        foreach($data['history'] as $entry) $seen[]=$entry['action_key'];
    }
    verify(count(array_unique($seen))===110,'Tied timestamps do not lose or duplicate rows across pages.');
    verify($seen[0]===sprintf('%032x',110) && end($seen)===sprintf('%032x',1),'Stable descending key tie-breaker.');
    verify(ActionHistory::page(1,PHP_INT_MAX,'confirmed','restock')['page']===3,'Clamp large pages.');
    foreach([0,-1,[], '1 OR 1=1', '999999999999999999999999999'] as $invalid) {
        verify(ActionHistory::page(1,$invalid,[],['restock'])['page']===1,'Invalid page and filter inputs handled.');
    }
    $empty=ActionHistory::page(1,5,'rejected','return');
    verify($empty['total']===0 && $empty['page']===1 && $empty['history']===[],'Empty filtered history.');
    $html=render(['state'=>'confirmed','operation'=>'restock','page'=>'2']);
    verify(str_contains($html,'state=confirmed&amp;operation=restock&amp;page=3'),'Next retains filters and base path.');
    verify(str_contains($html,'state=confirmed&amp;operation=restock&amp;page=1'),'Previous retains filters.');
    verify(!str_contains($html,'FOREIGN AGENCY') && str_contains($html,'Synthetic &lt;item&gt;'),'Agency isolation and escaping.');
    verify(!str_contains($html,'Review undo'),'Old confirmed entries do not regain undo eligibility.');
    $pending=render(['state'=>'pending']);
    verify(substr_count($pending,'Retry same action')===1,'Only the current operator receives a retry control.');
    verify(str_contains(render(['state'=>'rejected']),'No inventory actions match'),'Explain empty filter results.');
    foreach([['gpims.view'],['gpims.write'],[]] as $allowed) {
        Auth::$allowed=$allowed;
        try {render([]);throw new RuntimeException('Permission guard missing');}
        catch(RuntimeException $e){verify($e->getMessage()==='Denied','Both original permissions remain required.');}
    }
    Auth::$allowed=['gpims.view','gpims.write'];
    $html=render(['state'=>'confirmed','operation'=>'restock','page'=>'2']);
    $css=file_get_contents($root.'/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css');
    file_put_contents($root.'/outputs/gpims-history-fixture.html','<!doctype html><html lang="en"><meta name="viewport" content="width=device-width,initial-scale=1"><style>'.$css.'</style><main class="container py-3">'.$html.'</main></html>');
    echo "$count GPIMS history native MySQL, controller and permission checks passed. Synthetic temporary table; no GPIMS requests.\n";
}
