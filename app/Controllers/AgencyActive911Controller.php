<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\{Audit, Auth, Csrf, Database, HttpException, ModuleRegistry, Request, SecretBox, Session, Url, View};

final class AgencyActive911Controller
{
    public function index(): void
    {
        $organization = $this->organization();
        $this->module();
        $pdo = Database::connection();
        $profile = (int) $pdo->query("SELECT id FROM cad_provider_profiles WHERE provider_key='active911'")->fetchColumn();
        if (!$profile) throw new HttpException(409, 'Apply the Active911 / CAD module migrations first.');

        $connectionsQuery = $pdo->prepare("SELECT c.*, s.poll_interval_seconds, s.polling_enabled, s.last_status adapter_status, s.diagnostic_summary FROM cad_provider_connections c LEFT JOIN cad_provider_adapter_states s ON s.connection_id=c.id WHERE c.provider_profile_id=? AND c.organization_id=? ORDER BY c.id");
        $connectionsQuery->execute([$profile, (int) $organization['id']]);
        $connections = $connectionsQuery->fetchAll();
        $connectionIds = array_map(static fn(array $connection): int => (int) $connection['id'], $connections);
        $routes = []; $members = [];
        if ($connectionIds) {
            $marks = implode(',', array_fill(0, count($connectionIds), '?'));
            $routesQuery = $pdo->prepare("SELECT r.* FROM cad_connection_routes r WHERE r.connection_id IN ($marks) AND r.organization_id=? ORDER BY r.priority,r.match_kind,r.match_value");
            $routesQuery->execute([...$connectionIds, (int) $organization['id']]);
            $routes = $routesQuery->fetchAll();
            $membersQuery = $pdo->prepare("SELECT m.*, p.display_name parent_name FROM cad_connection_members m LEFT JOIN cad_connection_members p ON p.id=m.parent_member_id WHERE m.connection_id IN ($marks) AND (m.organization_id=? OR m.organization_id IS NULL) ORDER BY m.connection_id, COALESCE(p.display_name,m.display_name),m.member_type,m.display_name");
            $membersQuery->execute([...$connectionIds, (int) $organization['id']]);
            $members = $membersQuery->fetchAll();
        }
        $pollService = $pdo->query("SELECT is_enabled,allow_pseudo_cron FROM scheduled_jobs WHERE job_key='active911_alert_poll'")->fetch() ?: ['is_enabled'=>0,'allow_pseudo_cron'=>0];
        View::render('admin/agency-active911', compact('organization', 'connections', 'routes', 'members', 'pollService'));
    }

    public function save(): void
    {
        $organization = $this->organization(); $this->module(); Csrf::verify(); $pdo = Database::connection();
        $profile = (int) $pdo->query("SELECT id FROM cad_provider_profiles WHERE provider_key='active911'")->fetchColumn();
        if (!$profile) throw new HttpException(409, 'Apply the Active911 / CAD module migrations first.');
        $id=(int)Request::input('connection_id'); $name=trim((string)Request::input('connection_name')); $externalId=trim((string)Request::input('external_agency_id')); $externalName=trim((string)Request::input('external_agency_name')); $refresh=trim((string)Request::input('refresh_token')); $interval=max(60,min(3600,(int)Request::input('poll_interval_seconds',300))); $enabled=Request::input('polling_enabled')==='1';
        if ($name==='' || mb_strlen($name)>190 || mb_strlen($externalId)>190 || mb_strlen($externalName)>190) throw new HttpException(422,'Enter a valid agency connection name and optional provider agency details.');
        if ($refresh!=='' && !SecretBox::available()) throw new HttpException(503,'Protected secret storage is unavailable. Check System Health.');
        $user=(int)Auth::user()['id']; $existing=null;
        if ($id) { $q=$pdo->prepare('SELECT * FROM cad_provider_connections WHERE id=? AND provider_profile_id=? AND organization_id=?'); $q->execute([$id,$profile,(int)$organization['id']]); $existing=$q->fetch(); if(!$existing) throw new HttpException(404,'Agency Active911 connection not found.'); }
        $token=$refresh!=='' ? SecretBox::encrypt($refresh,'active911-refresh-token') : (string)($existing['encrypted_refresh_token']??''); $state=$token!==''?'configured':'none';
        if($enabled&&$state!=='configured') throw new HttpException(422,'Enter the Active911 refresh token before enabling this agency connection.');
        $pdo->beginTransaction();
        try {
            if($existing) $pdo->prepare("UPDATE cad_provider_connections SET connection_name=?,external_agency_id=?,external_agency_name=?,adapter_mode='active911_oauth',requested_scopes='read_agency read_alert',encrypted_refresh_token=?,credential_state=?,is_enabled=?,last_status=IF(?,'configured','disabled'),last_error=NULL,updated_by=?,updated_at=NOW() WHERE id=?")->execute([$name,$externalId?:null,$externalName?:null,$token?:null,$state,$enabled?1:0,$enabled?1:0,$user,$id]);
            else { $pdo->prepare("INSERT INTO cad_provider_connections(provider_profile_id,organization_id,connection_name,connection_scope,external_agency_id,external_agency_name,adapter_mode,requested_scopes,credential_state,encrypted_refresh_token,is_enabled,last_status,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,'organization',?,?, 'active911_oauth','read_agency read_alert',?,?,?,IF(?,'configured','disabled'),?,?,NOW(),NOW())")->execute([$profile,(int)$organization['id'],$name,$externalId?:null,$externalName?:null,$state,$token?:null,$enabled?1:0,$enabled?1:0,$user,$user]); $id=(int)$pdo->lastInsertId(); }
            if($refresh!==''&&$existing) $pdo->prepare('UPDATE cad_provider_adapter_states SET encrypted_access_token=NULL,access_token_expires_at=NULL WHERE connection_id=?')->execute([$id]);
            $summary=$enabled?'Agency read-only polling is enabled. Use Poll agency now for an immediate import, or wait for the shared polling service.':'Agency connection saved with polling disabled.';
            $pdo->prepare("INSERT INTO cad_provider_adapter_states(connection_id,contract_version,poll_interval_seconds,polling_enabled,last_status,diagnostic_summary,updated_by,updated_at) VALUES(?,?,?,?,'not_checked',?,?,NOW()) ON DUPLICATE KEY UPDATE contract_version=VALUES(contract_version),poll_interval_seconds=VALUES(poll_interval_seconds),polling_enabled=VALUES(polling_enabled),diagnostic_summary=VALUES(diagnostic_summary),updated_by=VALUES(updated_by),updated_at=NOW()")->execute([$id,'active911-oauth-read-v1',$interval,$enabled?1:0,$summary,$user]);
            $pdo->commit();
        } catch (\Throwable $e) { if($pdo->inTransaction())$pdo->rollBack(); throw $e; }
        Audit::log('agency_active911.connection_saved','cad_provider_connection',$id,['organization_id'=>(int)$organization['id'],'polling_enabled'=>$enabled,'refresh_token_replaced'=>$refresh!=='']); Session::flash('success',$summary); Url::redirect('agency-admin/active911');
    }

    public function test(): void { $this->withConnection('testConnection', 'agency_active911.connection_tested', 'Active911 credential verified. No alerts were listed or imported.'); }
    public function poll(): void { $this->withConnection('pollConnectionById', 'agency_active911.poll_requested', 'Agency read-only polling completed. Review imported events in the agency queue.', true); }

    public function saveRoute(): void
    {
        $organization=$this->organization();$this->module();Csrf::verify();$connection=$this->ownedConnection((int)Request::input('connection_id'),$organization);$kind=(string)Request::input('match_kind');$value=trim((string)Request::input('match_value'));$priority=max(1,min(1000,(int)Request::input('priority',100)));
        if(!in_array($kind,['agency','pagegroup','unit','cad_code','fallback'],true)||($kind!=='fallback'&&$value==='')||mb_strlen($value)>190)throw new HttpException(422,'Enter a valid route.'); if($kind==='fallback')$value='';
        Database::connection()->prepare('INSERT INTO cad_connection_routes(connection_id,match_kind,match_value,organization_id,priority,is_active,created_by,created_at,updated_at) VALUES(?,?,?,?,?,1,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE priority=VALUES(priority),is_active=1,updated_at=NOW()')->execute([(int)$connection['id'],$kind,$value,(int)$organization['id'],$priority,(int)Auth::user()['id']]);
        Audit::log('agency_active911.route_saved','cad_provider_connection',(int)$connection['id'],['organization_id'=>(int)$organization['id'],'match_kind'=>$kind,'match_value'=>$value]); Session::flash('success','Agency routing rule saved.'); Url::redirect('agency-admin/active911');
    }

    public function deleteRoute(): void
    {
        $organization=$this->organization();$this->module();Csrf::verify();$id=(int)Request::input('route_id');
        $pdo=Database::connection();$q=$pdo->prepare('SELECT r.id,r.connection_id,r.match_kind,r.match_value FROM cad_connection_routes r JOIN cad_provider_connections c ON c.id=r.connection_id WHERE r.id=? AND r.organization_id=? AND c.organization_id=?');$q->execute([$id,(int)$organization['id'],(int)$organization['id']]);$route=$q->fetch();if(!$route)throw new HttpException(404,'Agency routing rule not found.');
        $pdo->prepare('DELETE FROM cad_connection_routes WHERE id=?')->execute([$id]);Audit::log('agency_active911.route_deleted','cad_provider_connection',(int)$route['connection_id'],['organization_id'=>(int)$organization['id'],'match_kind'=>$route['match_kind'],'match_value'=>$route['match_value']]);Session::flash('success','Agency routing rule deleted.');Url::redirect('agency-admin/active911');
    }

    public function saveMember(): void
    {
        $organization=$this->organization();$this->module();Csrf::verify();$connection=$this->ownedConnection((int)Request::input('connection_id'),$organization);$parent=(int)Request::input('parent_member_id');$type=(string)Request::input('member_type');$externalId=trim((string)Request::input('external_id'));$key=trim((string)Request::input('external_key'));$name=trim((string)Request::input('display_name'));
        if(!in_array($type,['agency','pagegroup','team','unit'],true)||$key===''||$name===''||mb_strlen($key)>190||mb_strlen($name)>190||mb_strlen($externalId)>190)throw new HttpException(422,'Enter a valid agency, subgroup, team, or unit.');
        $pdo=Database::connection(); if($parent){$q=$pdo->prepare('SELECT id FROM cad_connection_members WHERE id=? AND connection_id=? AND (organization_id=? OR organization_id IS NULL)');$q->execute([$parent,(int)$connection['id'],(int)$organization['id']]);if(!$q->fetchColumn())throw new HttpException(422,'The selected parent does not belong to this agency connection.');}
        $pdo->prepare("INSERT INTO cad_connection_members(connection_id,parent_member_id,member_type,external_id,external_key,display_name,organization_id,discovery_source,is_active,created_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,'manual',1,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE parent_member_id=VALUES(parent_member_id),external_id=VALUES(external_id),display_name=VALUES(display_name),organization_id=VALUES(organization_id),is_active=1,updated_at=NOW()")->execute([(int)$connection['id'],$parent?:null,$type,$externalId?:null,$key,$name,(int)$organization['id'],(int)Auth::user()['id']]);
        Audit::log('agency_active911.member_saved','cad_provider_connection',(int)$connection['id'],['organization_id'=>(int)$organization['id'],'member_type'=>$type,'external_key'=>$key]);Session::flash('success','Agency subgroup setting saved.');Url::redirect('agency-admin/active911');
    }

    private function withConnection(string $method,string $audit,string $success,bool $requiresEnabled=false):void
    {
        $organization=$this->organization();$this->module();Csrf::verify();$connection=$this->ownedConnection((int)Request::input('connection_id'),$organization,$requiresEnabled);$id=(int)$connection['id'];
        try {$result=(new \Modules\Active911Cad\Active911Importer())->{$method}($id);} catch(\Throwable $e) { Audit::log(str_replace('requested','failed',$audit),'cad_provider_connection',$id,['organization_id'=>(int)$organization['id']]);throw new HttpException(422,$e->getMessage()); }
        Audit::log($audit,'cad_provider_connection',$id,['organization_id'=>(int)$organization['id']]);Session::flash('success',$result['summary']??$success);Url::redirect('agency-admin/active911');
    }
    private function ownedConnection(int $id,array $organization,bool $enabled=false):array
    { $q=Database::connection()->prepare("SELECT c.* FROM cad_provider_connections c WHERE c.id=? AND c.organization_id=? AND c.adapter_mode='active911_oauth' AND c.credential_state='configured'".($enabled?' AND c.is_enabled=1':''));$q->execute([$id,(int)$organization['id']]);$row=$q->fetch();if(!$row)throw new HttpException(404,$enabled?'Agency Active911 connection is not enabled and ready for polling.':'Agency Active911 connection not found or not ready.');return $row; }
    private function module():void { $module=ModuleRegistry::get('active911-cad');if(!$module||!$module['enabled'])throw new HttpException(404,'Active911 / CAD Intake is not enabled.'); }
    private function organization():array { Auth::requirePermission('agency_admin.manage');$user=Auth::user();$id=(int)($user['organization_id']??0);$q=Database::connection()->prepare('SELECT * FROM organizations WHERE id=? AND is_active=1');$q->execute([$id]);$organization=$q->fetch();if(!$organization)throw new HttpException(403,'Your account does not have an active owning agency.');if(!Auth::isSystemAdmin()){$q=Database::connection()->prepare('SELECT 1 FROM user_organizations WHERE user_id=? AND organization_id=? AND is_active=1 AND can_manage_users=1');$q->execute([(int)$user['id'],$id]);if(!$q->fetchColumn())throw new HttpException(403,'Your active agency membership does not permit agency administration.');}return $organization; }
}
