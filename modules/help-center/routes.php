<?php
return [
    ['GET','/help',Modules\HelpCenter\Controllers\HelpController::class,'index','help-center.view'],
    ['GET','/help/report',Modules\HelpCenter\Controllers\HelpController::class,'report','help-center.print'],
];
