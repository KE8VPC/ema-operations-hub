<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

use App\Core\Database;
use App\Core\Audit;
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
        foreach($connections as $connection){
            try{$one=$this->pollConnection($connection);foreach(['scanned','imported','updated','unchanged','waiting','errors'] as $key)$result[$key]+=(int)($one[$key]??0);}catch(\Throwable $e){$result['errors']++;$this->state((int)$connection['id'],'provider_unavailable',$e->getMessage(),false);}
        }
        return $result;
    }

    /** Import one enabled agency connection after its administrator requests a read-only poll. */
    public function pollConnectionById(int $connectionId):array
    {
        if(!extension_loaded('curl'))throw new \RuntimeException('PHP cURL is required for Active911 polling.');
        if(!SecretBox::available())throw new \RuntimeException('Protected secret storage is unavailable. Check System Health.');
        $pdo=Database::connection();
        $q=$pdo->prepare("SELECT c.*,s.poll_interval_seconds,s.encrypted_access_token,s.access_token_expires_at FROM cad_provider_connections c JOIN cad_provider_adapter_states s ON s.connection_id=c.id WHERE c.id=? AND c.adapter_mode='active911_oauth' AND c.is_enabled=1 AND c.credential_state='configured' AND s.polling_enabled=1");
        $q->execute([$connectionId]);$connection=$q->fetch();
        if(!$connection)throw new \RuntimeException('This agency connection is not enabled for read-only polling.');
        return $this->pollConnection($connection)+['summary'=>'Agency read-only poll completed.'];
    }

    /** Verify one stored agency credential without listing or importing alerts. */
    public function testConnection(int $connectionId):array
    {
        if(!extension_loaded('curl'))throw new \RuntimeException('PHP cURL is required for Active911 testing.');
        if(!SecretBox::available())throw new \RuntimeException('Protected secret storage is unavailable. Check System Health.');
        $pdo=Database::connection();$q=$pdo->prepare("SELECT c.*,s.encrypted_access_token,s.access_token_expires_at FROM cad_provider_connections c LEFT JOIN cad_provider_adapter_states s ON s.connection_id=c.id WHERE c.id=? AND c.adapter_mode='active911_oauth' AND c.credential_state='configured'");$q->execute([$connectionId]);$connection=$q->fetch();if(!$connection)throw new \RuntimeException('This Active911 connection has no saved read-only credential.');
        try{
            $reusedToken=false;$token=$this->accessToken($connection, $reusedToken);
            $response=$this->authenticatedGet(self::API_ROOT.'/', $connection, $token, $reusedToken);$agency=$response['message']['agency']??null;
            if(!is_array($agency)||empty($agency['id']))throw new \RuntimeException('Active911 did not return the authorized agency.');
            $label=trim((string)($agency['name']??$agency['display_name']??$agency['id']));$summary='Active911 credential verified for '.$label.'. No alerts were listed or imported.';$this->state($connectionId,'success',$summary,true);
            return ['agency_id'=>(string)$agency['id'],'agency_name'=>$label,'summary'=>$summary];
        }catch(\Throwable $e){$message=$e->getMessage();$status=(str_contains(strtolower($message),'authentication')||str_contains(strtolower($message),'rejected'))?'authentication_failed':'provider_unavailable';$this->state($connectionId,$status,$message,false);throw $e;}
    }

    private function pollConnection(array $connection):array
    {
        $id=(int)$connection['id'];$reusedToken=false;$token=$this->accessToken($connection, $reusedToken);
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
                $payload=json_encode(['alert'=>$alert],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
                $ingested=(new CadIngest())->fixture($payload,'active911',(int)$connection['updated_by'],$id,['agency'=>$agencyKey,'pagegroup'=>$this->pagegroup($alert)]);
                if (($ingested['state'] ?? '') === 'imported' && Settings::get('active911.auto_create','0') === '1' && !empty($ingested['decision']['organization_id'])) {
                    $this->createDevelopmentIncident((int)$ingested['id'], (int)$ingested['decision']['organization_id'], $id, $parsed = $ingested['parsed']);
                }
                $state=(string)$ingested['state'];$result[$state]=($result[$state]??0)+1;
            }catch(\Throwable){$result['errors']++;}
        }
        $summary=sprintf('Read-only poll: %d alerts scanned; %d imported; %d updated; %d unchanged; %d record errors.',$result['scanned'],$result['imported'],$result['updated'],$result['unchanged'],$result['errors']);
        $this->state($id,$result['errors']?'completed_with_errors':'success',$summary,true);
        return $result;
    }

    /** Reuses the encrypted per-connection token cache until the provider expiry, or a cautious fallback window. */
    private function accessToken(array $connection, bool &$reused):string
    {
        $reused=false;$cached=(string)($connection['encrypted_access_token']??'');$expires=(string)($connection['access_token_expires_at']??'');
        if($cached!==''&&$expires!==''&&strtotime($expires)>time()+60){
            try{$token=trim(SecretBox::decrypt($cached,self::ACCESS_TOKEN_PURPOSE));if($token!==''){$reused=true;return $token;}}catch(\Throwable){$this->clearAccessToken((int)$connection['id']);}
        }
        $refresh=SecretBox::decrypt((string)$connection['encrypted_refresh_token'],'active911-refresh-token');$response=$this->post(self::TOKEN_URL,['refresh_token'=>$refresh]);$token=trim((string)($response['access_token']??''));
        if($token==='')throw new \RuntimeException('Active911 rejected the stored refresh token.');
        $ttl=$this->tokenTtl($response);$expiresAt=date('Y-m-d H:i:s',time()+$ttl);
        Database::connection()->prepare('UPDATE cad_provider_adapter_states SET encrypted_access_token=?,access_token_expires_at=?,updated_at=NOW() WHERE connection_id=?')->execute([SecretBox::encrypt($token,self::ACCESS_TOKEN_PURPOSE),$expiresAt,(int)$connection['id']]);
        $connection['encrypted_access_token']=null;$connection['access_token_expires_at']=$expiresAt;
        return $token;
    }
    private function tokenTtl(array $response):int
    {
        $seconds=filter_var($response['expires_in']??null,FILTER_VALIDATE_INT);
        if($seconds!==false&&$seconds>=120)return min($seconds,86400);
        return self::ACCESS_TOKEN_FALLBACK_TTL_SECONDS;
    }
    /** Retries once only when a reused cached token is rejected; a fresh token is never retried. */
    private function authenticatedGet(string $url,array &$connection,string &$token,bool &$reused):array
    {
        try{return $this->get($url,$token);}catch(\Throwable $e){
            if(!$reused||!str_contains(strtolower($e->getMessage()),'authentication was rejected'))throw $e;
            $this->clearAccessToken((int)$connection['id']);$connection['encrypted_access_token']=null;$connection['access_token_expires_at']=null;$token=$this->accessToken($connection,$reused);return $this->get($url,$token);
        }
    }
    private function clearAccessToken(int $connectionId):void
    {
        Database::connection()->prepare('UPDATE cad_provider_adapter_states SET encrypted_access_token=NULL,access_token_expires_at=NULL,updated_at=NOW() WHERE connection_id=?')->execute([$connectionId]);
    }
    private function pagegroup(array $alert):?string
    {
        if (preg_match('/(?:^|[\r\n])\s*WS\s*:\s*([^\r\n]+)/i', (string) ($alert['details'] ?? ''), $match)) return mb_substr(trim($match[1]),0,190) ?: null;
        return null;
    }
    /** Development-only local incident creation for a newly imported, explicitly routed event. */
    private function createDevelopmentIncident(int $eventId,int $organizationId,int $connectionId,array $event):void
    {
        $pdo=Database::connection();$type=(int)$pdo->query('SELECT id FROM incident_types WHERE is_active=1 ORDER BY sort_order,id LIMIT 1')->fetchColumn();$priority=(int)$pdo->query('SELECT id FROM incident_priorities WHERE is_active=1 ORDER BY level,id LIMIT 1')->fetchColumn();$status=(int)$pdo->query("SELECT id FROM incident_statuses WHERE slug='open' AND is_active=1 LIMIT 1")->fetchColumn();
        if(!$status)$status=(int)$pdo->query('SELECT id FROM incident_statuses WHERE is_active=1 ORDER BY sort_order,id LIMIT 1')->fetchColumn();if(!$type||!$priority||!$status)throw new \RuntimeException('Active911 development auto-create needs active incident type, priority, and status records.');
        $q=$pdo->prepare('SELECT updated_by FROM cad_provider_connections WHERE id=?');$q->execute([$connectionId]);$user=(int)$q->fetchColumn();if(!$user)throw new \RuntimeException('Active911 connection has no valid configuring user.');
        $temporary='PENDING-'.bin2hex(random_bytes(8));$name=mb_substr(trim((string)($event['event_type']??'Active911 dispatch')),0,190);$opened=(string)($event['dispatched_at']??date('Y-m-d H:i:s'));
        $pdo->beginTransaction();try{$pdo->prepare('INSERT INTO incidents(organization_id,incident_number,name,type_id,status_id,priority_id,description,address,location_description,latitude,longitude,is_restricted,record_classification,reported_at,opened_at,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW())')->execute([$organizationId,$temporary,$name,$type,$status,$priority,mb_substr((string)($event['details']??''),0,50000),mb_substr((string)($event['address']??''),0,255),mb_substr(trim(implode(', ',array_filter([(string)($event['place_name']??''),(string)($event['city']??'')]))),0,255),$event['latitude']??null,$event['longitude']??null,0,'Operational',$opened,$opened,$user,$user]);$incident=(int)$pdo->lastInsertId();$number='INC-'.date('Y').'-'.str_pad((string)$incident,5,'0',STR_PAD_LEFT);$pdo->prepare('UPDATE incidents SET incident_number=? WHERE id=?')->execute([$number,$incident]);$pdo->prepare("INSERT INTO cad_incident_links(cad_event_id,incident_id,link_type,linked_by,linked_at) VALUES(?,?,'primary',?,NOW())")->execute([$eventId,$incident,$user]);$pdo->prepare("UPDATE cad_events SET review_state='linked',reviewed_by=?,reviewed_at=NOW(),review_note='Development auto-created incident' WHERE id=?")->execute([$user,$eventId]);$pdo->commit();Audit::log('active911.development_incident_auto_created','incident',$incident,['cad_event_id'=>$eventId,'organization_id'=>$organizationId]);}catch(\Throwable $e){if($pdo->inTransaction())$pdo->rollBack();throw $e;}
    }
    private function get(string $url,string $token):array{return $this->request($url,'GET',null,'Authorization: Bearer '.$token,'Accept: application/json');}
    private function post(string $url,array $fields):array{return $this->request($url,'POST',http_build_query($fields),'Accept: application/json','Content-Type: application/x-www-form-urlencoded');}
    private function request(string $url,string $method,?string $body,string ...$headers):array
    {
        $ch=curl_init($url);if($ch===false)throw new \RuntimeException('Unable to initialize an Active911 request.');
        curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>30,CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_HTTPHEADER=>$headers]);if($body!==null)curl_setopt($ch,CURLOPT_POSTFIELDS,$body);
        $raw=curl_exec($ch);$error=curl_error($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$contentType=strtolower((string)curl_getinfo($ch,CURLINFO_CONTENT_TYPE));unset($ch);
        if($raw===false)throw new \RuntimeException('Active911 request failed: '.($error?:'network error'));if($status===401||$status===403)throw new \RuntimeException('Active911 authentication was rejected.');if($status===429)throw new \RuntimeException('Active911 rate limited this poll.');if($status<200||$status>=300)throw new \RuntimeException('Active911 returned HTTP '.$status.'.');
        // Active911's token endpoint may return JSON with a generic content type.
        // Validate the body itself rather than rejecting an otherwise valid response header.
        try{$decoded=json_decode($raw,true,64,JSON_THROW_ON_ERROR);}catch(\Throwable){throw new \RuntimeException('Active911 returned invalid JSON'.($contentType!==''?' (content type: '.$contentType.')':'').'.');}if(!is_array($decoded))throw new \RuntimeException('Active911 returned an invalid response.');if(($decoded['result']??'success')==='error')throw new \RuntimeException('Active911 reported an error.');return $decoded;
    }
    private function state(int $connectionId,string $status,string $summary,bool $success):void
    {
        $pdo=Database::connection();$pdo->prepare('UPDATE cad_provider_adapter_states SET last_check_at=NOW(),last_success_at=IF(?,NOW(),last_success_at),last_status=?,diagnostic_summary=?,consecutive_failures=IF(?,0,consecutive_failures+1),updated_at=NOW() WHERE connection_id=?')->execute([$success?1:0,$status,mb_substr($summary,0,500),$success?1:0,$connectionId]);
        $pdo->prepare('UPDATE cad_provider_connections SET last_check_at=NOW(),last_success_at=IF(?,NOW(),last_success_at),last_status=?,last_error=?,updated_at=NOW() WHERE id=?')->execute([$success?1:0,$status,$success?null:mb_substr($summary,0,1000),$connectionId]);
    }
}
