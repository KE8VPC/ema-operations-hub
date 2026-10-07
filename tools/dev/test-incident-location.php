<?php
require dirname(__DIR__,2).'/app/Core/IncidentLocation.php';
use App\Core\IncidentLocation;
function verify($ok,$label) {if(!$ok)throw new RuntimeException($label);echo "PASS $label\n";}
$p=new PDO('sqlite::memory:');
verify(IncidentLocation::linkedCad($p,1)==='', 'Uninstalled integration safely returns blank');
$p->exec("CREATE TABLE cad_events(id INTEGER,address TEXT,city TEXT,dispatched_at TEXT,first_seen_at TEXT); CREATE TABLE cad_incident_links(cad_event_id INTEGER,incident_id INTEGER,link_type TEXT,unlinked_at TEXT);
INSERT INTO cad_events VALUES(1,'1035 HAGER ST','ST MARYS','2026-10-01','2026-10-01'),(2,'Wrong street','Other city','2026-10-02','2026-10-02'),(3,'Other incident','Other city','2026-10-03','2026-10-03');
INSERT INTO cad_incident_links VALUES(1,10,'primary',NULL),(2,10,'primary','2026-10-03'),(3,11,'primary',NULL);");
verify(IncidentLocation::linkedCad($p,10)==='1035 HAGER ST, ST MARYS','Older incident uses current linked dispatch address and city');
verify(IncidentLocation::linkedCad($p,12)==='','No unrelated incident location exposed');
verify(IncidentLocation::saved(['address'=>' Corrected road ','location_description'=>' Township '])==='Corrected road, Township','Saved corrections retained');
verify(IncidentLocation::saved([])==='','Empty location hidden');
