<?php
declare(strict_types=1);
namespace Modules\WeatherAlerts\Controllers;
use App\Core\{ModuleRegistry,View};
final class CoCoRaHSController
{
 public function __construct(){ModuleRegistry::requireActive('weather-alerts');}
 public function index():void{View::renderModule('weather-alerts','cocorahs',[]);}
}
