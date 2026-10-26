<?php
$items=[['label'=>'Situation Dashboard','url'=>'situational-awareness','permission'=>'situational_awareness.view','order'=>27]];
if(\App\Core\Auth::isSystemAdmin())$items[]=['label'=>'Dashboard settings','url'=>'admin/situational-awareness','permission'=>'situational_awareness.manage','order'=>807];
else $items[]=['label'=>'Dashboard settings','url'=>'agency-admin/dashboards','permission'=>'agency_admin.manage','order'=>808];
return $items;
