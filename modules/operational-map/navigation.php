<?php
return array_merge(\App\Core\Auth::isSystemAdmin() ? [
 ['label'=>'GIS imports and sync','url'=>'admin/operational-map/gis','permission'=>'mapping.import','order'=>810],
 ['label'=>'OHGO traffic provider','url'=>'admin/operational-map/ohgo','permission'=>'mapping.manage','order'=>811],
] : [], [
 ['label'=>'Maps','url'=>'operational-map','permission'=>'mapping.view','order'=>25],
 ['label'=>'Agency maps','url'=>'operational-map/workspaces','permission'=>'mapping.view','order'=>26],
]);
