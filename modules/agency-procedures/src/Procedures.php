<?php
declare(strict_types=1);
namespace Modules\AgencyProcedures;
use App\Core\Auth;
use App\Core\Database;
use App\Core\HttpException;
final class Procedures
{
    private static ?array $organizations = null;

    public static function organizations(): array
    {
        if (self::$organizations !== null) return self::$organizations;
        $pdo = Database::connection();
        if (Auth::isSystemAdmin()) return self::$organizations = $pdo->query('SELECT id,name FROM organizations WHERE is_active=1 ORDER BY name')->fetchAll();
        $s = $pdo->prepare('SELECT o.id,o.name FROM organizations o WHERE o.is_active=1 AND EXISTS (SELECT 1 FROM user_organizations u WHERE u.organization_id=o.id AND u.user_id=? AND u.is_active=1) ORDER BY o.name');
        $s->execute([Auth::user()['id']]);
        return self::$organizations = $s->fetchAll();
    }
    public static function requireOrganization(int $id): void
    {
        foreach (self::organizations() as $org) if ((int)$org['id'] === $id) return;
        throw new HttpException(403, 'This organization is not available to your account.');
    }
    public static function listing(string $query, bool $manage=false): array
    {
        $ids = array_map('intval', array_column(self::organizations(), 'id'));
        if (!$ids) return [];
        $sql = 'SELECT p.*,o.name organization_name,o.logo_file organization_logo_file,o.report_header_text organization_report_header FROM help_local_procedures p JOIN organizations o ON o.id=p.organization_id WHERE p.organization_id IN ('.implode(',', array_fill(0,count($ids),'?')).')';
        if (!$manage) $sql .= " AND p.status='published'";
        if ($query !== '') {
            $sql .= ' AND (LOCATE(?,p.title)>0 OR LOCATE(?,p.body)>0)';
            $ids[]=$query; $ids[]=$query;
        }
        $sql .= ' ORDER BY o.name,p.title,p.id LIMIT 101';
        $s=Database::connection()->prepare($sql); $s->execute($ids);
        return $s->fetchAll();
    }

    public static function managementPage(string $query, string $status, int $page): array
    {
        $ids=array_map('intval',array_column(self::organizations(),'id'));
        if (!$ids) return ['rows'=>[], 'total'=>0, 'page'=>1, 'pages'=>1];
        $where='p.organization_id IN ('.implode(',',array_fill(0,count($ids),'?')).')';
        $args=$ids;
        if ($status!=='') {$where.=' AND p.status=?';$args[]=$status;}
        if ($query!=='') {$where.=' AND (LOCATE(?,p.title)>0 OR LOCATE(?,p.body)>0)';$args[]=$query;$args[]=$query;}
        $pdo=Database::connection();
        $s=$pdo->prepare('SELECT COUNT(*) FROM help_local_procedures p WHERE '.$where);
        $s->execute($args); $total=(int)$s->fetchColumn();
        $pages=max(1,(int)ceil($total/25)); $page=max(1,min($page,$pages)); $offset=($page-1)*25;
        $s=$pdo->prepare('SELECT p.id,p.title,p.status,p.revision,o.name organization_name FROM help_local_procedures p JOIN organizations o ON o.id=p.organization_id WHERE '.$where.' ORDER BY o.name,p.title,p.id LIMIT 25 OFFSET '.$offset);
        $s->execute($args);
        return ['rows'=>$s->fetchAll(),'total'=>$total,'page'=>$page,'pages'=>$pages];
    }
}
