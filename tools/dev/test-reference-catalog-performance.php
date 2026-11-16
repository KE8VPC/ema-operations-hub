<?php
declare(strict_types=1);

$root=dirname(__DIR__,2);
$erg=(string)file_get_contents($root.'/modules/emergency-response-guidebook/src/Controllers/ErgController.php');
$niosh=(string)file_get_contents($root.'/modules/safety-references/src/Controllers/SafetyReferenceController.php');
$procedures=(string)file_get_contents($root.'/modules/agency-procedures/src/Procedures.php');
$migrations=[
    (string)file_get_contents($root.'/modules/agency-procedures/migrations/003_procedure_lookup_performance.sql'),
    (string)file_get_contents($root.'/modules/emergency-response-guidebook/migrations/005_reference_lookup_performance.sql'),
    (string)file_get_contents($root.'/modules/safety-references/migrations/004_reference_lookup_performance.sql'),
];
$count=0;
function checkReferencePerformance(bool $ok,string $label):void
{
    global $count;
    if(!$ok)throw new RuntimeException($label);
    ++$count;
    echo "PASS $label\n";
}

checkReferencePerformance(!str_contains($erg,'SELECT m.*,e.title edition_title,e.source_status,e.official_url FROM erg_materials'),'ERG catalog avoids full material and edition rows');
checkReferencePerformance(str_contains($erg,"preg_match('/^(?:UN|NA)?\\s*(\\d{4})$/i'"),'ERG recognizes exact four-digit UN and NA searches');
checkReferencePerformance(!str_contains($erg,"ORDER BY CAST(m.un_na_number AS UNSIGNED),m.material_name LIMIT 250"),'ERG catalog uses index-friendly number ordering');
checkReferencePerformance(!str_contains($niosh,'SELECT r.*,c.name catalog_name,c.publisher FROM safety_references'),'NIOSH catalog avoids full reference rows');
checkReferencePerformance(str_contains($niosh,'r.id,r.title,r.edition,r.method_number,r.cas_number,r.analytes,r.source_status'),'NIOSH catalog selects every displayed reference field');
checkReferencePerformance(preg_match('/private static \?array \$organizations\s*=\s*null\s*;/', $procedures) === 1,'Procedures cache the authorized organization list per request');
checkReferencePerformance(preg_match_all('/self::\$organizations\s*=(?!=)/', $procedures)>=2,'Procedures reuse cached organization results');
foreach($migrations as $migration){
    checkReferencePerformance(str_contains($migration,'information_schema.STATISTICS'),'Performance index is idempotently guarded');
    checkReferencePerformance(!preg_match('/PREPARE[^\r\n]*;[ \t]*(?:EXECUTE|DEALLOCATE)/',$migration),'Migration commands are separated for the application SQL runner');
}
echo "$count reference-catalog performance checks passed. Static/local evidence; hosted timing remains required.\n";
