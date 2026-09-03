<?php
declare(strict_types=1);
namespace Modules\SituationalAwareness;
use App\Core\Database;
final class DashboardRepository
{
 public static function visible(string $slug=''):?array{$pdo=Database::connection();if($slug!==''){$s=$pdo->prepare('SELECT * FROM situational_dashboards WHERE slug=? AND is_enabled=1');$s->execute([$slug]);$d=$s->fetch();}else{$d=$pdo->query('SELECT * FROM situational_dashboards WHERE is_enabled=1 ORDER BY is_default DESC,name LIMIT 1')->fetch();}if(!$d)return null;$d['tiles']=self::tiles((int)$d['id'],true);return $d;}
 public static function all():array{return Database::connection()->query('SELECT * FROM situational_dashboards ORDER BY is_default DESC,name')->fetchAll();}
 public static function find(int $id):?array{$s=Database::connection()->prepare('SELECT * FROM situational_dashboards WHERE id=?');$s->execute([$id]);$r=$s->fetch();return $r?:null;}
 public static function tile(int $id):?array{$s=Database::connection()->prepare('SELECT * FROM situational_dashboard_tiles WHERE id=?');$s->execute([$id]);$r=$s->fetch();return $r?:null;}
 public static function tiles(int $dashboardId,bool $enabledOnly=false):array{$sql='SELECT * FROM situational_dashboard_tiles WHERE dashboard_id=?'.($enabledOnly?' AND is_enabled=1':'').' ORDER BY position_number,id';$s=Database::connection()->prepare($sql);$s->execute([$dashboardId]);$tiles=$s->fetchAll();foreach($tiles as &$tile){$sql='SELECT * FROM situational_dashboard_sources WHERE tile_id=?'.($enabledOnly?' AND is_enabled=1':'').' ORDER BY sort_order,id';$q=Database::connection()->prepare($sql);$q->execute([(int)$tile['id']]);$sources=$q->fetchAll();$tile['sources']=$enabledOnly?array_values(array_filter($sources,static fn(array $source):bool=>SourceHealth::hostAllowed((string)$source['source_host']))):$sources;}unset($tile);return $tiles;}
}
