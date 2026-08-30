<?php
declare(strict_types=1);
namespace Modules\DeveloperExample\Controllers;
use App\Core\View;
final class ExampleController{public function index():void{View::renderModule('developer-example','index',['message'=>'The modular-monolith loader is operating correctly.']);}}
