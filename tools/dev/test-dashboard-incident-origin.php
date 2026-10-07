<?php
require dirname(__DIR__,2).'/app/Core/IncidentActivityOrigin.php';
use App\Core\IncidentActivityOrigin;
$base=['activity_type'=>'Incident created','author_name'=>'Mike Beam','incident_number'=>'INC-1'];
$cases=[
 [['creation_payload'=>'{"source":"active911_auto"}'],'Automatically entered by Active911 polling'],
 [['creation_payload'=>'{"source":"reviewed_active911"}'],'Active911 review · Mike Beam'],
 [['creation_payload'=>'{"source":"pager_audio","creation_mode":"automatic"}'],'Automatically entered by pager audio scanning'],
 [['creation_payload'=>'{"source":"pager_audio","creation_mode":"reviewed"}'],'Pager audio review · Mike Beam'],
 [['creation_payload'=>'{"source":"pager_audio"}','creation_description'=>'Automatically created from pager audio.'],'Automatically entered by pager audio scanning'],
 [['creation_payload'=>'{"source":"pager_audio"}','creation_description'=>'Created from pager audio review.'],'Pager audio review · Mike Beam'],
 [['creation_payload'=>'{"source":"pager_audio"}'],'Pager audio'],
 [['creation_payload'=>'{}'],'Mike Beam'],
 [['creation_payload'=>'not json'],'Mike Beam'],
 [['creation_payload'=>'{"source":"active911_auto"}','activity_type'=>'Operational Note'],'Mike Beam'],
 [['incident_number'=>'PAGER-20261006-120000-ABC123','creation_description'=>'Automatically created from pager audio.'],'Automatically entered by pager audio scanning'],
 [['incident_number'=>'INC-1','creation_description'=>'Automatically created from pager audio.'],'Mike Beam'],
];
foreach($cases as [$values,$expected]) {if(IncidentActivityOrigin::label(array_replace($base,$values))!==$expected)throw new RuntimeException($expected);}
echo count($cases)." dashboard origin cases passed.\n";
