<?php
declare(strict_types=1);

namespace App\Core {
    final class Auth {
        public static bool $manage=false;
        public static function requirePermission(string $permission):void {
            if($permission!=='gpims.view')throw new \RuntimeException('Unexpected permission.');
        }
        public static function can(string $permission):bool{return $permission==='gpims.manage'&&self::$manage;}
    }
    final class Request {
        public static array $query=[];
        public static function input(string $key,mixed $default=null):mixed{return self::$query[$key]??$default;}
    }
    final class Url {
        public static function to(string $path):string{return '/opshub/'.$path;}
    }
    final class View {
        public static array $values=[];
        public static function e(string $value):string{return htmlspecialchars($value,ENT_QUOTES,'UTF-8');}
        public static function renderModule(string $module,string $template,array $data):void {
            self::$values=$data;
            extract($data);
            require dirname(__DIR__,2).'/modules/'.$module.'/Views/'.$template.'.php';
        }
    }
}

namespace Plugins\GpimsInventory {
    final class Connection {
        public static function agency():int{return 7;}
        public static function display(int $agency):array {
            if($agency!==7)throw new \RuntimeException('Wrong agency.');
            $items=[];
            for($id=1;$id<=53;$id++){
                $items[]=['id'=>$id,'name'=>'Shelf '.$id,'type'=>'fixed','category'=>'Facility','location'=>'Station 1','status'=>'available','qty'=>'1','unit'=>''];
            }
            $items[]=['id'=>54,'name'=>'Radio','type'=>'asset','category'=>'Communications','location'=>'Apparatus','status'=>'checked_out','qty'=>'1','unit'=>''];
            $items[]=['id'=>55,'name'=>'Future item','type'=>'future_type','category'=>null,'location'=>null,'status'=>null,'qty'=>null,'unit'=>null];
            $items[]=['id'=>56,'name'=>'Portable bench','type'=>'returnable','category'=>'Facility','location'=>'Station 2','status'=>'available','qty'=>'2','unit'=>''];
            return ['items'=>$items,'last_synced_at'=>'2026-11-16 09:30:00','last_error'=>null];
        }
    }
}

namespace {
    use App\Core\{Auth, Request, View};
    use Modules\Gpims\Controllers\InventoryController;

    require dirname(__DIR__,2).'/modules/gpims/src/Controllers/InventoryController.php';
    function render(array $query):string {
        Request::$query=$query;
        ob_start();
        try{(new InventoryController())->index();return (string)ob_get_contents();}
        finally{ob_end_clean();}
    }
    if(in_array('--html',$_SERVER['argv'],true)){
        $css=file_get_contents(dirname(__DIR__,2).'/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css');
        echo '<!doctype html><html lang="en"><meta name="viewport" content="width=device-width,initial-scale=1"><style>'.$css.'</style><main class="container py-3">'.render(['type'=>'fixed','status'=>'available','q'=>'Station 1']).'</main></html>';
        exit;
    }
    $count=0;
    function verify(bool $condition,string $label):void{
        if(!$condition)throw new RuntimeException($label);
        $GLOBALS['count']++;
    }
    $html=render(['type'=>'fixed','status'=>'available','q'=>'Station 1']);
    verify(View::$values['total']===53&&count(View::$values['items'])===50,'Filter all matching fixed items before pagination.');
    verify(str_contains($html,'Fixed inventory')&&str_contains($html,'type=fixed&amp;status=available&amp;page=2'),'Show fixed type and carry active filters forward.');
    verify(!str_contains($html,'GPIMS settings'),'Viewer cannot see management controls.');
    $html=render(['type'=>'fixed','status'=>'available','q'=>'Station 1','page'=>'2']);
    verify(count(View::$values['items'])===3&&str_contains($html,'Page 2 of 2'),'Show remaining filtered items on the second page.');
    $html=render(['q'=>'checked out']);
    verify(View::$values['total']===1&&str_contains($html,'Radio')&&str_contains($html,'Checked out'),'Search human-readable checkout status.');
    $html=render(['type'=>'fixed','status'=>'checked_out']);
    verify(str_contains($html,'No items match these filters.')&&str_contains($html,'Clear'),'Keep active filters and offer a reset for empty results.');
    $html=render(['type'=>'future_type']);
    verify(View::$values['total']===1&&str_contains($html,'Future type')&&str_contains($html,'Unavailable'),'Retain unknown types and unknown statuses without guessing.');
    $html=render(['type'=>['fixed'],'status'=>'invalid']);
    verify(View::$values['total']===56&&View::$values['filters']===[],'Treat malformed or unavailable filters as empty.');
    Auth::$manage=true;
    verify(str_contains(render([]),'GPIMS settings'),'Management link still follows the existing permission.');
    echo "$count GPIMS inventory filter, pagination and display checks passed.\n";
}
