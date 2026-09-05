<?php
declare(strict_types=1);
namespace App\Core;

final class View
{
    public static function render(string $view, array $data = [], string $layout = 'app'): void
    {
        extract($data, EXTR_SKIP);
        ob_start();
        require ROOT_PATH . '/app/Views/' . $view . '.php';
        $content = ob_get_clean();
        require ROOT_PATH . '/app/Views/layouts/' . $layout . '.php';
    }
    public static function renderModule(string $moduleId,string $view,array $data=[],string $layout='app'):void
    {
        $module=ModuleRegistry::get($moduleId);if(!$module||!$module['enabled'])throw new HttpException(404,'Module view is unavailable.');
        $relative=trim(str_replace('\\','/',$view),'/');if($relative===''||str_contains($relative,'..'))throw new HttpException(400,'Invalid module view.');
        $file=$module['path'].'/Views/'.$relative.'.php';$root=realpath($module['path'].'/Views');$parent=realpath(dirname($file));if(!$root||!$parent||!str_starts_with(str_replace('\\','/',$parent).'/',str_replace('\\','/',$root).'/')||!is_file($file))throw new HttpException(404,'Module view was not found.');
        extract($data,EXTR_SKIP);ob_start();require $file;$content=ob_get_clean();require ROOT_PATH.'/app/Views/layouts/'.$layout.'.php';
    }
    public static function renderModulePartial(string $moduleId,string $view,array $data=[]):void
    {
        $module=ModuleRegistry::get($moduleId);if(!$module||!$module['enabled'])throw new HttpException(404,'Module view is unavailable.');
        $relative=trim(str_replace('\\','/',$view),'/');if($relative===''||str_contains($relative,'..'))throw new HttpException(400,'Invalid module view.');
        $file=$module['path'].'/Views/'.$relative.'.php';$root=realpath($module['path'].'/Views');$parent=realpath(dirname($file));if(!$root||!$parent||!str_starts_with(str_replace('\\','/',$parent).'/',str_replace('\\','/',$root).'/')||!is_file($file))throw new HttpException(404,'Module view was not found.');
        extract($data,EXTR_SKIP);require $file;
    }
    public static function e(mixed $value): string { return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
    public static function incidentLabel(string $number,string $name,?string $openedAt=null):string
    {
        $name=trim($name);
        if(preg_match('/^PAGER-(\d{8})-(\d{6})-[A-F0-9]{6}$/i',$number,$parts)){
            $date=\DateTimeImmutable::createFromFormat('!Ymd-His',$parts[1].'-'.$parts[2]);
            $agency=preg_replace('/\s+(?:Pager Dispatch|Pager Alert)$/i','',$name)??$name;
            if(str_starts_with($agency,'Pager alert - '))$agency=trim(substr($agency,14));
            return 'Audio Page - '.($date?$date->format('n/j/Y'):'Unknown date').' · '.($agency!==''?$agency:'Agency not identified');
        }
        $date=$openedAt?strtotime($openedAt):false;
        return $name.($date?' · '.date('n/j/Y',$date):'');
    }
    public static function dateTime(?string $value,bool $includeTime=true):string
    {
        if(!$value)return '—';$timestamp=strtotime($value);if($timestamp===false)return (string)$value;
        return date($includeTime?'n/j/Y g:i A':'n/j/Y',$timestamp);
    }
}
