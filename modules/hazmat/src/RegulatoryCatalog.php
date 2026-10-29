<?php
declare(strict_types=1);
namespace Modules\Hazmat;

/** Immutable public reference assets; no operational database or network access. */
final class RegulatoryCatalog
{
    private array $data;
    private ?\PDO $sqlite = null;
    private array $byId = [];

    public function __construct(?string $directory = null, bool $allowSqlite = true)
    {
        $directory ??= dirname(__DIR__).'/data';
        $manifest = self::readJson($directory.'/manifest.json', 10000);
        $path = $directory.'/epa-list-of-lists.json';
        if (!self::matches($path, $manifest['files']['epa-list-of-lists.json'] ?? '')) throw new \RuntimeException('Local catalog integrity check failed.');
        $this->data = self::readJson($path, 2097152);
        if (($this->data['format'] ?? '') !== 'opshub-epa-list-of-lists-v1'
            || !is_array($this->data['source'] ?? null) || !is_array($this->data['columns'] ?? null)
            || !is_array($this->data['notes'] ?? null) || !is_array($this->data['records'] ?? null)
            || count($this->data['records']) !== (int)($manifest['record_count'] ?? 0)
            || !preg_match('/^[a-f0-9]{64}$/D', (string)($this->data['source']['sha256'] ?? ''))
            || ($this->data['source']['sha256'] ?? '') !== ($manifest['source_sha256'] ?? '')) throw new \RuntimeException('Local catalog metadata is invalid.');
        foreach (['landing_url','workbook_url','pdf_url','reuse_notice_url'] as $key) {
            if (!str_starts_with((string)($this->data['source'][$key] ?? ''), 'https://www.epa.gov/')) throw new \RuntimeException('Invalid publisher source.');
        }
        foreach ($this->data['records'] as $record) {
            $id = $record['id'] ?? '';
            if (!is_string($id) || !preg_match('/^[a-f0-9]{12}-[0-9]{1,5}$/D', $id)
                || !str_starts_with($id, substr($this->data['source']['sha256'], 0, 12).'-')
                || isset($this->byId[$id]) || !is_array($record['fields'] ?? null)) throw new \RuntimeException('Invalid local reference row.');
            $this->byId[$id] = $record;
        }
        $sqlitePath = $directory.'/epa-list-of-lists.sqlite';
        if ($allowSqlite && in_array('sqlite', \PDO::getAvailableDrivers(), true) && self::matches($sqlitePath, $manifest['files']['epa-list-of-lists.sqlite'] ?? '')) {
            try {
                $pdo = new \PDO('sqlite:file:'.str_replace('\\', '/', $sqlitePath).'?mode=ro', null, null, [\PDO::ATTR_ERRMODE=>\PDO::ERRMODE_EXCEPTION, \PDO::ATTR_DEFAULT_FETCH_MODE=>\PDO::FETCH_ASSOC]);
                $pdo->exec('PRAGMA query_only=ON');
                if ($pdo->query("SELECT value FROM catalog_meta WHERE key='source_sha256'")->fetchColumn() === $this->data['source']['sha256']) $this->sqlite = $pdo;
            } catch (\Throwable) { $this->sqlite = null; }
        }
    }

    private static function matches(string $file, mixed $hash): bool
    {
        return is_string($hash) && preg_match('/^[a-f0-9]{64}$/D', $hash) && !is_link($file) && is_file($file) && filesize($file) <= 2097152 && hash_equals($hash, hash_file('sha256', $file));
    }

    private static function readJson(string $path, int $limit): array
    {
        if (is_link($path) || !is_file($path) || filesize($path) > $limit) throw new \RuntimeException('Local catalog is missing or too large.');
        $value = json_decode((string)file_get_contents($path), true, 32, JSON_THROW_ON_ERROR);
        if (!is_array($value)) throw new \RuntimeException('Invalid local catalog.');
        return $value;
    }

    public function metadata(): array
    {
        return ['source'=>$this->data['source'], 'columns'=>$this->data['columns'], 'notes'=>$this->data['notes'], 'count'=>count($this->byId), 'backend'=>$this->sqlite ? 'Read-only SQLite' : 'Read-only JSON fallback'];
    }

    public function search(string $query): array
    {
        $query = mb_strtolower(trim($query), 'UTF-8');
        if (mb_strlen($query) < 2) return [];
        $terms = preg_split('/\s+/u', mb_substr($query, 0, 200), -1, PREG_SPLIT_NO_EMPTY);
        $records = [];
        if ($this->sqlite) {
            $where = implode(' AND ', array_fill(0, count($terms), "search_text LIKE ? ESCAPE '!'"));
            $q = $this->sqlite->prepare('SELECT record_id FROM chemical_records WHERE '.$where.' ORDER BY rowid LIMIT 51');
            $q->execute(array_map(static fn(string $term):string=>'%'.strtr($term, ['!'=>'!!','%'=>'!%','_'=>'!_']).'%', $terms));
            foreach ($q->fetchAll() as $row) if (isset($this->byId[$row['record_id']])) $records[] = $this->byId[$row['record_id']];
        } else {
            foreach ($this->byId as $record) {
                $fields = $record['fields'];
                $text = mb_strtolower(implode(' ', [$fields['name'], $fields['identifier'], $fields['comptox'] ?? '']), 'UTF-8');
                foreach ($terms as $term) if (!str_contains($text, $term)) continue 2;
                $records[] = $record;
                if (count($records) === 51) break;
            }
        }
        return $records;
    }

    public function find(string $id): ?array { return $this->byId[$id] ?? null; }

    public function browse(string $query = '', int $page = 1): array
    {
        $query = mb_strtolower(mb_substr(trim($query),0,200),'UTF-8');
        $terms = $query === '' ? [] : preg_split('/\s+/u',$query,-1,PREG_SPLIT_NO_EMPTY);
        $matches = [];
        foreach ($this->byId as $record) {
            $fields = $record['fields'];
            $text = mb_strtolower(implode(' ',[$fields['name'],$fields['identifier'],$fields['comptox'] ?? '']),'UTF-8');
            foreach ($terms as $term) if (!str_contains($text,$term)) continue 2;
            $matches[] = $record;
        }
        usort($matches,static function(array $a,array $b):int {
            $name = strcmp(mb_strtolower($a['fields']['name'],'UTF-8'),mb_strtolower($b['fields']['name'],'UTF-8'));
            return $name ?: $a['row'] <=> $b['row'];
        });
        $total = count($matches); $perPage = 50; $pages = max(1,(int)ceil($total/$perPage));
        $page = max(1,min($pages,$page));
        return ['rows'=>array_slice($matches,($page-1)*$perPage,$perPage),'total'=>$total,'page'=>$page,'pages'=>$pages,'per_page'=>$perPage];
    }

    public function export(array $record): array
    {
        if ($this->find((string)($record['id'] ?? '')) !== $record) throw new \InvalidArgumentException('Only an unchanged source row may be exported.');
        $copy = ['format'=>'opshub-hazmat-reference-copy-v1', 'source'=>$this->data['source'], 'columns'=>$this->data['columns'], 'record'=>$record, 'notes'=>$this->data['notes']];
        return $copy + ['copy_sha256'=>hash('sha256', json_encode($copy, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR))];
    }
}
