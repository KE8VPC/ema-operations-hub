<?php
declare(strict_types=1);

namespace Ema\Development;

/** Local-only contract validation. Does not authenticate, extract or install a package. */
final class UpdateManifest
{
    public static function validate(array $manifest, string $installedVersion): array
    {
        self::keys($manifest, ['format', 'base_version', 'target_version', 'files']);
        if ($manifest['format'] !== 'ema-development-update-v1') {
            throw new \InvalidArgumentException('Unsupported update format.');
        }
        foreach ([$installedVersion, $manifest['base_version'], $manifest['target_version']] as $version) {
            if (!is_string($version) || !preg_match('/\A(?:0|[1-9][0-9]*)\.(?:0|[1-9][0-9]*)\.(?:0|[1-9][0-9]*)\z/', $version)) {
                throw new \InvalidArgumentException('Expected a numeric Core release version.');
            }
        }
        if ($manifest['base_version'] !== $installedVersion || !version_compare($manifest['target_version'], $installedVersion, '>')) {
            throw new \InvalidArgumentException('Wrong base version or non-forward update.');
        }
        if (!is_array($manifest['files']) || !array_is_list($manifest['files']) || count($manifest['files']) < 1 || count($manifest['files']) > 2000) {
            throw new \InvalidArgumentException('Expected 1 to 2000 file entries.');
        }
        $seen = []; $total = 0;
        foreach ($manifest['files'] as $file) {
            if (!is_array($file)) throw new \InvalidArgumentException('Invalid file entry.');
            self::keys($file, ['path', 'size', 'sha256', 'previous_sha256']);
            $path = $file['path'];
            if (!is_string($path) || strlen($path) > 240 || !preg_match('/\A(?:[A-Za-z0-9_-]+\/)*[A-Za-z0-9_-][A-Za-z0-9_.-]*\z/', $path)) {
                throw new \InvalidArgumentException('Unsafe file path.');
            }
            $lower = strtolower($path);
            if (isset($seen[$lower]) || str_contains($path, '..') || str_ends_with($path, '.') ||
                !preg_match('/\A(?:app\/|modules\/|plugins\/|assets\/|database\/migrations\/)/', $path)) {
                throw new \InvalidArgumentException('Duplicate, protected or unsupported file path.');
            }
            foreach (explode('/', $lower) as $segment) {
                if (in_array($segment, ['config', 'storage', 'uploads', 'logs', 'recordings', 'vendor'], true) ||
                    preg_match('/\A(?:con|prn|aux|nul|com[0-9]|lpt[0-9])(?:\.|\z)/', $segment)) {
                    throw new \InvalidArgumentException('Protected or reserved path segment.');
                }
            }
            $seen[$lower] = true;
            if (!is_int($file['size']) || $file['size'] < 0 || $file['size'] > 20 * 1024 * 1024) {
                throw new \InvalidArgumentException('Invalid or oversized file.');
            }
            $total += $file['size'];
            if ($total > 100 * 1024 * 1024) throw new \InvalidArgumentException('Expanded package exceeds limit.');
            foreach (['sha256', 'previous_sha256'] as $key) {
                if ($key === 'previous_sha256' && $file[$key] === null) continue;
                if (!is_string($file[$key]) || !preg_match('/\A[a-f0-9]{64}\z/', $file[$key])) {
                    throw new \InvalidArgumentException('Invalid content hash.');
                }
            }
        }
        return ['base_version' => $installedVersion, 'target_version' => $manifest['target_version'],
            'file_count' => count($seen), 'expanded_bytes' => $total];
    }

    private static function keys(array $value, array $expected): void
    {
        $actual = array_keys($value); sort($actual); sort($expected);
        if ($actual !== $expected) throw new \InvalidArgumentException('Missing or unexpected manifest fields.');
    }
}
