<?php
return array_merge(\App\Core\Auth::isSystemAdmin() ? [
 ['label'=>'GIS imports and sync','url'=>'admin/operational-map/gis','permission'=>'mapping.import','order'=>810],
] : [], [
 ['label'=>'Maps','url'=>'operational-map','permission'=>'mapping.view','order'=>25],
]);
