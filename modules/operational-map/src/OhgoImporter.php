<?php
declare(strict_types=1);
namespace Modules\OperationalMap;

use App\Core\Database;
use App\Core\SecretBox;
use App\Core\Settings;

final class OhgoImporter
{
    public function poll(): array
    {
        if (Settings::get('mapping.ohgo.enabled', '0') !== '1') throw new \RuntimeException('OHGO synchronization is disabled.');
        $encrypted = (string) Settings::get('mapping.ohgo.api_key', '');
        if ($encrypted === '') throw new \RuntimeException('Configure an OHGO API key before synchronization.');
        $key = SecretBox::decrypt($encrypted, 'ohgo-api-key');
        $query = $this->query();
        $pdo = Database::connection();
        $runToken = bin2hex(random_bytes(16));
        $counts = ['scanned' => 0, 'imported' => 0, 'updated' => 0, 'unchanged' => 0, 'expired' => 0, 'errors' => 0, 'message' => 'OHGO synchronization completed.'];
        foreach (['incidents', 'construction'] as $resource) {
            $response = (new OhgoClient())->request($resource, $query, $key);
            foreach ($response['Results'] as $record) {
                if (!is_array($record)) { $counts['errors']++; continue; }
                $counts['scanned']++;
                $normalized = $this->normalize($resource, $record, (string)($response['LastUpdated'] ?? ''));
                if ($normalized === null) { $counts['errors']++; continue; }
                $existing = $pdo->prepare('SELECT id,payload_hash FROM ohgo_provider_records WHERE resource_type=? AND provider_id=?');
                $existing->execute([$resource, $normalized['provider_id']]);
                $row = $existing->fetch();
                $values = [$normalized['title'],$normalized['description'],$normalized['category'],$normalized['route_name'],$normalized['direction'],$normalized['road_status'],$normalized['latitude'],$normalized['longitude'],$normalized['geometry_json'],$normalized['start_at'],$normalized['end_at'],$normalized['provider_updated_at'],$normalized['source_url'],$normalized['payload_hash'],$normalized['payload_json'],$runToken];
                if (!$row) {
                    $pdo->prepare('INSERT INTO ohgo_provider_records(resource_type,provider_id,title,description,category,route_name,direction,road_status,latitude,longitude,geometry_json,start_at,end_at,provider_updated_at,source_url,payload_hash,payload_json,first_seen_at,last_seen_at,last_run_token,is_active,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,NOW(),NOW(),?,1,NOW())')->execute([$resource,$normalized['provider_id'],...$values]);
                    $counts['imported']++;
                } elseif (hash_equals((string)$row['payload_hash'], $normalized['payload_hash'])) {
                    $pdo->prepare('UPDATE ohgo_provider_records SET last_seen_at=NOW(),last_run_token=?,is_active=1,expired_at=NULL,updated_at=NOW() WHERE id=?')->execute([$runToken,$row['id']]);
                    $counts['unchanged']++;
                } else {
                    $pdo->prepare('UPDATE ohgo_provider_records SET title=?,description=?,category=?,route_name=?,direction=?,road_status=?,latitude=?,longitude=?,geometry_json=?,start_at=?,end_at=?,provider_updated_at=?,source_url=?,payload_hash=?,payload_json=?,last_seen_at=NOW(),last_run_token=?,is_active=1,expired_at=NULL,updated_at=NOW() WHERE id=?')->execute([...$values,$row['id']]);
                    $counts['updated']++;
                }
            }
            $grace = max(15, min(1440, (int) Settings::get('mapping.ohgo.grace_minutes', '180')));
            $expire = $pdo->prepare('UPDATE ohgo_provider_records SET is_active=0,expired_at=NOW(),updated_at=NOW() WHERE resource_type=? AND is_active=1 AND last_run_token<>? AND last_seen_at<?');
            $expire->execute([$resource, $runToken, date('Y-m-d H:i:s', time()-$grace*60)]);
            $counts['expired'] += $expire->rowCount();
        }
        Settings::set('mapping.ohgo.last_status', $counts['errors'] ? 'completed_with_errors' : 'success', null);
        Settings::set('mapping.ohgo.last_message', sprintf('Scanned %d; imported %d; updated %d; unchanged %d; expired %d; errors %d.', $counts['scanned'],$counts['imported'],$counts['updated'],$counts['unchanged'],$counts['expired'],$counts['errors']), null);
        Settings::set('mapping.ohgo.last_checked_at', date('Y-m-d H:i:s'), null);
        if (!$counts['errors']) Settings::set('mapping.ohgo.last_success_at', date('Y-m-d H:i:s'), null);
        return $counts;
    }

    public function test(#[\SensitiveParameter] string $apiKey): array
    {
        $query=$this->query();unset($query['page-all']);$query['page-size']=1;
        $response = (new OhgoClient())->request('incidents', $query, $apiKey);
        return ['count' => (int)($response['TotalResultCount'] ?? count($response['Results'])), 'last_updated' => (string)($response['LastUpdated'] ?? '')];
    }

    private function query(array $override = []): array
    {
        $sw = trim((string) Settings::get('mapping.ohgo.bounds_sw', ''));
        $ne = trim((string) Settings::get('mapping.ohgo.bounds_ne', ''));
        if (!$this->coordinatePair($sw) || !$this->coordinatePair($ne)) throw new \RuntimeException('Configure a valid OHGO southwest and northeast map boundary.');
        return array_merge(['map-bounds-sw' => $sw, 'map-bounds-ne' => $ne, 'page-all' => 'true'], $override);
    }

    private function coordinatePair(string $value): bool
    {
        if (!preg_match('/^\s*(-?\d+(?:\.\d+)?)\s*,\s*(-?\d+(?:\.\d+)?)\s*$/', $value, $match)) return false;
        return (float)$match[1] >= -90 && (float)$match[1] <= 90 && (float)$match[2] >= -180 && (float)$match[2] <= 180;
    }

    private function normalize(string $resource, array $record, string $providerUpdated): ?array
    {
        $get = static function(array $source, string $key, mixed $default = null): mixed { foreach ($source as $name => $value) if (strcasecmp((string)$name, $key) === 0) return $value; return $default; };
        $id = trim((string)$get($record, 'Id', ''));
        $lat = filter_var($get($record, 'Latitude'), FILTER_VALIDATE_FLOAT);
        $lon = filter_var($get($record, 'Longitude'), FILTER_VALIDATE_FLOAT);
        if ($id === '' || $lat === false || $lon === false || $lat < -90 || $lat > 90 || $lon < -180 || $lon > 180) return null;
        $payload = json_encode($record, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $location = trim((string)$get($record, 'Location', ''));
        $route = trim((string)$get($record, 'RouteName', ''));
        $description = trim((string)$get($record, 'Description', ''));
        $geometry = $this->geometry($resource, $record, $get, (float)$lon, (float)$lat);
        return [
            'provider_id' => substr($id,0,190), 'title' => substr($location !== '' ? $location : ($route !== '' ? $route : ucfirst($resource)),0,500),
            'description' => $description !== '' ? $description : null, 'category' => $this->text($get($record,'Category'),100), 'route_name' => $this->text($route,190),
            'direction' => $this->text($get($record,'Direction'),100), 'road_status' => $this->text($get($record,$resource==='incidents'?'RoadStatus':'Status'),100),
            'latitude' => $lat, 'longitude' => $lon, 'geometry_json' => json_encode($geometry, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR),
            'start_at' => $this->date($get($record,'StartDate')), 'end_at' => $this->date($get($record,'EndDate')), 'provider_updated_at' => $this->date($providerUpdated),
            'source_url' => 'https://publicapi.ohgo.com/api/v1/'.$resource.'/'.rawurlencode($id), 'payload_hash' => hash('sha256',$payload), 'payload_json' => $payload,
        ];
    }

    private function geometry(string $resource, array $record, callable $get, float $lon, float $lat): array
    {
        $lines=[];
        if ($resource==='incidents') {
            $details=$get($record,'RoadClosureDetails'); if(is_array($details)){ $line=$get($details,'Polyline'); if($this->validLine($line))$lines[]=$line; }
        } else {
            $zones=$get($record,'WorkZones',[]); if(is_array($zones))foreach($zones as $zone)if(is_array($zone)){ $line=$get($zone,'Polyline'); if($this->validLine($line))$lines[]=$line; }
            $detours=$get($record,'Detours',[]); if(is_array($detours))foreach($detours as $detour)if(is_array($detour)){ $routes=$get($detour,'DetourRoutes',[]);if(is_array($routes))foreach($routes as $route)if(is_array($route)){ $line=$get($route,'Polyline');if($this->validLine($line))$lines[]=$line; } }
        }
        if(count($lines)===1)return ['type'=>'LineString','coordinates'=>$lines[0]];
        if(count($lines)>1)return ['type'=>'MultiLineString','coordinates'=>$lines];
        return ['type'=>'Point','coordinates'=>[$lon,$lat]];
    }

    private function validLine(mixed $line): bool
    {
        if(!is_array($line)||count($line)<2)return false;foreach($line as $point)if(!is_array($point)||count($point)<2||!is_numeric($point[0])||!is_numeric($point[1])||(float)$point[0]<-180||(float)$point[0]>180||(float)$point[1]<-90||(float)$point[1]>90)return false;return true;
    }
    private function text(mixed $value,int $max):?string{$value=trim((string)$value);return $value===''?null:mb_substr($value,0,$max);}
    private function date(mixed $value):?string{$value=trim((string)$value);if($value==='')return null;$time=strtotime($value);return $time===false?null:date('Y-m-d H:i:s',$time);}
}
