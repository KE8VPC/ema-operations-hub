<?php
declare(strict_types=1);
namespace Ema\Development;
require_once __DIR__.'/UpdateManifest.php';

/** Read-only prototype. Public key must come from trusted configuration, never the ZIP. */
final class UpdatePackage
{
    public static function inspect(string $path, string $publicKey, string $version): array
    {
        if (!extension_loaded('zip') || !extension_loaded('sodium')) throw new \RuntimeException('ZIP and Sodium required.');
        if (strlen($publicKey) !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES || !is_file($path) || is_link($path) || filesize($path) > 110*1024*1024) {
            throw new \InvalidArgumentException('Invalid package or trusted key.');
        }
        $zip = new \ZipArchive();
        if ($zip->open($path, \ZipArchive::RDONLY | \ZipArchive::CHECKCONS) !== true) throw new \InvalidArgumentException('Invalid ZIP.');
        try {
            if ($zip->numFiles < 3 || $zip->numFiles > 2002) throw new \InvalidArgumentException('Invalid ZIP entry count.');
            $entries = []; $seen = []; $total = 0;
            for ($i=0; $i<$zip->numFiles; $i++) {
                $s=$zip->statIndex($i); $os=0; $attributes=0;
                if ($s===false || !$zip->getExternalAttributesIndex($i,$os,$attributes)) throw new \InvalidArgumentException('Unreadable entry.');
                $name=$s['name']; $type=($attributes >> 16) & 0170000;
                if (isset($seen[strtolower($name)]) || str_ends_with($name,'/') || ($attributes & 0x10) ||
                    !in_array($os,[\ZipArchive::OPSYS_DOS,\ZipArchive::OPSYS_UNIX],true) ||
                    ($os===\ZipArchive::OPSYS_UNIX && $type!==0100000) ||
                    ($s['encryption_method'] ?? -1)!==\ZipArchive::EM_NONE ||
                    !in_array($s['comp_method'],[\ZipArchive::CM_STORE,\ZipArchive::CM_DEFLATE],true)) {
                    throw new \InvalidArgumentException('Duplicate or unsupported ZIP entry.');
                }
                $limit=match($name){'manifest.json'=>1024*1024,'manifest.sig'=>64,default=>20*1024*1024};
                if ($s['size']>$limit || $s['size']>max(1,$s['comp_size'])*200) throw new \InvalidArgumentException('Entry exceeds size or compression ratio limit.');
                $total+=$s['size'];
                if($total>101*1024*1024+64) throw new \InvalidArgumentException('Expanded ZIP exceeds limit.');
                $seen[strtolower($name)]=true; $entries[$name]=['index'=>$i,'size'=>$s['size']];
            }
            if (!isset($entries['manifest.json'],$entries['manifest.sig'])) throw new \InvalidArgumentException('Signed manifest missing.');
            $json=$zip->getFromIndex($entries['manifest.json']['index']);
            $sig=$zip->getFromIndex($entries['manifest.sig']['index']);
            if (!is_string($json) || !is_string($sig) || strlen($sig)!==64 || !sodium_crypto_sign_verify_detached($sig,$json,$publicKey)) {
                throw new \InvalidArgumentException('Signature verification failed.');
            }
            $manifest=json_decode($json,true,32,JSON_THROW_ON_ERROR);
            // Exact compact encoding rejects duplicate keys, ambiguous numbers and alternate escapes.
            if (!is_array($manifest) || json_encode($manifest,JSON_UNESCAPED_SLASHES|JSON_THROW_ON_ERROR)!==$json) {
                throw new \InvalidArgumentException('Noncanonical manifest.');
            }
            $summary=UpdateManifest::validate($manifest,$version);
            if(count($entries)!==$summary['file_count']+2) throw new \InvalidArgumentException('Unexpected ZIP inventory.');
            foreach($manifest['files'] as $file) {
                $entry=$entries['payload/'.$file['path']] ?? null;
                if($entry===null || $entry['size']!==$file['size']) throw new \InvalidArgumentException('Missing file or size mismatch.');
                $stream=$zip->getStreamIndex($entry['index']);
                if($stream===false) throw new \InvalidArgumentException('Unreadable payload.');
                try {
                    $hash=hash_init('sha256'); $bytes=0;
                    while(!feof($stream)) {
                        $chunk=fread($stream,65536);
                        if($chunk===false || ($chunk==='' && !feof($stream))) throw new \InvalidArgumentException('Payload read failed.');
                        $bytes+=strlen($chunk);
                        if($bytes>$file['size']) throw new \InvalidArgumentException('Payload size exceeded.');
                        hash_update($hash,$chunk);
                    }
                    if($bytes!==$file['size'] || !hash_equals($file['sha256'],hash_final($hash))) throw new \InvalidArgumentException('Payload hash mismatch.');
                } finally { fclose($stream); }
            }
            return $summary + ['signature_verified'=>true,'payload_verified'=>true,'installation_performed'=>false];
        } finally { $zip->close(); }
    }
}
