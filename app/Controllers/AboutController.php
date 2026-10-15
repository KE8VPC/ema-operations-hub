<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\{Auth,View,ModuleRegistry};

final class AboutController
{
    public function index():void
    {
        Auth::requireLogin();
        $notices=[];
        foreach(['bootstrap-5.3.8.txt'=>'Bootstrap 5.3.8 - MIT','maplibre-gl-5.12.0.txt'=>'MapLibre GL JS 5.12.0 - BSD and upstream notices','qrcode-generator-2.0.4.txt'=>'QR Code Generator 2.0.4 - MIT','tinymce-8.9.3.txt'=>'TinyMCE Community 8.9.3 - GPL-2.0-or-later','gpl-2.0.txt'=>'GNU General Public License version 2 - full license','tinymce-8.9.3-third-party.txt'=>'TinyMCE included libraries - DOMPurify, PrismJS and Prism Themes'] as $file=>$name){
            $path=ROOT_PATH.'/app/Resources/licenses/'.$file;
            $notices[$name]=is_file($path)?(string)file_get_contents($path):'The license notice is missing from this installation. Ask the Site Administrator to upload the complete About package.';
        }
        $summaries=[
            'active911-cad'=>'Read-only dispatch intake, call routing and incident creation.',
            'agency-procedures'=>'Forms, plans, policies and procedures, checklists, agreements, revisions and approvals.',
            'damage-assessment'=>'Damage assessments, street sheets and Google Sheets exports.',
            'hazmat'=>'Local chemical/document search, a live CAMEO UN/NA viewer and reviewed map-file exchange.',
            'emergency-response-guidebook'=>'Hazardous-material reference lookup using the ERG.',
            'eoc-coordination'=>'EOC activations, staffing, resources and situation reports.',
            'neris-reporting'=>'Agency and unit reporting drafts, review and validation. Direct NERIS submission is planned.',
            'operational-map'=>'Agency maps, GIS imports, field data and road closures.',
            'pager-audio'=>'Pager recording intake, playback and incident links.',
            'reports-analytics'=>'Incident reporting, charts and printable summaries.',
            'safety-references'=>'NIOSH safety-reference search and incident links.',
            'situational-awareness'=>'Agency dashboards with maps, cameras and other sources.',
            'utility-outages'=>'Agency outage maps, manual observations and fixed reporting snapshots. Provider coverage is partial.',
            'weather'=>'Agency alerts, river and precipitation monitoring, wind observations and forecasts, with saved reporting evidence.',
            'river-gauges'=>'Weather river monitoring with USGS readings and manual reports.',
            'epcr'=>'Initial agency response drafts; clinical charting and external reporting remain planned.',
        ];
        $extensions=['module'=>[],'plugin'=>[]];
        foreach(ModuleRegistry::catalog() as $module){if(!empty($module['core']))continue;$module['brief']=$summaries[$module['id']]??mb_strimwidth((string)($module['description']??'Optional installed extension.'),0,140,'...');$module['usable']=isset(ModuleRegistry::enabled()[$module['id']]);$extensions[$module['type']][]=$module;}
        foreach($extensions as &$items)usort($items,static fn($a,$b)=>strcasecmp($a['name'],$b['name']));unset($items);
        View::render('about',compact('notices','extensions'));
    }
}
