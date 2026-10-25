<?php
declare(strict_types=1);

namespace Modules\OperationalMap;

use App\Core\HttpException;

/** Parse supported upload formats without extracting archive paths to disk. */
final class MapUploadParser
{
    private const MAX_ARCHIVE_BYTES = 5 * 1024 * 1024;
    private const MAX_ARCHIVE_ENTRIES = 1000;

    public function parse(string $path, string $format): array
    {
        return match (strtolower($format)) {
            'kml' => (new KmlParser())->parse($path),
            'kmz' => $this->parseKmz($path),
            'geojson', 'json' => (new GeoJsonParser())->parse($path),
            default => throw new HttpException(422, 'Choose a supported KML, KMZ, or GeoJSON file.'),
        };
    }

    private function parseKmz(string $path): array
    {
        if (!class_exists(\ZipArchive::class)) {
            throw new HttpException(503, 'KMZ imports require the PHP ZIP extension on this server.');
        }
        $size = is_file($path) ? filesize($path) : false;
        if ($size === false || $size < 1 || $size > self::MAX_ARCHIVE_BYTES) {
            throw new HttpException(422, 'KMZ files must be between 1 byte and 5 MB.');
        }

        $archive = new \ZipArchive();
        $opened = $archive->open($path, \ZipArchive::RDONLY | \ZipArchive::CHECKCONS);
        if ($opened !== true) {
            throw new HttpException(422, 'The KMZ archive is invalid or could not be opened.');
        }

        $temporaryPath = null;
        try {
            if ($archive->numFiles < 1 || $archive->numFiles > self::MAX_ARCHIVE_ENTRIES) {
                throw new HttpException(422, 'The KMZ archive has an unsupported number of files.');
            }

            $kmlEntries = [];
            for ($index = 0; $index < $archive->numFiles; $index++) {
                $entry = $archive->statIndex($index);
                if (!is_array($entry) || !isset($entry['name'], $entry['size'])) {
                    throw new HttpException(422, 'The KMZ archive contains an unreadable entry.');
                }
                if (strtolower(pathinfo(str_replace('\\', '/', (string) $entry['name']), PATHINFO_EXTENSION)) === 'kml') {
                    if ((int) $entry['size'] < 1 || (int) $entry['size'] > self::MAX_ARCHIVE_BYTES) {
                        throw new HttpException(422, 'The KML document inside the KMZ must be no larger than 5 MB.');
                    }
                    $kmlEntries[] = (string) $entry['name'];
                }
            }

            if (!$kmlEntries) {
                throw new HttpException(422, 'The KMZ archive does not contain a KML document.');
            }
            $documentEntries = array_values(array_filter($kmlEntries, static fn (string $name): bool => strtolower(basename(str_replace('\\', '/', $name))) === 'doc.kml'));
            if (count($documentEntries) === 1) {
                $kmlName = $documentEntries[0];
            } elseif (count($kmlEntries) === 1) {
                $kmlName = $kmlEntries[0];
            } else {
                throw new HttpException(422, 'The KMZ contains multiple KML documents and no single doc.kml. Export one map document per file.');
            }

            $stream = $archive->getStream($kmlName);
            if (!is_resource($stream)) {
                throw new HttpException(422, 'The KML document inside the KMZ could not be read.');
            }
            $temporaryPath = tempnam(sys_get_temp_dir(), 'opshub-kmz-');
            if (!is_string($temporaryPath)) {
                fclose($stream);
                throw new HttpException(503, 'A temporary file could not be created to inspect this KMZ.');
            }
            $output = fopen($temporaryPath, 'wb');
            if (!is_resource($output)) {
                fclose($stream);
                throw new HttpException(503, 'A temporary file could not be opened to inspect this KMZ.');
            }
            $written = 0;
            try {
                while (!feof($stream)) {
                    $chunk = fread($stream, 65536);
                    if ($chunk === false) {
                        throw new HttpException(422, 'The KML document inside the KMZ could not be read completely.');
                    }
                    $written += strlen($chunk);
                    if ($written > self::MAX_ARCHIVE_BYTES) {
                        throw new HttpException(422, 'The KML document inside the KMZ exceeds the 5 MB limit.');
                    }
                    if ($chunk !== '' && fwrite($output, $chunk) !== strlen($chunk)) {
                        throw new HttpException(503, 'The temporary KML document could not be written.');
                    }
                }
            } finally {
                fclose($stream);
                fclose($output);
            }

            $parsed = (new KmlParser())->parse($temporaryPath);
            $parsed['document_name'] = $parsed['document_name'] ?? basename(str_replace('\\', '/', $kmlName), '.kml');
            return $parsed;
        } finally {
            $archive->close();
            if (is_string($temporaryPath) && is_file($temporaryPath)) {
                @unlink($temporaryPath);
            }
        }
    }
}
