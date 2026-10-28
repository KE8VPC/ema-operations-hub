<?php
declare(strict_types=1);
namespace App\Core;

final class View
{
    public static function render(string $view, array $data = [], string $layout = 'app'): void
    {
        $viewFile = self::viewFile(ROOT_PATH . '/app/Views', $view);
        $layoutFile = self::viewFile(ROOT_PATH . '/app/Views/layouts', $layout);
        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();
        require $layoutFile;
    }
    public static function renderModule(string $moduleId,string $view,array $data=[],string $layout='app'):void
    {
        $file=self::moduleViewFile($moduleId,$view);
        $layoutFile=self::viewFile(ROOT_PATH.'/app/Views/layouts',$layout);
        extract($data,EXTR_SKIP);ob_start();require $file;$content=ob_get_clean();require $layoutFile;
    }
    public static function renderModulePartial(string $moduleId,string $view,array $data=[]):void
    {
        $file=self::moduleViewFile($moduleId,$view);
        extract($data,EXTR_SKIP);require $file;
    }
    private static function moduleViewFile(string $moduleId,string $view):string
    {
        $module=ModuleRegistry::get($moduleId);if(!$module||!$module['enabled'])throw new HttpException(404,'Module view is unavailable.');
        return self::viewFile($module['path'].'/Views',$view);
    }
    private static function viewFile(string $directory, string $view): string
    {
        if (!preg_match('~\A[a-zA-Z0-9_-]+(?:/[a-zA-Z0-9_-]+)*\z~', $view)) {
            throw new HttpException(400, 'Invalid view path.');
        }
        $root = realpath($directory);
        $file = realpath($directory . '/' . $view . '.php');
        if (!$root || !$file || !is_file($file)
            || !str_starts_with(str_replace('\\', '/', $file), str_replace('\\', '/', $root) . '/')) {
            throw new HttpException(404, 'View was not found.');
        }
        return $file;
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
