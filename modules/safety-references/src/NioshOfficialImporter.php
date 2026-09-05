<?php
declare(strict_types=1);
namespace Modules\SafetyReferences;

use App\Core\Database;

final class NioshOfficialImporter
{
    private const CDC_ROOT='https://www.cdc.gov';

    public function importPocketGuideLetter(string $letter,int $userId,?string $uploadedHtml=null):array
    {
        $letter=strtolower($letter);if(!preg_match('/^[a-z]$/',$letter))throw new \InvalidArgumentException('Select one Pocket Guide index letter.');
        $index=self::CDC_ROOT.'/niosh/npg/npgsyn-'.$letter.'.html';$html=$uploadedHtml??$this->fetch($index);$xpath=$this->xpath($html);$records=[];
        foreach($xpath->query('//table//tr[td]')?:[] as $row){$cells=$xpath->query('./td',$row);if(!$cells||$cells->length<2)continue;$raw=$this->text($cells->item(0));$cas=$this->text($cells->item(1));$link=$xpath->query('.//a[@href]',$cells->item(0))->item(0);if(!$link)continue;$url=$this->officialUrl((string)$link->getAttribute('href'),$index,'/niosh/npg/npgd');if(!$url)continue;$key=pathinfo((string)parse_url($url,PHP_URL_PATH),PATHINFO_FILENAME);if(!preg_match('/^npgd\d+$/',$key))continue;$primary=str_contains($raw,'*');$name=trim(str_replace('*','',$raw));if($name==='')continue;if(!isset($records[$key]))$records[$key]=['key'=>$key,'title'=>$name,'cas'=>$cas,'url'=>$url,'synonyms'=>[],'primary'=>false];if($primary||!$records[$key]['primary']){$records[$key]['title']=$primary?$name:$records[$key]['title'];$records[$key]['primary']=$records[$key]['primary']||$primary;}if($cas!==''&&$records[$key]['cas']==='')$records[$key]['cas']=$cas;$records[$key]['synonyms'][]=$name;}
        if(!$records)throw new \RuntimeException('The CDC Pocket Guide index returned no recognizable chemical records. No data was changed.');
        return $this->store('niosh-npg',array_values($records),$index,$userId,'Pocket Guide');
    }

    public function importNmam(int $userId,?string $uploadedHtml=null):array
    {
        $index=self::CDC_ROOT.'/niosh/nmam/number.html';$html=$uploadedHtml??$this->fetch($index);$xpath=$this->xpath($html);$records=[];
        foreach($xpath->query('//table//tr[td]')?:[] as $row){$cells=$xpath->query('./td',$row);if(!$cells||$cells->length<2)continue;$number=$this->text($cells->item(0));$name=$this->text($cells->item(1));if(!preg_match('/^\d{4}$/',$number)||$name==='')continue;$link=$xpath->query('.//a[@href]',$row)->item(0);$url=$link?$this->officialUrl((string)$link->getAttribute('href'),$index,'/niosh/'):null;$url=$url?:$index;$key='nmam5-'.$number;$records[$key]=['key'=>$key,'title'=>$name,'method'=>$number,'url'=>$url,'synonyms'=>[],'primary'=>true];}
        if(!$records)throw new \RuntimeException('The CDC NMAM index returned no recognizable method records. No data was changed.');
        return $this->store('niosh-nmam',array_values($records),$index,$userId,'NMAM');
    }

    private function store(string $catalogKey,array $records,string $index,int $userId,string $label):array
    {
        $pdo=Database::connection();$catalog=$pdo->prepare('SELECT id FROM safety_reference_catalogs WHERE catalog_key=? AND is_enabled=1');$catalog->execute([$catalogKey]);$catalogId=(int)$catalog->fetchColumn();if(!$catalogId)throw new \RuntimeException($label.' catalog is unavailable. Apply the module migration first.');
        $find=$pdo->prepare('SELECT id,keywords,title,cas_number,official_url,source_status,import_hash FROM safety_references WHERE catalog_id=? AND reference_key=?');
        $insert=$pdo->prepare("INSERT INTO safety_references(catalog_id,reference_key,title,edition,revision_label,method_number,cas_number,analytes,sampling_medium,technique,keywords,summary,official_url,published_on,source_retrieved_at,source_index_url,import_hash,imported_by,source_status,is_enabled,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,NULL,NOW(),?,?,?,'verification_needed',1,?,?,NOW(),NOW())");
        $update=$pdo->prepare('UPDATE safety_references SET title=?,edition=?,method_number=?,cas_number=?,keywords=?,summary=?,official_url=?,source_retrieved_at=NOW(),source_index_url=?,import_hash=?,imported_by=?,updated_by=?,updated_at=NOW() WHERE id=?');
        $touch=$pdo->prepare('UPDATE safety_references SET source_retrieved_at=NOW(),source_index_url=?,imported_by=?,updated_by=?,updated_at=NOW() WHERE id=?');
        $created=0;$updated=0;$unchanged=0;$pdo->beginTransaction();try{foreach($records as $record){$synonyms=array_values(array_unique(array_filter(array_map('trim',$record['synonyms']??[]))));$keywords=implode(', ',$synonyms);$edition=$catalogKey==='niosh-nmam'?'5th Edition':'Online Pocket Guide';$method=$record['method']??null;$cas=trim((string)($record['cas']??''))?:null;$summary=$catalogKey==='niosh-nmam'?'NIOSH sampling and analytical method metadata. Review the current official method and select protocols with a qualified industrial hygienist.':'NIOSH Pocket Guide chemical record metadata. Consult the current official record, local protocols, and qualified safety or medical personnel.';$hash=hash('sha256',json_encode([$record['title'],$method,$cas,$record['url'],$keywords],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE));$find->execute([$catalogId,$record['key']]);$existing=$find->fetch();if(!$existing){$insert->execute([$catalogId,$record['key'],$record['title'],$edition,'CDC index import',$method,$cas,null,null,null,$keywords?:null,$summary,$record['url'],$index,$hash,$userId,$userId,$userId]);$created++;continue;}$merged=$this->mergeKeywords((string)$existing['keywords'],$synonyms);$newTitle=($record['primary']??false)?$record['title']:(string)$existing['title'];$newCas=$cas?:$existing['cas_number'];$currentHash=hash('sha256',json_encode([$newTitle,$method,$newCas,$record['url'],$merged],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE));if(!empty($existing['import_hash'])&&hash_equals((string)$existing['import_hash'],$currentHash)&&$existing['official_url']===$record['url']&&$existing['title']===$newTitle){$touch->execute([$index,$userId,$userId,(int)$existing['id']]);$unchanged++;continue;}$update->execute([$newTitle,$edition,$method,$newCas,$merged?:null,$summary,$record['url'],$index,$currentHash,$userId,$userId,(int)$existing['id']]);$updated++;}$pdo->commit();}catch(\Throwable $error){if($pdo->inTransaction())$pdo->rollBack();throw $error;}
        return ['dataset'=>$label,'source'=>$index,'scanned'=>count($records),'created'=>$created,'updated'=>$updated,'unchanged'=>$unchanged];
    }

    private function fetch(string $url):string
    {
        $ch=curl_init($url);if($ch===false)throw new \RuntimeException('Unable to initialize the CDC request.');curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>35,CURLOPT_HTTPHEADER=>['Accept: text/html','User-Agent: EMA-Operations-Hub/1.3.19']]);$body=curl_exec($ch);$error=curl_error($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$type=strtolower((string)curl_getinfo($ch,CURLINFO_CONTENT_TYPE));if($body===false)throw new \RuntimeException('CDC request failed: '.($error?:'unknown network error'));if($status!==200)throw new \RuntimeException('CDC returned HTTP '.$status.'.');if(!str_contains($type,'html')||strlen($body)>5000000)throw new \RuntimeException('CDC returned an unexpected response.');return $body;
    }
    private function xpath(string $html):\DOMXPath{if(!class_exists(\DOMDocument::class))throw new \RuntimeException('PHP DOM extension is required for official NIOSH imports.');$previous=libxml_use_internal_errors(true);$document=new \DOMDocument();$loaded=$document->loadHTML($html,LIBXML_NONET|LIBXML_NOERROR|LIBXML_NOWARNING);libxml_clear_errors();libxml_use_internal_errors($previous);if(!$loaded)throw new \RuntimeException('CDC response could not be parsed.');return new \DOMXPath($document);}
    private function text(?\DOMNode $node):string{return $node?trim((string)preg_replace('/\s+/u',' ',$node->textContent)):'';}
    private function officialUrl(string $href,string $base,string $requiredPath):?string{$href=html_entity_decode(trim($href),ENT_QUOTES|ENT_HTML5);if($href===''||str_contains($href,'..'))return null;if(str_starts_with($href,'http'))$url=$href;elseif(str_starts_with($href,'/'))$url=self::CDC_ROOT.$href;else{$basePath=(string)parse_url($base,PHP_URL_PATH);$url=self::CDC_ROOT.rtrim(str_replace('\\','/',dirname($basePath)),'/').'/'.$href;}$parts=parse_url($url);if(!$parts||strtolower((string)($parts['scheme']??''))!=='https'||strtolower((string)($parts['host']??''))!=='www.cdc.gov'||!str_starts_with((string)($parts['path']??''),$requiredPath))return null;return $url;}
    private function mergeKeywords(string $existing,array $incoming):string{$all=array_merge(preg_split('/\s*,\s*/',$existing,-1,PREG_SPLIT_NO_EMPTY)?:[],$incoming);$unique=[];foreach($all as $value){$value=trim($value);if($value!==''&&!isset($unique[mb_strtolower($value)]))$unique[mb_strtolower($value)]=$value;}return implode(', ',array_values($unique));}
}
