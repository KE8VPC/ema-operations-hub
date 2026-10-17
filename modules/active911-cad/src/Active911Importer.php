<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

use App\Core\Database;
use App\Core\Audit;
use App\Core\EventBus;
use App\Core\OperationalNotifications;
use App\Core\SecretBox;
use App\Core\Settings;

/** Read-only Active911 OAuth alert importer. It never invokes a write endpoint. */
final class Active911Importer
{
    private const TOKEN_URL='https://console.active911.com/interface/dev/api_access.php';
    private const API_ROOT='https://access.active911.com/interface/open_api/api';
    private const ACCESS_TOKEN_PURPOSE='active911-access-token';
    private const ACCESS_TOKEN_FALLBACK_TTL_SECONDS=14400;

    public function poll():array
    {
        if(!extension_loaded('curl'))throw new \RuntimeException('PHP cURL is required for Active911 polling.');
        if(!SecretBox::available())throw new \RuntimeException('Protected secret storage is unavailable. Check System Health.');
        $pdo=Database::connection();
        $connections=$pdo->query("SELECT c.*,s.poll_interval_seconds,s.encrypted_access_token,s.access_token_expires_at FROM cad_provider_connections c JOIN cad_provider_adapter_states s ON s.connection_id=c.id WHERE c.adapter_mode='active911_oauth' AND c.is_enabled=1 AND c.credential_state='configured' AND s.polling_enabled=1 ORDER BY c.id")->fetchAll();
        $result=['scanned'=>0,'imported'=>0,'updated'=>0,'unchanged'=>0,'waiting'=>0,'errors'=>0,'message'=>'Active911 read-only poll completed.'];
        $seenAccounts=[];
        foreach($connections as $connection){
            if(!\App\Core\AgencyAutomation::allows('active911',(int)$connection['organization_id']))continue;
            if(!\App\Core\AgencyModules::connectionNeeded((int)$connection['id'],(int)$connection['organization_id']))continue;
            try {
                $account=$this->accountFingerprint($connection);
                if(isset($seenAccounts[$account])) {
                    $result['waiting']++;
                    $this->state((int)$connection['id'],'duplicate_connection','Automatic checks are paused for this duplicate Active911 account. Keep one connection per Active911 account to avoid issuing extra tokens.',false);
                    continue;
                }
                $seenAccounts[$account]=(int)$connection['id'];
                $one=$this->pollConnection($connection);foreach(['scanned','imported','updated','unchanged','waiting','errors'] as $key)$result[$key]+=(int)($one[$key]??0);
            } catch(\Throwable $e) {$result['errors']++;$message=$e->getMessage();$status=str_contains($message,'valid cached access token')?'token_test_required':'provider_unavailable';$this->state((int)$connection['id'],$status,$message,false);}
        }        return $result;
    }

    /** Import one configured agency connection after its administrator requests a read-only poll. */
    public function pollConnectionById(int $connectionId):array
    {
        if(!extension_loaded('curl'))throw new \RuntimeException('PHP cURL is required for Active911 polling.');
        if(!SecretBox::available())throw new \RuntimeException('Protected secret storage is unavailable. Check System Health.');
        $pdo=Database::connection();
        $q=$pdo->prepare("SELECT c.*,s.poll_interval_seconds,s.encrypted_access_token,s.access_token_expires_at FROM cad_provider_connections c JOIN cad_provider_adapter_states s ON s.connection_id=c.id WHERE c.id=? AND c.adapter_mode='active911_oauth' AND c.credential_state='configured'");
        $q->execute([$connectionId]);$connection=$q->fetch();
        if(!$connection)throw new \RuntimeException('This agency Active911 connection is not ready. Save a refresh token and test the connection first.');
        $this->requirePrimaryAccountConnection($connection);
        return $this->pollConnection($connection)+['summary'=>'Agency read-only poll completed.'];
    }

    /** Read provider fields for a diagnostic without importing, renewing tokens, or updating connection state. */
    public function inspectConnection(int $connectionId,int $sampleCount=1):array
    {
        if(!extension_loaded('curl'))throw new \RuntimeException('PHP cURL is required for a live inspection.');
        if(!SecretBox::available())throw new \RuntimeException('Protected secret storage is unavailable.');
        $q=Database::connection()->prepare("SELECT c.id,c.connection_name,s.encrypted_access_token,s.access_token_expires_at FROM cad_provider_connections c JOIN cad_provider_adapter_states s ON s.connection_id=c.id WHERE c.id=? AND c.adapter_mode='active911_oauth' AND c.credential_state='configured' AND c.is_enabled=1");
        $q->execute([$connectionId]);$connection=$q->fetch();if(!$connection)throw new \RuntimeException('Select an enabled, configured Active911 connection.');
        $token=$this->cachedAccessToken($connection);if($token===null)throw new \RuntimeException('This inspection needs a valid saved Access Token. Save and Test connection in the normal setup page, then return here. The inspector will not generate a token.');
        $agency=$this->get(self::API_ROOT.'/',$token,2097152);
        $listing=$this->get(self::API_ROOT.'/alerts?alert_minutes=1440',$token,2097152);
        $alerts=$listing['message']['alerts']??null;if(!is_array($alerts))throw new \RuntimeException('Active911 did not return an alert list.');
        $responses=[['name'=>'Authorized agency','endpoint'=>'GET /','body'=>$agency],['name'=>'Alert list (last 24 hours)','endpoint'=>'GET /alerts?alert_minutes=1440','body'=>$listing]];
        $normalized=[];$seen=[];$sampleCount=max(1,min(3,$sampleCount));
        foreach($alerts as $item){
            $id=filter_var(is_array($item)?($item['id']??null):null,FILTER_VALIDATE_INT);if(!$id||$id<1||isset($seen[$id]))continue;$seen[$id]=true;
            $detail=$this->get(self::API_ROOT.'/alerts/'.$id,$token,2097152);$alert=$detail['message']['alert']??null;
            $responses[]=['name'=>'Alert '.$id,'endpoint'=>'GET /alerts/'.$id,'body'=>$detail];
            if(is_array($alert))$normalized[]=['provider_event_id'=>(string)$id,'event'=>$this->envelope($alert),'page_group_detected'=>$this->pagegroup($alert)];
            if(count($seen)>=$sampleCount)break;
        }
        return ['origin'=>'Live provider response','connection_name'=>(string)$connection['connection_name'],'observed_at'=>date(DATE_ATOM),'request_count'=>count($responses),'responses'=>$responses,'normalized'=>$normalized];
    }

    /** Verify one stored agency credential without listing or importing alerts. */
    public function testConnection(int $connectionId):array
    {
        if(!extension_loaded('curl'))throw new \RuntimeException('PHP cURL is required for Active911 testing.');
        if(!SecretBox::available())throw new \RuntimeException('Protected secret storage is unavailable. Check System Health.');
        $pdo=Database::connection();$q=$pdo->prepare("SELECT c.*,s.encrypted_access_token,s.access_token_expires_at FROM cad_provider_connections c LEFT JOIN cad_provider_adapter_states s ON s.connection_id=c.id WHERE c.id=? AND c.adapter_mode='active911_oauth' AND c.credential_state='configured'");$q->execute([$connectionId]);$connection=$q->fetch();if(!$connection)throw new \RuntimeException('This Active911 connection has no saved read-only credential.');$this->requirePrimaryAccountConnection($connection);
        try{
            $reusedToken=false;
            try{$token=$this->accessToken($connection, $reusedToken);}
            catch(\Throwable $e){throw new \RuntimeException('Active911 could not exchange the saved Refresh Token: '.$e->getMessage());}
            try{$response=$this->authenticatedGet(self::API_ROOT.'/', $connection, $token, $reusedToken);}
            catch(\Throwable $e){
                if(!$reusedToken)throw new \RuntimeException('Active911 rejected the newly issued Access Token: '.$e->getMessage());
                // A user explicitly requested this test. Recover once from a stale or
                // revoked cache; automatic polling never takes this token-generating path.
                $this->clearAccessToken($connectionId);
                $connection['encrypted_access_token']=null;$connection['access_token_expires_at']=null;
                try{
                    $reusedToken=false;$token=$this->accessToken($connection, $reusedToken, true);
                    $response=$this->authenticatedGet(self::API_ROOT.'/', $connection, $token, $reusedToken);
                }catch(\Throwable $retry){throw new \RuntimeException('Active911 rejected the cached Access Token and could not renew it from the saved Refresh Token: '.$retry->getMessage());}
            }
            $agency=$response['message']['agency']??null;
            if(!is_array($agency)||empty($agency['id']))throw new \RuntimeException('Active911 did not return the authorized agency.');
            $label=trim((string)($agency['name']??$agency['display_name']??$agency['id']));$summary='Active911 credential verified for '.$label.'. No alerts were listed or imported.';$this->state($connectionId,'success',$summary,true);
            return ['agency_id'=>(string)$agency['id'],'agency_name'=>$label,'summary'=>$summary];
        }catch(\Throwable $e){$message=$e->getMessage();$status=(str_contains(strtolower($message),'authentication')||str_contains(strtolower($message),'rejected'))?'authentication_failed':'provider_unavailable';$this->state($connectionId,$status,$message,false);throw $e;}
    }

    private function pollConnection(array $connection):array
    {
        if(!\App\Core\AgencyModules::connectionNeeded((int)$connection['id'],(int)$connection['organization_id']))return ['scanned'=>0,'imported'=>0,'updated'=>0,'unchanged'=>0,'waiting'=>1,'errors'=>0,'message'=>'Active911 checks paused: all configured agencies opted out.'];
        $id=(int)$connection['id'];$reusedToken=false;$token=$this->accessToken($connection, $reusedToken, true);
        $agencyResponse=$this->authenticatedGet(self::API_ROOT.'/', $connection, $token, $reusedToken);$agency=$agencyResponse['message']['agency']??null;
        if(!is_array($agency)||empty($agency['id']))throw new \RuntimeException('Active911 did not return the authorized agency.');
        $agencyKey=(string)$agency['id'];$alertsResponse=$this->authenticatedGet(self::API_ROOT.'/alerts?alert_minutes=1440',$connection,$token,$reusedToken);$alerts=$alertsResponse['message']['alerts']??null;
        if(!is_array($alerts))throw new \RuntimeException('Active911 did not return an alert list.');
        $result=['scanned'=>0,'imported'=>0,'updated'=>0,'unchanged'=>0,'waiting'=>0,'errors'=>0];
        foreach(array_slice($alerts,0,250) as $item){
            $alertId=filter_var(is_array($item)?($item['id']??null):null,FILTER_VALIDATE_INT);if(!$alertId)continue;
            $result['scanned']++;
            try{
                $detail=$this->get(self::API_ROOT.'/alerts/'.$alertId,$token);$alert=$detail['message']['alert']??null;if(!is_array($alert))throw new \RuntimeException('Active911 returned an invalid alert record.');
                $payload=json_encode(['event'=>$this->envelope($alert)],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
                $ingested=(new CadIngest())->fixture($payload,'active911',(int)$connection['updated_by'],$id,['agency'=>$agencyKey,'pagegroup'=>$this->pagegroup($alert)]);
                if (($ingested['state'] ?? '') === 'imported' && Settings::get('active911.auto_create','0') === '1' && !empty($ingested['decision']['organization_id']) && !empty($ingested['parsed']['dispatched_at'])) {
                    $this->createDevelopmentIncident((int)$ingested['id'], (int)$ingested['decision']['organization_id'], $id, $parsed = $ingested['parsed'], (int)($ingested['decision']['default_incident_type_id']??0), (array)($ingested['decision']['participant_organization_ids']??[]));
                }
                $state=(string)$ingested['state'];$result[$state]=($result[$state]??0)+1;
            }catch(\Throwable){$result['errors']++;}
        }
        $summary=sprintf('Read-only poll: %d alerts scanned; %d imported; %d updated; %d unchanged; %d record errors.',$result['scanned'],$result['imported'],$result['updated'],$result['unchanged'],$result['errors']);
        $this->state($id,$result['errors']?'completed_with_errors':'success',$summary,true);
        return $result;
    }

    /**
     * Reuse one encrypted token per connection. The database lock prevents two web
     * requests from exchanging the same refresh token at the same time.
     */
    private function accessToken(array $connection, bool &$reused, bool $allowExchange=true):string
    {
        $reused=false;
        if (($token=$this->cachedAccessToken($connection)) !== null) {$reused=true; return $token;}
        $pdo=Database::connection(); $id=(int)$connection['id']; $lock='ema-active911-token-'.$id;
        $locked=(int)$pdo->query('SELECT GET_LOCK('.$pdo->quote($lock).', 10)')->fetchColumn();
        if($locked!==1)throw new \RuntimeException('Another Active911 check is preparing the connection. Try again shortly.');
        try {
            $q=$pdo->prepare('SELECT encrypted_access_token,access_token_expires_at,backoff_until FROM cad_provider_adapter_states WHERE connection_id=?');$q->execute([$id]);$fresh=$q->fetch() ?: [];
            $connection['encrypted_access_token']=$fresh['encrypted_access_token']??null;$connection['access_token_expires_at']=$fresh['access_token_expires_at']??null;
            if (($token=$this->cachedAccessToken($connection)) !== null) {$reused=true; return $token;}
            if(!$allowExchange)throw new \RuntimeException('Active911 automatic checks need a valid cached access token. Use Test connection once to establish it; automatic checks will not generate provider tokens.');
            if(!empty($fresh['backoff_until'])&&strtotime((string)$fresh['backoff_until'])>time())throw new \RuntimeException('Active911 token renewal is paused for 15 minutes after an earlier attempt. The next automatic check will retry when the pause ends.');
            // Reserve the retry window before contacting the provider, even if this
            // process stops before it can save the token. The lock serializes renewal.
            $pdo->prepare('UPDATE cad_provider_adapter_states SET backoff_until=DATE_ADD(NOW(),INTERVAL 15 MINUTE) WHERE connection_id=?')->execute([$id]);
            $refresh=SecretBox::decrypt((string)$connection['encrypted_refresh_token'],'active911-refresh-token');
            $response=$this->post(self::TOKEN_URL,['refresh_token'=>$refresh]);$token=trim((string)($response['access_token']??''));
            if($token==='')throw new \RuntimeException('Active911 rejected the stored refresh token.');
            $ttl=$this->tokenTtl($response);$expiresAt=date('Y-m-d H:i:s',time()+$ttl);
            $pdo->prepare('UPDATE cad_provider_adapter_states SET encrypted_access_token=?,access_token_expires_at=?,backoff_until=NULL,updated_at=NOW() WHERE connection_id=?')->execute([SecretBox::encrypt($token,self::ACCESS_TOKEN_PURPOSE),$expiresAt,$id]);
            return $token;
        } finally {$pdo->query('SELECT RELEASE_LOCK('.$pdo->quote($lock).')');}
    }
    private function cachedAccessToken(array $connection):?string
    {
        $cached=(string)($connection['encrypted_access_token']??'');$expires=(string)($connection['access_token_expires_at']??'');
        if($cached==='')return null;
        if($expires===''||strtotime($expires)<=time()+60)return null;
        try {$token=trim(SecretBox::decrypt($cached,self::ACCESS_TOKEN_PURPOSE));if($token==='')throw new \RuntimeException('empty');return $token;}
        catch(\Throwable){throw new \RuntimeException('The saved Active911 access-token cache cannot be read. Automatic checks were stopped to prevent additional token generation. Save the connection again once, then test it once.');}
    }
    private function accountFingerprint(array $connection):string
    {
        return hash('sha256',SecretBox::decrypt((string)$connection['encrypted_refresh_token'],'active911-refresh-token'));
    }
    private function requirePrimaryAccountConnection(array $connection):void
    {
        $fingerprint=$this->accountFingerprint($connection);$rows=Database::connection()->query("SELECT id,connection_name,encrypted_refresh_token FROM cad_provider_connections WHERE adapter_mode='active911_oauth' AND credential_state='configured' ORDER BY id")->fetchAll();
        foreach($rows as $row){try{$same=hash_equals($fingerprint,$this->accountFingerprint($row));}catch(\Throwable){continue;}if($same&&(int)$row['id']<(int)$connection['id'])throw new \RuntimeException('This Active911 account is already checked by “'.$row['connection_name'].'”. Use that connection or delete the duplicate setup before testing or checking this one.');}
    }
    private function tokenTtl(array $response):int
    {
        $seconds=filter_var($response['expires_in']??null,FILTER_VALIDATE_INT);
        if($seconds!==false&&$seconds>=120)return min($seconds,86400);
        $expiration=trim((string)($response['expiration']??''));
        $expiresAt=ctype_digit($expiration)?(int)$expiration:($expiration!==''?strtotime($expiration):false);
        if($expiresAt!==false&&$expiresAt>time()+120)return min($expiresAt-time()-30,86400);
        return self::ACCESS_TOKEN_FALLBACK_TTL_SECONDS;
    }
    /**
     * Do not exchange a second provider token after a rejected API request. A
     * rejected cached token stays cached until expiry, preventing a bad endpoint,
     * permission change, or provider outage from generating a token on every poll.
     */
    private function authenticatedGet(string $url,array &$connection,string &$token,bool &$reused):array
    {
        return $this->get($url,$token);
    }
    private function clearAccessToken(int $connectionId):void
    {
        Database::connection()->prepare('UPDATE cad_provider_adapter_states SET encrypted_access_token=NULL,access_token_expires_at=NULL,updated_at=NOW() WHERE connection_id=?')->execute([$connectionId]);
    }    private function pagegroup(array $alert):?string
    {
        if (preg_match('/(?:^|[\r\n])\s*WS\s*:\s*([^\r\n]+)/i', (string) ($alert['details'] ?? ''), $match)) return mb_substr(trim($match[1]),0,190) ?: null;
        return null;
    }
    /** Map provider alert field variants into the receive-only CAD envelope. */
    private function envelope(array $alert):array
    {
        $text=static function(array $keys)use($alert):?string{foreach($keys as $key){$value=$alert[$key]??null;if($value!==null&&$value!=='')return is_scalar($value)?trim((string)$value):null;}return null;};
        return [
            'provider_event_id'=>$text(['id','alert_id','uuid','external_id'])??'',
            'cad_number'=>$text(['cad_number','incident_number','number','call_number']),
            'agency'=>$text(['agency','agency_name','department','agency_id']),
            'call_type'=>$text(['call_type','type','incident_type','nature']),
            'priority'=>$text(['priority','priority_name']),
            'place'=>$text(['place','place_name','location_name']),
            'address'=>$text(['address','location','full_address']),
            'city'=>$text(['city','municipality']),
            'map_reference'=>$text(['map_reference','map_page']),
            'units'=>$alert['units']??$alert['dispatched_units']??null,
            'details'=>$text(['details','description','narrative','notes']),
            'latitude'=>$alert['latitude']??$alert['lat']??null,
            'longitude'=>$alert['longitude']??$alert['lng']??$alert['lon']??null,
            'dispatched_at'=>$this->alertTime($alert),
            'lifecycle_state'=>'new',
        ];
    }
    private function alertTime(array $alert):?string
    {
        foreach(['dispatched_at','dispatched','dispatch_time','time_dispatched','alert_time','opened_at','created_at','created','timestamp','time'] as $key){
            $value=$alert[$key]??null;if($value===null||$value==='')continue;
            try{if(is_int($value)||(is_string($value)&&ctype_digit($value))){$stamp=(int)$value;if($stamp>100000000000)$stamp=intdiv($stamp,1000);if($stamp>946684800)return (new \DateTimeImmutable('@'.$stamp))->setTimezone(new \DateTimeZone((string)\App\Core\Config::get('app.timezone','America/New_York')))->format('Y-m-d H:i:s');}$date=new \DateTimeImmutable((string)$value);return $date->setTimezone(new \DateTimeZone((string)\App\Core\Config::get('app.timezone','America/New_York')))->format('Y-m-d H:i:s');}catch(\Throwable){}
        }
        return null;
    }
    /** Development-only local incident creation for a newly imported, explicitly routed event. */
    private function createDevelopmentIncident(int $eventId,int $organizationId,int $connectionId,array $event,int $routeTypeId=0,array $participantOrganizations=[]):void
    {
        if(!\App\Core\AgencyModules::allows('active911-cad',$organizationId)||!\App\Core\IncidentAvailability::forAgency($organizationId))return;
        $permission=Database::connection()->prepare('SELECT c.organization_id,o.allow_shared_dispatch_incident_creation FROM cad_provider_connections c JOIN organizations o ON o.id=? WHERE c.id=?');$permission->execute([$organizationId,$connectionId]);$permissionRow=$permission->fetch();if(!$permissionRow)throw new \RuntimeException('Dispatch connection or receiving agency is unavailable.');if(!empty($permissionRow['organization_id'])&&(int)$permissionRow['organization_id']!==$organizationId&&!(int)$permissionRow['allow_shared_dispatch_incident_creation'])throw new \RuntimeException('The receiving agency has not enabled shared dispatch incident creation. The call remains in review.');
        $pdo=Database::connection();$classification=KeywordClassifier::automaticType($pdo,$organizationId,$event,$routeTypeId);$type=(int)$classification['type_id'];if(!$type)throw new \RuntimeException('Automatic incident creation needs an active type from a winning automatic keyword rule or the matching call rule default. The call remains in review.');$priorityProfile=$pdo->prepare('SELECT provider_profile_id FROM cad_events WHERE id=?');$priorityProfile->execute([$eventId]);$priority=IncidentPriority::resolve($pdo,(int)$priorityProfile->fetchColumn(),$event['priority']??null);$status=(int)$pdo->query("SELECT id FROM incident_statuses WHERE slug='open' AND is_active=1 LIMIT 1")->fetchColumn();
        if(!$status)$status=(int)$pdo->query('SELECT id FROM incident_statuses WHERE is_active=1 ORDER BY sort_order,id LIMIT 1')->fetchColumn();if(!$type||!$priority||!$status)throw new \RuntimeException('Active911 development auto-create needs active incident type, priority, and status records.');
        $q=$pdo->prepare('SELECT updated_by FROM cad_provider_connections WHERE id=?');$q->execute([$connectionId]);$user=(int)$q->fetchColumn();if(!$user)throw new \RuntimeException('Active911 connection has no valid configuring user.');
        $temporary='PENDING-'.bin2hex(random_bytes(8));$agencyNameQuery=$pdo->prepare('SELECT name FROM organizations WHERE id=?');$agencyNameQuery->execute([$organizationId]);$agencyName=(string)($agencyNameQuery->fetchColumn()?:'Active911');$name=mb_substr(trim($agencyName.' · '.((string)($classification['type_name']??'')?:'Active911 dispatch')),0,190);$opened=(string)($event['dispatched_at']??'');if($opened==='')throw new \RuntimeException('Active911 alert has no dispatch timestamp; automatic incident creation was skipped.');
        $pdo->beginTransaction();try{$eventLock=$pdo->prepare('SELECT id FROM cad_events WHERE id=? FOR UPDATE');$eventLock->execute([$eventId]);if(!$eventLock->fetchColumn())throw new \RuntimeException('Saved dispatch is unavailable.');$existing=$pdo->prepare('SELECT i.id FROM cad_incident_links l JOIN incidents i ON i.id=l.incident_id WHERE l.cad_event_id=? AND l.unlinked_at IS NULL AND i.organization_id=? AND i.voided_at IS NULL LIMIT 1');$existing->execute([$eventId,$organizationId]);if($existing->fetchColumn()){$pdo->commit();return;}$pdo->prepare('INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,description,address,location_description,latitude,longitude,is_restricted,record_classification,reported_at,opened_at,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$organizationId,$temporary,$name,$type,$status,$priority,mb_substr((string)($event['details']??''),0,50000),mb_substr((string)($event['address']??''),0,255),mb_substr(trim(implode(', ',array_filter([(string)($event['place_name']??''),(string)($event['city']??'')]))),0,255),$event['latitude']??null,$event['longitude']??null,0,'Operational',$opened,$opened,$user,$user]);$incident=(int)$pdo->lastInsertId();KeywordClassifier::record($pdo,$eventId,$incident,$organizationId,$classification);$number='INC-'.date('Y').'-'.str_pad((string)$incident,5,'0',STR_PAD_LEFT);$pdo->prepare('UPDATE incidents SET incident_number=? WHERE id=?')->execute([$number,$incident]);$pdo->prepare("INSERT INTO cad_incident_links(cad_event_id,incident_id,link_type,linked_by,linked_at) VALUES(?,?,'primary',?,NOW())")->execute([$eventId,$incident,$user]);$shared=array_values(array_unique(array_filter(array_map('intval',$participantOrganizations),fn(int $id):bool=>$id>0&&$id!==$organizationId)));$valid=$pdo->prepare('SELECT id FROM organizations WHERE id=? AND is_active=1');$add=$pdo->prepare("INSERT IGNORE INTO incident_organizations(incident_id,organization_id,role_name,participation_type,participation_status,dispatched_at,updated_by,updated_at,created_at) VALUES(?,?,'Shared Active911 call','mutual_aid','dispatched',?,?,NOW(),NOW())");foreach($shared as $participant){if(!\App\Core\AgencyModules::allows('active911-cad',(int)$participant))continue;$valid->execute([$participant]);if($valid->fetchColumn())$add->execute([$incident,$participant,$opened,$user]);}\App\Core\IncidentSharing::applyAutomatic($incident,$organizationId,false,$user,'active911-cad');DispatchParticipation::shareNewParticipants($pdo,$incident,$organizationId,$shared,$user);$pdo->prepare("UPDATE cad_events SET review_state='linked',reviewed_by=?,reviewed_at=NOW(),review_note='Development auto-created incident' WHERE id=?")->execute([$user,$eventId]);$pdo->commit();Audit::log('active911.development_incident_auto_created','incident',$incident,['cad_event_id'=>$eventId,'organization_id'=>$organizationId,'classification_source'=>$classification['source'],'keyword_rule_id'=>$classification['winner']['id']??null,'keyword_phrase'=>$classification['winner']['term']??null,'incident_type_id'=>$type]);EventBus::publish('incident.created','incident',$incident,$organizationId,['incident_number'=>$number,'name'=>$name,'source'=>'active911_auto'],'internal');OperationalNotifications::incidentCreated($incident,$organizationId,$number,$name,false,$user);}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
    private function get(string $url,string $token,int $maxBytes=0):array{return $this->request($url,'GET',null,$maxBytes,'Authorization: Bearer '.$token,'Accept: application/json');}
    /** Match Active911's documented refresh-token form POST exactly. */
    private function post(string $url,array $fields):array{return $this->request($url,'POST',http_build_query($fields),2097152);}
    private function request(string $url,string $method,?string $body,int $maxBytes,string ...$headers):array
    {
        $ch=curl_init($url);if($ch===false)throw new \RuntimeException('Unable to initialize an Active911 request.');
        $options=[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>30];
        $buffer='';$exceeded=false;
        if($maxBytes>0){$options[CURLOPT_RETURNTRANSFER]=false;$options[CURLOPT_WRITEFUNCTION]=static function($handle,string $chunk)use(&$buffer,&$exceeded,$maxBytes):int{if(strlen($buffer)+strlen($chunk)>$maxBytes){$exceeded=true;return 0;}$buffer.=$chunk;return strlen($chunk);};}
        if($headers)$options[CURLOPT_HTTPHEADER]=$headers;
        if($method==='POST')$options[CURLOPT_POST]=true;else $options[CURLOPT_CUSTOMREQUEST]=$method;
        curl_setopt_array($ch,$options);if($body!==null)curl_setopt($ch,CURLOPT_POSTFIELDS,$body);
        $raw=curl_exec($ch);$error=curl_error($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$contentType=strtolower((string)curl_getinfo($ch,CURLINFO_CONTENT_TYPE));unset($ch);
        if($exceeded)throw new \RuntimeException('Active911 inspection response exceeded the 2 MiB per-response limit.');if($maxBytes>0&&$raw!==false)$raw=$buffer;
        if($raw===false)throw new \RuntimeException('Active911 request failed: '.($error?:'network error'));if($status===401||$status===403)throw new \RuntimeException('Active911 authentication was rejected.');if($status===429)throw new \RuntimeException('Active911 rate limited this poll.');if($status<200||$status>=300)throw new \RuntimeException('Active911 returned HTTP '.$status.$this->providerErrorDetail((string)$raw).'.');
        // Active911's token endpoint may return JSON with a generic content type.
        // Validate the body itself rather than rejecting an otherwise valid response header.
        try{$decoded=json_decode($raw,true,64,JSON_THROW_ON_ERROR);}catch(\Throwable){throw new \RuntimeException('Active911 returned invalid JSON'.($contentType!==''?' (content type: '.$contentType.')':'').'.');}if(!is_array($decoded))throw new \RuntimeException('Active911 returned an invalid response.');if(($decoded['result']??'success')==='error')throw new \RuntimeException('Active911 reported an error.');return $decoded;
    }
    /** Return a provider message without echoing a token or another credential. */
    private function providerErrorDetail(string $raw):string
    {
        try{$body=json_decode($raw,true,16,JSON_THROW_ON_ERROR);}catch(\Throwable){return '';}
        if(!is_array($body))return '';
        $detail=$body['message']??$body['error_description']??$body['error']??'';
        if(!is_scalar($detail))return '';
        $detail=trim((string)$detail);
        $detail=preg_replace('/(?i)\b(access|refresh)?_?token\b\s*[:=]\s*[^\s,;]+/','token=[redacted]',$detail)??'';
        return $detail!==''?': '.mb_substr($detail,0,300):'';
    }
    private function state(int $connectionId,string $status,string $summary,bool $success):void
    {
        $pdo=Database::connection();$pdo->prepare('UPDATE cad_provider_adapter_states SET last_check_at=NOW(),last_success_at=IF(?,NOW(),last_success_at),last_status=?,diagnostic_summary=?,consecutive_failures=IF(?,0,consecutive_failures+1),updated_at=NOW() WHERE connection_id=?')->execute([$success?1:0,$status,mb_substr($summary,0,500),$success?1:0,$connectionId]);
        $pdo->prepare('UPDATE cad_provider_connections SET last_check_at=NOW(),last_success_at=IF(?,NOW(),last_success_at),last_status=?,last_error=?,updated_at=NOW() WHERE id=?')->execute([$success?1:0,$status,$success?null:mb_substr($summary,0,1000),$connectionId]);
    }
}
