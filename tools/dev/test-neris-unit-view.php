<?php
declare(strict_types=1);

namespace App\Core {
    final class ModuleRegistry {public static function get(string $id):?array{return $id==='neris-reporting'?['enabled'=>true,'path'=>ROOT_PATH.'/modules/neris-reporting']:null;}}
    final class Auth { public static function can(string $permission): bool { return true; } }
    final class Csrf { public static function field(): string { return '<input name="_csrf" value="fixture" type="hidden">'; } }
    final class Url { public static function to(string $path): string { return '/EOCHUB/'.$path; } }
    final class Config { public static function get(string $key, mixed $default=null): mixed { return $default; } }
}
namespace {
    define('ROOT_PATH',dirname(__DIR__,2));
    foreach(['View','NerisAgencyReports','NerisIncidentTypes','NerisResponseDetails'] as $class) require ROOT_PATH.'/app/Core/'.$class.'.php';
    set_error_handler(static function(int $severity,string $message,string $file,int $line):never { throw new ErrorException($message,0,$severity,$file,$line); });
    $checks=0;
    function check(bool $ok,string $message):void { global $checks; if(!$ok)throw new RuntimeException($message);$checks++; }
    function renderUnit(array $unitData):string {
        $incident=['id'=>125,'incident_number'=>'TEST-125','name'=>'Fictional unit view test'];
        $agency=['id'=>1,'name'=>'Test agency','can_edit'=>true];
        $report=null;$unit=['id'=>1,'revision'=>2];$cadSuggestions=[];$cadPrefill=null;
        ob_start();
        // Use the production renderer, including its EXTR_SKIP behavior.
        App\Core\View::render('neris/unit',compact('incident','agency','report','unit','unitData','cadSuggestions','cadPrefill'),'embed');
        return ob_get_clean();
    }
    $fixture=['timezone'=>'UTC','unit'=>['reported_unit_id'=>'001','staffing'=>0,'unable_to_dispatch'=>false,'response_mode'=>'NON_EMERGENT','dispatch'=>'2026-10-07T12:00'],'agency_confirmed'=>true,'assigned_task'=>'Patient care','unit_notes'=>'Saved <unit> notes','action_status'=>'taken','actions'=>['PROVIDE_SERVICES||ASSIST_UNINJURED_PERSON'],'no_action_reason'=>null];
    $html=renderUnit($fixture);
    check(str_contains($html,'name="units[0][reported_unit_id]" maxlength="255" value="001"'),'Saved unit identity must survive production rendering.');
    check(str_contains($html,'name="units[0][staffing]" maxlength="3" value="0"'),'Zero staffing must be displayed.');
    check(str_contains($html,'value="UTC" selected'),'Saved timezone must be selected.');
    check(str_contains($html,'value="2026-10-07T12:00"'),'Saved unit dispatch time must be displayed.');
    check(str_contains($html,'value="Patient care"'),'Saved assigned task must be displayed.');
    check(str_contains($html,'Saved &lt;unit&gt; notes'),'Saved unit notes must be escaped and displayed.');
    check(str_contains($html,'name="response_actions[]" value="PROVIDE_SERVICES||ASSIST_UNINJURED_PERSON"'),'Saved unit actions must be retained.');
    check(str_contains($html,'Did this unit take action?'),'Actions must identify the unit scope.');
    $html=renderUnit([]);
    check(str_contains($html,'value="America/New_York" selected'),'A new unit must receive the configured default timezone.');
    check(str_contains($html,'Save unit response'),'A new unit must render without warnings.');
    echo "NERIS production unit view: $checks checks passed.\n";
}
