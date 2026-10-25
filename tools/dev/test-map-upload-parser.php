<?php
declare(strict_types=1);
define('ROOT_PATH', dirname(__DIR__, 2));
require ROOT_PATH . '/app/Core/HttpException.php';
require ROOT_PATH . '/modules/operational-map/src/MapData.php';
require ROOT_PATH . '/modules/operational-map/src/KmlParser.php';
require ROOT_PATH . '/modules/operational-map/src/GeoJsonParser.php';
require ROOT_PATH . '/modules/operational-map/src/MapUploadParser.php';

use App\Core\HttpException;
use Modules\OperationalMap\MapUploadParser;

if (!class_exists(ZipArchive::class)) {
    fwrite(STDERR, "ZipArchive is required for this test.\n");
    exit(2);
}

$checks = 0;
$check = static function (bool $ok, string $message) use (&$checks): void {
    if (!$ok) {
        throw new RuntimeException($message);
    }
    $checks++;
};
$bareDocument = '<Document><name>Test map</name><Placemark><name>Control point</name><Point><coordinates>-84.2,40.6</coordinates></Point></Placemark></Document>';
$kml = '<kml xmlns="http://www.opengis.net/kml/2.2"><Document><name>Standard KML</name><Placemark><name>Control point</name><Point><coordinates>-84.2,40.6</coordinates></Point></Placemark></Document></kml>';
$outputDirectory = ROOT_PATH . DIRECTORY_SEPARATOR . 'outputs';
if (!is_dir($outputDirectory) && !mkdir($outputDirectory, 0700, true)) {
    throw new RuntimeException('Could not create output directory for test fixtures.');
}
$directory = $outputDirectory . DIRECTORY_SEPARATOR . 'map-upload-test-' . bin2hex(random_bytes(6));
if (!mkdir($directory, 0700)) {
    throw new RuntimeException('Could not create temporary test directory.');
}
$archivePath = $directory . DIRECTORY_SEPARATOR . 'control.kmz';
$ambiguousPath = $directory . DIRECTORY_SEPARATOR . 'ambiguous.kmz';
$noKmlPath = $directory . DIRECTORY_SEPARATOR . 'no-kml.kmz';
$kmlPath = tempnam(sys_get_temp_dir(), 'opshub-kml-test-');
if (!is_string($kmlPath)) {
    throw new RuntimeException('Could not create temporary KML fixture.');
}
try {
    file_put_contents($kmlPath, $kml);
    foreach ([[$archivePath, ['doc.kml' => $bareDocument, 'icons/unused.png' => 'x']], [$ambiguousPath, ['one.kml' => $kml, 'two.kml' => $kml]], [$noKmlPath, ['readme.txt' => 'not a map']]] as [$path, $entries]) {
        $zip = new ZipArchive();
        if ($zip->open($path, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
            throw new RuntimeException('Could not create KMZ fixture.');
        }
        foreach ($entries as $name => $content) {
            $zip->addFromString($name, $content);
        }
        $zip->close();
    }

    $parser = new MapUploadParser();
    $parsed = $parser->parse($archivePath, 'kmz');
    $check($parsed['document_name'] === 'Test map' && $parsed['feature_count'] === 1, 'KMZ doc.kml parses through the existing KML validation');
    $parsed = $parser->parse($kmlPath, 'kml');
    $check($parsed['feature_count'] === 1, 'Existing direct KML parsing still works');
    file_put_contents($kmlPath, $bareDocument);
    $parsed = $parser->parse($kmlPath, 'kml');
    $check($parsed['document_name'] === 'Test map' && $parsed['feature_count'] === 1, 'MARPLOT bare Document KML is normalized and parsed');
    $failed = false;
    try {
        $parser->parse($ambiguousPath, 'kmz');
    } catch (HttpException $exception) {
        $failed = $exception->status === 422 && str_contains($exception->getMessage(), 'multiple KML');
    }
    $check($failed, 'Ambiguous multi-document KMZ is rejected');
    $failed = false;
    try {
        $parser->parse($noKmlPath, 'kmz');
    } catch (HttpException $exception) {
        $failed = $exception->status === 422 && str_contains($exception->getMessage(), 'does not contain a KML');
    }
    $check($failed, 'KMZ without KML is rejected');
    $failed = false;
    try {
        $parser->parse($kmlPath, 'shp');
    } catch (HttpException $exception) {
        $failed = $exception->status === 422;
    }
    $check($failed, 'Unsupported Shapefile extension is rejected');
    echo "$checks map upload parser checks passed.\n";
} finally {
    foreach ([$archivePath, $ambiguousPath, $noKmlPath, $kmlPath] as $path) {
        if (is_file($path)) {
            unlink($path);
        }
    }
    rmdir($directory);
}
