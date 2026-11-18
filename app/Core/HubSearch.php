<?php
declare(strict_types=1);
namespace App\Core;

/** Read-through search: authorization precedes matching, limiting and rendering. */
final class HubSearch
{
    public const PAGE_SIZE = 50;
    public const MAX_PAGE = 1000;

    public const TYPES = ['incidents'=>'Incidents','documents'=>'Documents and policies','eoc'=>'EOC activations','erg'=>'ERG materials','safety'=>'NIOSH / safety references'];

    public static function available(string $module, string $permission): bool
    {
        return isset(ModuleRegistry::available()[$module]) && Auth::can($permission);
    }

    public static function search(string $query, int $agency = 0, string $type = '', int $page = 1): array
    {
        Auth::requireLogin();
        $query = mb_substr(trim($query), 0, 200);
        if ($agency < 0 || ($type !== '' && !isset(self::TYPES[$type]))) throw new HttpException(422, 'Select a valid search filter.');
        if ($page < 1 || $page > self::MAX_PAGE || ($page > 1 && $type === '')) throw new HttpException(422, 'Select a record category and a valid search page.');
        if (mb_strlen($query) < 2) return [];
        $offset = ($page - 1) * self::PAGE_SIZE;
        $groups = [];
        $pdo = Database::connection();
        if (($type === '' || $type === 'incidents') && self::available('incidents','incidents.view')) {
            [$scope,$args] = AgencyScope::incidentSql('i');
            [$restricted,$restrictedArgs] = AgencyScope::restrictionSql('i');
            $sql = "SELECT i.id,i.name title,i.incident_number detail,i.organization_id FROM incidents i WHERE i.voided_at IS NULL AND ($scope) AND ($restricted)";
            $args = [...$args,...$restrictedArgs];
            self::agency($sql,$args,'i.organization_id',$agency);
            $sql .= ' AND (LOCATE(?,i.name)>0 OR LOCATE(?,i.incident_number)>0) ORDER BY i.opened_at DESC,i.id DESC LIMIT 51 OFFSET '.$offset;
            $groups['incidents'] = self::rows($sql,[...$args,$query,$query],'incidents/view?id=');
        }
        if (($type === '' || $type === 'documents') && self::available('agency-procedures','procedures.view')) {
            $groups['documents'] = \Modules\AgencyProcedures\Procedures::search($query,$agency,$page);
        }
        if (($type === '' || $type === 'eoc') && self::available('eoc-coordination','eoc.view')) {
            [$scope,$args] = AgencyScope::eocSql('e');
            $sql = "SELECT e.id,e.name title,e.organization_id FROM eoc_activations e WHERE e.voided_at IS NULL AND ($scope)";
            self::agency($sql,$args,'e.organization_id',$agency);
            $groups['eoc'] = self::rows($sql.' AND LOCATE(?,e.name)>0 ORDER BY e.activated_at DESC,e.id DESC LIMIT 51 OFFSET '.$offset,[...$args,$query],'eoc/view?id=');
        }
        // Published reference catalogs are global; never describe them as agency-owned results.
        if (!$agency && ($type === '' || $type === 'erg') && self::available('emergency-response-guidebook','erg.view')) {
            $number = preg_replace('/^(UN|NA)\s*/i','',$query);
            $groups['erg'] = self::rows('SELECT m.id,m.material_name title,m.un_na_number detail FROM erg_materials m JOIN erg_editions e ON e.id=m.edition_id WHERE m.is_enabled=1 AND e.is_enabled=1 AND (LOCATE(?,m.material_name)>0 OR m.un_na_number=? OR CAST(m.guide_number AS CHAR)=?) ORDER BY m.un_na_number,m.id LIMIT 51 OFFSET '.$offset,[$query,$number,$query],'erg/material?id=');
        }
        if (!$agency && ($type === '' || $type === 'safety') && self::available('safety-references','safety_references.view')) {
            $groups['safety'] = self::rows("SELECT r.id,r.title,r.cas_number detail FROM safety_references r JOIN safety_reference_catalogs c ON c.id=r.catalog_id WHERE r.is_enabled=1 AND c.is_enabled=1 AND (LOCATE(?,r.title)>0 OR LOCATE(?,COALESCE(r.cas_number,''))>0 OR LOCATE(?,COALESCE(r.keywords,''))>0 OR LOCATE(?,COALESCE(r.analytes,''))>0) ORDER BY r.title,r.id LIMIT 51 OFFSET ".$offset,array_fill(0,4,$query),'safety-references/view?id=');
        }
        return $groups;
    }

    public static function types(): array
    {
        $sources = ['incidents'=>['incidents','incidents.view'],'documents'=>['agency-procedures','procedures.view'],'eoc'=>['eoc-coordination','eoc.view'],'erg'=>['emergency-response-guidebook','erg.view'],'safety'=>['safety-references','safety_references.view']];
        return array_filter(self::TYPES,static fn($key)=>self::available(...$sources[$key]),ARRAY_FILTER_USE_KEY);
    }

    public static function agencies(): array
    {
        Auth::requireLogin();$ids=[];$pdo=Database::connection();
        foreach(['incidents'=>['incidentSql','incidents','i'],'eoc'=>['eocSql','eoc_activations','e']] as $key=>$source){
            if(!isset(self::types()[$key]))continue;
            [$method,$table,$alias]=$source;[$scope,$args]=AgencyScope::$method($alias);
            if($key==='incidents'){[$restricted,$more]=AgencyScope::restrictionSql($alias);$scope="($scope) AND ($restricted)";$args=[...$args,...$more];}
            $q=$pdo->prepare("SELECT DISTINCT $alias.organization_id FROM $table $alias WHERE $alias.voided_at IS NULL AND ($scope)");$q->execute($args);$ids=[...$ids,...$q->fetchAll(\PDO::FETCH_COLUMN)];
        }
        if(isset(self::types()['documents']))$ids=[...$ids,...array_column(\Modules\AgencyProcedures\Procedures::organizations(),'id')];
        $ids=array_unique(array_map('intval',$ids));if(!$ids)return [];
        $q=$pdo->prepare('SELECT id,name FROM organizations WHERE id IN ('.implode(',',array_fill(0,count($ids),'?')).') ORDER BY name');$q->execute(array_values($ids));return $q->fetchAll();
    }

    private static function agency(string &$sql, array &$args, string $column, int $agency): void
    {
        // A requested agency only narrows an already authorized query.
        if ($agency) { $sql .= " AND $column=?"; $args[] = $agency; }
    }

    private static function rows(string $sql, array $args, string $path): array
    {
        $statement = Database::connection()->prepare($sql);
        $statement->execute($args);
        $rows = $statement->fetchAll();
        foreach ($rows as &$row) $row['url'] = $path.(int)$row['id'];
        return $rows;
    }
}
