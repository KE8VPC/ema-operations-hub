<?php
declare(strict_types=1);
namespace Modules\Active911Cad;

use App\Core\Database;
use App\Core\SecretBox;

/** Read-only Active911 OAuth alert importer. It never invokes a write endpoint. */
final class Active911Importer
{
    private const TOKEN_URL='https://console.active911.com/interface/dev/api_access.php';
    private const API_ROOT='https://access.active911.com/interface/open_api/api';

    public function poll():array
    {
        if(!extension_loaded('curl'))throw new \RuntimeException('PHP cURL is required for Active911 polling.');
        if(!SecretBox::available())throw new \RuntimeException('Protected secret storage is unavailable. Check System Health.');
        $pdo=Database::connection();
        $connections=$pdo->query("SELECT c.*,s.poll_interval_seconds FROM cad_provider_connections c JOIN cad_provider_adapter_states s ON s.connection_id=c.id WHERE c.adapter_mode='active911_oauth' AND c.is_enabled=1 AND c.credential_state='configured' AND s.polling_enabled=1 ORDER BY c.id")->fetchAll();
        $result=['scanned'=>0,'imported'=>0,'updated'=>0,'unchanged'=>0,'waiting'=>0,'errors'=>0,'message'=>'Active911 read-only poll completed.'];
        foreach($connections as $connection){
            try{$one=$this->pollConnection($connection);foreach(['scanned','imported','updated','unchanged','waiting','errors'] as $key)$result[$key]+=(int)($one[$key]??0);}catch(\Throwable $e){$result['errors']++;$this->state((int)$connection['id'],'provider_unavailable',$e->getMessage(),false);}
        }
        return $result;
    }

    private function pollConnection(array $connection):array
    {
        $id=(int)$connection['id'];$token=$this->accessToken(SecretBox::decrypt((string)$connection['encrypted_refresh_token'],'active911-refresh-token'));
        $agencyResponse=$this->get(self::API_ROOT.'/', $token);$agency=$agencyResponse['message']['agency']??null;
        if(!is_array($agency)||empty($agency['id']))throw new \RuntimeException('Active911 did not return the authorized agency.');
        $agencyKey=(string)$agency['id'];$alertsResponse=$this->get(self::API_ROOT.'/alerts?alert_minutes=1440',$token);$alerts=$alertsResponse['message']['alerts']??null;
        if(!is_array($alerts))throw new \RuntimeException('Active911 did not return an alert list.');
        $result=['scanned'=>0,'imported'=>0,'updated'=>0,'unchanged'=>0,'waiting'=>0,'errors'=>0];
        foreach(array_slice($alerts,0,250) as $item){
            $alertId=filter_var(is_array($item)?($item['id']??null):null,FILTER_VALIDATE_INT);if(!$alertId)continue;
            $result['scanned']++;
            try{
                $detail=$this->get(self::API_ROOT.'/alerts/'.$alertId,$token);$alert=$detail['message']['alert']??null;if(!is_array($alert))throw new \RuntimeException('Active911 returned an invalid alert record.');
                $payload=json_encode(['alert'=>$alert],JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_THROW_ON_ERROR);
                $ingested=(new CadIngest())->fixture($payload,'active911',(int)$connection['updated_by'],$id,['agency'=>$agencyKey]);
                $state=(string)$ingested['state'];$result[$state]=($result[$state]??0)+1;
            }catch(\Throwable){$result['errors']++;}
        }
        $summary=sprintf('Read-only poll: %d alerts scanned; %d imported; %d updated; %d unchanged; %d record errors.',$result['scanned'],$result['imported'],$result['updated'],$result['unchanged'],$result['errors']);
        $this->state($id,$result['errors']?'completed_with_errors':'success',$summary,true);
        return $result;
    }

    private function accessToken(string $refresh):string
    {
        $response=$this->post(self::TOKEN_URL,['refresh_token'=>$refresh]);$token=trim((string)($response['access_token']??''));if($token==='')throw new \RuntimeException('Active911 rejected the stored refresh token.');return $token;
    }
    private function get(string $url,string $token):array{return $this->request($url,'GET',null,['Authorization: Bearer '.$token,'Accept: application/json']);}
    private function post(string $url,array $fields):array{return $this->request($url,'POST',http_build_query($fields),'Accept: application/json','Content-Type: application/x-www-form-urlencoded');}
    private function request(string $url,string $method,?string $body,string ...$headers):array
    {
        $ch=curl_init($url);if($ch===false)throw new \RuntimeException('Unable to initialize an Active911 request.');
        curl_setopt_array($ch,[CURLOPT_RETURNTRANSFER=>true,CURLOPT_FOLLOWLOCATION=>false,CURLOPT_CONNECTTIMEOUT=>10,CURLOPT_TIMEOUT=>30,CURLOPT_CUSTOMREQUEST=>$method,CURLOPT_HTTPHEADER=>$headers]);if($body!==null)curl_setopt($ch,CURLOPT_POSTFIELDS,$body);
        $raw=curl_exec($ch);$error=curl_error($ch);$status=(int)curl_getinfo($ch,CURLINFO_RESPONSE_CODE);$contentType=strtolower((string)curl_getinfo($ch,CURLINFO_CONTENT_TYPE));curl_close($ch);
        if($raw===false)throw new \RuntimeException('Active911 request failed: '.($error?:'network error'));if($status===401||$status===403)throw new \RuntimeException('Active911 authentication was rejected.');if($status===429)throw new \RuntimeException('Active911 rate limited this poll.');if($status<200||$status>=300)throw new \RuntimeException('Active911 returned HTTP '.$status.'.');if(!str_contains($contentType,'json'))throw new \RuntimeException('Active911 returned an unexpected content type.');
        try{$decoded=json_decode($raw,true,64,JSON_THROW_ON_ERROR);}catch(\Throwable){throw new \RuntimeException('Active911 returned invalid JSON.');}if(!is_array($decoded))throw new \RuntimeException('Active911 returned an invalid response.');if(($decoded['result']??'success')==='error')throw new \RuntimeException('Active911 reported an error.');return $decoded;
    }
    private function state(int $connectionId,string $status,string $summary,bool $success):void
    {
        $pdo=Database::connection();$pdo->prepare('UPDATE cad_provider_adapter_states SET last_check_at=NOW(),last_success_at=IF(?,NOW(),last_success_at),last_status=?,diagnostic_summary=?,consecutive_failures=IF(?,0,consecutive_failures+1),updated_at=NOW() WHERE connection_id=?')->execute([$success?1:0,$status,mb_substr($summary,0,500),$success?1:0,$connectionId]);
        $pdo->prepare('UPDATE cad_provider_connections SET last_check_at=NOW(),last_success_at=IF(?,NOW(),last_success_at),last_status=?,last_error=?,updated_at=NOW() WHERE id=?')->execute([$success?1:0,$status,$success?null:mb_substr($summary,0,1000),$connectionId]);
    }
}
