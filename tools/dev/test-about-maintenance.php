<?php
declare(strict_types=1);
namespace App\Core {
    class Auth {public static bool $signedIn=true;public static function requireLogin():void{if(!self::$signedIn)throw new \RuntimeException('Sign in');}}
    class ModuleRegistry {public static function catalog():array{return [['id'=>'hazmat','name'=>'HazMat','type'=>'module'],['id'=>'weather','name'=>'Weather','type'=>'module'],['id'=>'neris-reporting','name'=>'Incident Reporting','type'=>'module'],['id'=>'gpims','name'=>'GPIMS','type'=>'module'],['id'=>'active911-cad','name'=>'Active911','type'=>'module'],['id'=>'fixture','name'=>'<script>untrusted</script>','description'=>'<b>fixture</b>','type'=>'plugin']];}public static function enabled():array{return ['weather'=>[]];}}
    class View {public static string $html='';public static function e(mixed $value):string{return htmlspecialchars((string)$value,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8');}public static function render(string $name,array $data):void{extract($data);ob_start();require ROOT_PATH.'/app/Views/'.$name.'.php';self::$html=ob_get_clean();}}
}
namespace {
    define('ROOT_PATH',dirname(__DIR__,2));require ROOT_PATH.'/app/Controllers/AboutController.php';$controller=new \App\Controllers\AboutController();$checks=0;
    \App\Core\Auth::$signedIn=false;try{$controller->index();throw new \LogicException('Anonymous access accepted');}catch(\RuntimeException $error){if($error->getMessage()!=='Sign in')throw $error;$checks++;}
    \App\Core\Auth::$signedIn=true;$controller->index();$html=\App\Core\View::$html;
    foreach(['Mike Beam','OpenAI Codex','Future development','cross-install data exchange is not enabled','passwordless passkeys','Signed application updates','EPA List of Lists','online-only PubChem','configured radar','Compact dashboard wallboards','December 6, 2026','WebAuthn 2.2.0 - MIT','Lukas Buchs','Thomas Bleeker','Software license notices','Official submission is not supported','permission-checked stock movements','authorized provider acceptance remains required','filtered links'] as $text){if(!str_contains($html,$text))throw new \RuntimeException('Missing '.$text);$checks++;}
    if(str_contains($html,'Direct NERIS submission is planned'))throw new \RuntimeException('Removed official-submission scope returned');$checks++;
    if(str_contains($html,'license notice is missing')||str_contains($html,'full security audit remains planned')||str_contains($html,'<script>untrusted</script>'))throw new \RuntimeException('Stale, missing or unsafe output');$checks++;
    if(file_get_contents(ROOT_PATH.'/app/Resources/licenses/webauthn-2.2.0.txt')!==file_get_contents(ROOT_PATH.'/app/Libraries/WebAuthn/LICENSE'))throw new \RuntimeException('WebAuthn notice differs from pinned source');$checks++;
    $fixture='<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="/hub/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css"></head><body><main class="container py-4">'.$html.'</main></body></html>';
    if(!is_dir(ROOT_PATH.'/outputs')&&!mkdir(ROOT_PATH.'/outputs',0750,true))throw new \RuntimeException('Cannot create fixture directory');
    if(file_put_contents(ROOT_PATH.'/outputs/about-maintenance-fixture.html',$fixture)===false)throw new \RuntimeException('Cannot write About fixture');
    echo "PASS $checks About login/content/escaping/license checks with actual controller/template; synthetic module inventory, no hosted changes.\n";
}
