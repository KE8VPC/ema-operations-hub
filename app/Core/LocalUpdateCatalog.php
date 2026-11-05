<?php
declare(strict_types=1);
namespace App\Core;

use App\Updates\{Package,Trust};

/** Signed local releases. Filenames select candidates; signed metadata defines order. */
final class LocalUpdateCatalog
{
    public const MAX_PACKAGES = 25;
    public const MAX_BYTES = 524288000;

    public static function candidates(string $root): array
    {
        $directory = $root.'/updates';
        if (is_link($directory)) throw new \RuntimeException('The update upload folder cannot be a symbolic link.');
        if (!is_dir($directory)) return [];
        $files = [];
        foreach (new \DirectoryIterator($directory) as $file) {
            $name = $file->getFilename();
            if (!preg_match('/^(?:release(?:-\d+)?|opshub-update-\d+-to-\d+)\.zip$/D', $name)) continue;
            if (count($files) >= self::MAX_PACKAGES) throw new \RuntimeException('Keep at most 25 release packages in /updates. Move older uploads out before checking again.');
            clearstatcache(true, $file->getPathname());
            $files[$name] = $file->isLink() ? null : ($file->isFile() ? stat($file->getPathname()) : null);
        }
        ksort($files, SORT_STRING);
        return $files;
    }

    public static function scan(string $root, array $identity, string $key, int $floor, bool $cached = false): array
    {
        $files = self::candidates($root);
        $stamp = [];
        foreach ($files as $name => $stat) $stamp[$name] = $stat ? array_intersect_key($stat, array_flip(['dev','ino','size','mtime','ctime'])) : null;
        $fingerprint = hash('sha256', serialize([$root,$identity,hash('sha256',$key),$floor,$stamp]));
        $saved = $cached ? Session::get('application_update_catalog') : null;
        if (is_array($saved) && ($saved['fingerprint'] ?? '') === $fingerprint && ($saved['expires'] ?? 0) > time()) return $saved['catalog'];
        $entries = []; $bytes = 0;
        foreach ($files as $name => $stat) {
            if (!$stat || $stat['size'] > Trust::MAX_PACKAGE) {$entries[] = ['name'=>$name,'status'=>'Invalid or oversized package']; continue;}
            $bytes += $stat['size'];
            if ($bytes > self::MAX_BYTES) throw new \RuntimeException('Local update packages exceed 500 MiB. Move older uploads out before checking again.');
            try {
                $offer = Package::localOffer($root.'/updates/'.$name, $key, 0);
                $manifest = Package::inspect($root.'/updates/'.$name, $key, $offer);
                $status = $offer['build'] <= $identity['build'] ? 'Installed or older' : 'Waiting for starting build';
                if ($offer['build'] > $identity['build'] && ($offer['build'] < $floor || version_compare($offer['version'], $identity['version'], '<'))) $status = 'Incompatible release floor or version';
                $entries[] = ['name'=>$name,'status'=>$status,'offer'=>$offer,'manifest'=>$manifest];
            } catch (\Throwable) {$entries[] = ['name'=>$name,'status'=>'Signature or package verification failed'];}
        }
        $chain = []; $cursor = $identity['build']; $version = $identity['version']; $problem = null;
        while (true) {
            $next = [];
            foreach ($entries as $index => $entry) {
                $offer = $entry['offer'] ?? null;
                if (!$offer || $offer['base_build'] !== $cursor || $offer['build'] <= $cursor || $offer['build'] < $floor || version_compare($offer['version'], $version, '<')) continue;
                // Identical copies under different names are one release.
                $next[$offer['package_sha256']] ??= $index;
            }
            if (count($next) > 1) {$problem = 'Conflicting releases start at build '.$cursor.'. Keep only the intended upgrade path in /updates.'; break;}
            if (!$next) break;
            $index = reset($next); $entries[$index]['status'] = 'Ready in sequence'; $chain[] = $entries[$index];
            $cursor = $entries[$index]['offer']['build']; $version = $entries[$index]['offer']['version'];
        }
        if (!$problem) foreach ($entries as $entry) {
            $offer = $entry['offer'] ?? null;
            if ($offer && $offer['build'] > $cursor && $offer['base_build'] > $cursor) {
                $problem = 'Missing intermediate update: build '.$cursor.' cannot reach package '.$entry['name'].' (requires '.$offer['base_build'].').'; break;
            }
        }
        $plan = hash('sha256', serialize([$identity, array_map(static fn($entry)=>[$entry['name'],$entry['offer']['package_sha256']], $chain)]));
        $catalog = ['entries'=>$entries,'chain'=>$chain,'problem'=>$problem,'plan'=>$plan,'target'=>$cursor];
        if ($cached) Session::put('application_update_catalog', ['fingerprint'=>$fingerprint,'expires'=>time()+60,'catalog'=>$catalog]);
        return $catalog;
    }
}
