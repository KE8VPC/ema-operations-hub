<?php
declare(strict_types=1);
namespace App\Core;

/** Manually recorded outside agencies are contacts/evidence, never local tenants. */
final class ParticipatingAgencies
{
    public static function ready():bool
    {
        return ConfigurationBackup::exists(Database::connection(),'participating_agencies')
            && ConfigurationBackup::exists(Database::connection(),'incident_participating_agencies');
    }

    public static function directory(bool $includeInactive=false):array
    {
        if(!self::ready())return [];
        $q=Database::connection()->prepare('SELECT * FROM participating_agencies WHERE owner_organization_id=?'.($includeInactive?'':' AND is_active=1').' ORDER BY name,id');
        $q->execute([SingleAgencyMode::organizationId()]);return $q->fetchAll();
    }

    public static function saveDirectory(int $id,string $name,string $abbreviation,string $notes,bool $active,int $actor):int
    {
        if(!self::ready())throw new HttpException(409,'Apply the single-agency participation update first.');
        $owner=SingleAgencyMode::organizationId();SingleAgencyMode::requireOrganization($owner);
        $name=trim($name);$abbreviation=trim($abbreviation);$notes=trim($notes);
        if($name===''||mb_strlen($name)>190||mb_strlen($abbreviation)>40||mb_strlen($notes)>4000||preg_match('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u',$name.$abbreviation.$notes))throw new HttpException(422,'Enter a name up to 190 characters, abbreviation up to 40, and notes up to 4000.');
        $pdo=Database::connection();
        if($id){
            $q=$pdo->prepare('SELECT id FROM participating_agencies WHERE id=? AND owner_organization_id=?');$q->execute([$id,$owner]);if(!$q->fetchColumn())throw new HttpException(404,'Participating agency not found.');
            $pdo->prepare('UPDATE participating_agencies SET name=?,abbreviation=?,notes=?,is_active=?,updated_by=?,updated_at=NOW() WHERE id=? AND owner_organization_id=?')->execute([$name,$abbreviation?:null,$notes?:null,(int)$active,$actor,$id,$owner]);
        }else{
            $pdo->prepare('INSERT INTO participating_agencies(owner_organization_id,name,abbreviation,notes,is_active,created_by,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,NOW(),NOW())')->execute([$owner,$name,$abbreviation?:null,$notes?:null,(int)$active,$actor,$actor]);$id=(int)$pdo->lastInsertId();
        }
        return $id;
    }

    public static function forIncident(int $incident):array
    {
        $owner=Database::connection()->prepare('SELECT organization_id FROM incidents WHERE id=?');$owner->execute([$incident]);$id=$owner->fetchColumn();if($id===false)throw new HttpException(404,'Incident not found.');SingleAgencyMode::requireOrganization((int)$id);
        // Historical participation is retained as source evidence, without its access grants.
        $q=Database::connection()->prepare('SELECT io.*,o.name organization_name FROM incident_organizations io JOIN organizations o ON o.id=io.organization_id WHERE io.incident_id=? ORDER BY o.name');$q->execute([$incident]);$rows=$q->fetchAll();
        foreach($rows as &$row)$row['legacy_participation']=true;unset($row);
        if(self::ready()){
            $q=Database::connection()->prepare('SELECT p.*,p.agency_name organization_name FROM incident_participating_agencies p JOIN incidents i ON i.id=p.incident_id WHERE p.incident_id=? AND i.organization_id=? ORDER BY p.agency_name');$q->execute([$incident,SingleAgencyMode::organizationId()]);$rows=array_merge($rows,$q->fetchAll());
        }
        return $rows;
    }

    public static function saveParticipation(int $incident,int $agency,array $data,int $actor):void
    {
        if(!self::ready())throw new HttpException(409,'Apply the single-agency participation update first.');
        $pdo=Database::connection();$owner=SingleAgencyMode::organizationId();
        $q=$pdo->prepare('SELECT organization_id FROM incidents WHERE id=?');$q->execute([$incident]);$actual=$q->fetchColumn();if($actual===false)throw new HttpException(404,'Incident not found.');SingleAgencyMode::requireOrganization((int)$actual);
        $q=$pdo->prepare('SELECT name FROM participating_agencies WHERE id=? AND owner_organization_id=? AND is_active=1');$q->execute([$agency,$owner]);$name=$q->fetchColumn();if(!$name)throw new HttpException(422,'Choose an active manually entered participating agency.');
        $pdo->prepare('INSERT INTO incident_participating_agencies(incident_id,participating_agency_id,agency_name,role_name,participation_type,participation_status,dispatched_at,arrived_at,released_at,updated_by,created_at,updated_at) VALUES(?,?,?,?,?,?,?,?,?,?,NOW(),NOW()) ON DUPLICATE KEY UPDATE role_name=VALUES(role_name),participation_type=VALUES(participation_type),participation_status=VALUES(participation_status),dispatched_at=VALUES(dispatched_at),arrived_at=VALUES(arrived_at),released_at=VALUES(released_at),updated_by=VALUES(updated_by),updated_at=NOW()')
            ->execute([$incident,$agency,$name,$data['role']?:null,$data['type'],$data['status'],$data['dispatched'],$data['arrived'],$data['released'],$actor]);
    }
}
