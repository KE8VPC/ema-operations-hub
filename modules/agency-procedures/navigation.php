<?php
$items=[
 ['label'=>'Document Library','url'=>'procedures','permission'=>'procedures.view','order'=>851],
];
if(\App\Core\Auth::can('procedures.view')&&(\App\Core\Auth::can('procedures.manage')||\App\Core\Auth::can('procedures.approve')))$items[]=['label'=>'Document Library administration','url'=>'admin/document-library','permission'=>'procedures.view','order'=>818];
return $items;
