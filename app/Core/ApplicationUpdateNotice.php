<?php
declare(strict_types=1);
namespace App\Core;

use App\Updates\{Service,Trust};

/** Read-only availability hint. Staging always performs its own fresh checks. */
final class ApplicationUpdateNotice
{
    public static function current(int $userId): array
    {
        if (!Service::configured()) return ['available'=>false];
        if (class_exists(ApplicationUpdateQueue::class) && ApplicationUpdateQueue::pending()) return ['available'=>false];
        $run = Service::active();
        if ($run && !in_array($run['phase'], ['complete','cancelled'], true)) return ['available'=>false];
        $identity = Trust::json((string) file_get_contents(ROOT_PATH.'/app/release.json'));
        $key = Service::key();
        $floor = Service::floor();
        if (class_exists(LocalUpdateCatalog::class)) {
            $catalog = LocalUpdateCatalog::scan(ROOT_PATH,$identity,$key,$floor,true);
            if ($catalog['chain']) return ['available'=>true,'build'=>$catalog['target'],'count'=>count($catalog['chain'])];
        }
        if (Service::remoteEnabled()) {
            // Offers were signature-checked when saved by the release checker.
            // This request never contacts the release server or downloads a ZIP.
            $offer = Service::offer();
            if ($offer && $offer['expires'] >= time() && $offer['sequence'] >= $floor
                && $offer['base_build'] === $identity['build'] && $offer['build'] > $identity['build']
                && version_compare($offer['version'], $identity['version'], '>=')) {
                return ['available'=>true, 'build'=>$offer['build']];
            }
        }
        $status = self::uploaded(ROOT_PATH, $identity, $key, $floor, $userId);
        return ($status['state'] ?? '') === 'available'
            ? ['available'=>true, 'build'=>$status['build']]
            : ['available'=>false];
    }

    public static function uploaded(string $root, array $identity, string $key, int $floor, int $userId): array
    {
        $path = $root.'/updates/release.zip';
        clearstatcache(true, $path);
        clearstatcache(true, $root.'/updates');
        if (is_link($root.'/updates') || is_link($path)) return ['state'=>'invalid'];
        $stat = is_file($path) ? stat($path) : false;
        // Cheap file metadata invalidates the session cache when an upload changes.
        // A short expiry also rechecks replacements with identical metadata.
        $stamp = $stat ? array_intersect_key($stat, array_flip(['dev','ino','size','mtime','ctime'])) : null;
        $fingerprint = hash('sha256', serialize([$root,$identity,hash('sha256',$key),$floor,$userId,$stamp]));
        $cached = Session::get('application_update_notice');
        if (is_array($cached) && ($cached['fingerprint'] ?? '') === $fingerprint
            && ($cached['expires'] ?? 0) > time()) return $cached['status'];
        $status = UploadedUpdateStatus::describe($root, $identity, $key, $floor);
        Session::put('application_update_notice', ['fingerprint'=>$fingerprint, 'expires'=>time()+60, 'status'=>$status]);
        return $status;
    }
}
