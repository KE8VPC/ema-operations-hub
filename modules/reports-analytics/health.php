<?php
$pdo=\App\Core\Database::connection();
$required=['incidents','incident_types','incident_statuses','incident_priorities','incident_narratives','incident_organizations'];
if(isset(\App\Core\ModuleRegistry::available()['eoc-coordination']))$required[]='eoc_activations';
if(isset(\App\Core\ModuleRegistry::available()['damage-assessment']))$required[]='damage_assessments';
$marks=implode(',',array_fill(0,count($required),'?'));
$stmt=$pdo->prepare("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ($marks)");
$stmt->execute($required);
$ready=count($stmt->fetchAll(PDO::FETCH_COLUMN))===count($required);
return ['status'=>$ready?'healthy':'error','message'=>$ready?'Enabled read-only reporting sources are ready':'Required enabled reporting tables are unavailable'];
