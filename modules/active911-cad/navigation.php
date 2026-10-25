<?php
$items=[
 ['label'=>'CAD Intake','url'=>'cad-intake','permission'=>'active911.view','order'=>24],
 ['label'=>'Active911 / CAD settings','url'=>'agency-admin/active911','permission'=>'active911.manage','order'=>809],
];
if(\App\Core\Auth::isSystemAdmin()&&!\App\Core\SingleAgencyMode::enabled())$items[]=['label'=>'Active911 / CAD settings','url'=>'admin/cad-intake','permission'=>'active911.manage','order'=>809];
return $items;
