<?php
declare(strict_types=1);
namespace Modules\HelpCenter\Controllers;
use App\Core\Auth;
use App\Core\Request;
use App\Core\View;
final class HelpController
{
    public function index(): void
    {
        $this->render(false);
    }

    public function report(): void
    {
        Auth::requirePermission('help-center.print');
        $this->render(true);
    }

    private function render(bool $print): void
    {
        Auth::requirePermission('help-center.view');
        $input = Request::input('q', '');
        $query = is_string($input) ? mb_substr(trim($input), 0, 200) : '';
        $sectionInput = Request::input('section', 'operations');
        $section = is_string($sectionInput) && in_array($sectionInput, ['all','operations','integration'], true) ? $sectionInput : 'operations';
        $sections = ['operations'=>'Using the Hub', 'integration'=>'Creating modules and plugins'];
        $guides = array_merge(require dirname(__DIR__, 2).'/guides.php', require dirname(__DIR__, 2).'/integration-guides.php');
        $retiredGuides=['Active911 shared dispatch routing','Active911 call intake: agency setup and review','Site Default Agency workspace','Agency workspaces, member roles and administrator assistance','Agency module availability: turn off modules your agency does not use','Site Administrator: temporarily view an agency user account','Correct the owning agency of an incident','Transfer records from an incorrect agency','Organizations, capabilities, and sharing relationships','Agency maps: ownership and sharing','Site Administrator agency-map recovery','Search OPSHUB','Users, roles, and agency memberships','Agency Administration','Site and agency data backups','Configuration backup and preconfigured fresh installation'];
        $guides=array_merge(array_values(array_filter($guides,static fn(array $guide):bool=>!in_array($guide['title'],$retiredGuides,true))),require dirname(__DIR__,2).'/single-agency-guides.php');
        $enabled=\App\Core\ModuleRegistry::available();
        $available = array_values(array_filter($guides, static fn(array $guide):bool => \Modules\HelpCenter\GuideVisibility::available($guide,$enabled)));
        $matches = static function(array $guide) use ($query): bool {
            $examples = array_map(static fn(array $example):string => ($example['title'] ?? '').' '.($example['content'] ?? ''), $guide['examples'] ?? []);
            return $query === '' || mb_stripos($guide['title'].' '.implode(' ', $guide['steps']).' '.implode(' ', $examples), $query) !== false;
        };
        $sectionCounts = $matchingCounts = array_fill_keys(array_keys($sections), 0);
        foreach($available as $guide){$key=$guide['section']??'operations';if(isset($sectionCounts[$key])){$sectionCounts[$key]++;if($matches($guide))$matchingCounts[$key]++;}}
        $guides = array_values(array_filter($available, static fn(array $guide):bool => ($section === 'all' || ($guide['section'] ?? 'operations') === $section) && $matches($guide)));
        View::renderModule('help-center', $print ? 'report' : 'index', compact('guides', 'query', 'section', 'sections', 'sectionCounts', 'matchingCounts'), $print ? 'print' : 'app');
    }
}
