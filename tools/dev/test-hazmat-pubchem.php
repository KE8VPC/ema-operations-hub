<?php
declare(strict_types=1);
require dirname(__DIR__,2).'/modules/hazmat/src/PubChemClient.php';

use Modules\Hazmat\PubChemClient;

$checks=0;
$check=static function(bool $condition,string $message)use(&$checks):void{if(!$condition)throw new RuntimeException($message);$checks++;};
$reject=static function(callable $operation,string $message)use($check):void{try{$operation();}catch(RuntimeException){$check(true,$message);return;}$check(false,$message);};

$check(PubChemClient::validateQuery('  ethanol  ')==='ethanol','Trims a normal search term.');
$check(PubChemClient::validateQuery('50-00-0')==='50-00-0','Accepts a CAS identifier.');
$reject(static fn()=>PubChemClient::validateQuery('x'),'Rejects too-short terms.');
$reject(static fn()=>PubChemClient::validateQuery(str_repeat('a',201)),'Rejects oversized terms.');
$reject(static fn()=>PubChemClient::validateQuery("ethanol\nother"),'Rejects control characters.');
$reject(static fn()=>PubChemClient::validateQuery('https://example.invalid/'),'Rejects URLs as search terms.');

$fixture=json_encode(['PropertyTable'=>['Properties'=>[
 ['CID'=>702,'IUPACName'=>'ethanol','MolecularFormula'=>'C2H6O','MolecularWeight'=>46.07,'InChIKey'=>'LFQSCWFLJHTTHZ-UHFFFAOYSA-N'],
 ['CID'=>702,'IUPACName'=>'duplicate'],
 ['CID'=>703,'MolecularFormula'=>'C3H8O'],
 ['CID'=>'not-an-id','MolecularFormula'=>'ignored'],
]]],JSON_THROW_ON_ERROR);
$rows=PubChemClient::parseResponse(200,$fixture);
$check(count($rows)===2,'Returns unique, valid CID records only.');
$check($rows[0]['cid']===702&&$rows[0]['formula']==='C2H6O','Extracts the supported fields.');
$check($rows[0]['url']==='https://pubchem.ncbi.nlm.nih.gov/compound/702','Builds only the fixed official PubChem URL.');
$check($rows[1]['molecular_weight']===''&&$rows[1]['iupac_name']==='','Allows optional fields to be absent.');
$check(PubChemClient::parseResponse(404,'')===[],'Treats not-found responses as no match.');
$check(PubChemClient::parseResponse(200,'{"Fault":{"Message":"No CID found"}}')===[],'Treats PUG REST Fault responses as no match.');
$reject(static fn()=>PubChemClient::parseResponse(200,'not json'),'Rejects malformed JSON.');
$reject(static fn()=>PubChemClient::parseResponse(503,'temporarily unavailable'),'Rejects provider failures without exposing the body.');

fwrite(STDOUT,"{$checks} PubChem offline checks passed. No network request was made.\n");
