<?php
$items=[
 ['label'=>'Situation Dashboard','url'=>'situational-awareness','permission'=>'situational_awareness.view','order'=>27],
 ['label'=>'Agency dashboard settings','url'=>'agency-admin/dashboards','permission'=>'agency_admin.manage','order'=>808],
];
if(\App\Core\Auth::isSystemAdmin())$items[]=['label'=>'Situation Dashboard Settings','url'=>'admin/situational-awareness','permission'=>'situational_awareness.manage','order'=>807];
return $items;
