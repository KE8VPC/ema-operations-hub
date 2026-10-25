<?php
declare(strict_types=1);

namespace Modules\OperationalMap;

use App\Core\HttpException;
use DOMDocument;
use DOMElement;
use DOMNode;
use DOMXPath;

final class KmlParser
{
    private const MAX_BYTES = 5242880;
    private const MAX_PLACEMARKS = 2000;
    private const MAX_COORDINATES = 20000;
    private int $coordinateCount = 0;

    public function parse(string $path): array
    {
        if (!is_file($path) || !is_readable($path)) {
            throw new HttpException(422, 'The KML upload could not be read.');
        }
        $size = filesize($path);
        if ($size === false || $size < 1 || $size > self::MAX_BYTES) {
            throw new HttpException(422, 'KML files must be between 1 byte and 5 MB.');
        }
        $xml = file_get_contents($path);
        if ($xml === false) {
            throw new HttpException(422, 'The KML upload could not be read.');
        }
        if (preg_match('/<!\s*(?:DOCTYPE|ENTITY)\b/i', $xml)) {
            throw new HttpException(422, 'KML files containing document types or entities are not accepted.');
        }

        $previous = libxml_use_internal_errors(true);
        libxml_clear_errors();
        $document = new DOMDocument();
        $loaded = $document->loadXML($xml, LIBXML_NONET | LIBXML_NOBLANKS | LIBXML_NOERROR | LIBXML_NOWARNING);
        $errors = libxml_get_errors();
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        if ($loaded && $document->documentElement instanceof DOMElement && $document->documentElement->localName === 'Document' && (string) $document->documentElement->namespaceURI === '') {
            // MARPLOT's KMZ export contains a valid Document fragment without the outer KML element.
            // Add the OGC wrapper and namespace, serialize, then reparse so namespace-aware XPath
            // sees the same structure as an ordinary KML 2.2 document.
            $bareDocument = $document->documentElement;
            $bareDocument->setAttribute('xmlns', 'http://www.opengis.net/kml/2.2');
            $normalizedDocument = new DOMDocument('1.0', 'UTF-8');
            $root = $normalizedDocument->createElementNS('http://www.opengis.net/kml/2.2', 'kml');
            $normalizedDocument->appendChild($root);
            $root->appendChild($normalizedDocument->importNode($bareDocument, true));
            $normalizedXml = $normalizedDocument->saveXML();
            $document = new DOMDocument();
            libxml_use_internal_errors(true);
            libxml_clear_errors();
            $loaded = is_string($normalizedXml) && $document->loadXML($normalizedXml, LIBXML_NONET | LIBXML_NOBLANKS | LIBXML_NOERROR | LIBXML_NOWARNING);
            $errors = libxml_get_errors();
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        if (!$loaded || !$document->documentElement || $document->documentElement->localName !== 'kml') {
            throw new HttpException(422, 'The uploaded file is not valid KML.');
        }
        $namespace = (string) $document->documentElement->namespaceURI;
        if ($namespace !== 'http://www.opengis.net/kml/2.2') {
            throw new HttpException(422, 'Only OGC KML 2.2 files are supported.');
        }
        if ($errors) {
            throw new HttpException(422, 'The uploaded KML is not well formed.');
        }

        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('k', $namespace);
        $placemarks = $xpath->query('//k:Placemark');
        if ($placemarks === false || $placemarks->length === 0) {
            throw new HttpException(422, 'The KML file does not contain any placemarks.');
        }
        if ($placemarks->length > self::MAX_PLACEMARKS) {
            throw new HttpException(422, 'The KML file exceeds the 2,000 placemark limit.');
        }

        $documentName = $this->documentName($xpath);
        $rows = [];
        $errorCount = 0;
        foreach ($placemarks as $index => $placemark) {
            if (!$placemark instanceof DOMElement) {
                continue;
            }
            $rowNumber = $index + 1;
            $name = $this->truncate($this->directChildText($placemark, 'name') ?: 'Untitled feature ' . $rowNumber, 190);
            $folderPath = $this->folderPath($placemark);
            try {
                $geometry = $this->geometryForPlacemark($placemark);
                $properties = $this->properties($placemark, $folderPath);
                $rows[] = [
                    'source_row_number' => $rowNumber,
                    'name' => $name,
                    'folder_path' => $folderPath,
                    'geometry_type' => $geometry['type'],
                    'geometry' => $geometry,
                    'properties' => $properties,
                    'error' => null,
                ];
            } catch (\RuntimeException $exception) {
                if ($this->coordinateCount > self::MAX_COORDINATES) {
                    throw new HttpException(422, 'The KML file exceeds the 20,000 coordinate limit.');
                }
                $errorCount++;
                $rows[] = [
                    'source_row_number' => $rowNumber,
                    'name' => $name,
                    'folder_path' => $folderPath,
                    'geometry_type' => null,
                    'geometry' => null,
                    'properties' => [],
                    'error' => $this->truncate($exception->getMessage(), 1000),
                ];
            }
        }

        return [
            'document_name' => $documentName,
            'feature_count' => count($rows) - $errorCount,
            'error_count' => $errorCount,
            'rows' => $rows,
        ];
    }

    private function documentName(DOMXPath $xpath): ?string
    {
        $nodes = $xpath->query('/k:kml/k:Document/k:name | /k:kml/k:Folder/k:name');
        if ($nodes === false || !$nodes->length) {
            return null;
        }
        $name = trim((string) $nodes->item(0)?->textContent);
        return $name === '' ? null : $this->truncate($name, 190);
    }

    private function geometryForPlacemark(DOMElement $placemark): array
    {
        $geometries = [];
        foreach ($placemark->childNodes as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }
            if (in_array($child->localName, ['Point', 'LineString', 'Polygon', 'MultiGeometry'], true)) {
                $geometries[] = $this->parseGeometry($child);
            }
        }
        if (!$geometries) {
            throw new \RuntimeException('No supported Point, LineString, Polygon, or MultiGeometry was found.');
        }
        return count($geometries) === 1 ? $geometries[0] : ['type' => 'GeometryCollection', 'geometries' => $geometries];
    }

    private function parseGeometry(DOMElement $element): array
    {
        return match ($element->localName) {
            'Point' => $this->parsePoint($element),
            'LineString' => $this->parseLineString($element),
            'Polygon' => $this->parsePolygon($element),
            'MultiGeometry' => $this->parseMultiGeometry($element),
            default => throw new \RuntimeException('Unsupported KML geometry.'),
        };
    }

    private function parsePoint(DOMElement $element): array
    {
        $coordinates = $this->coordinatesFrom($element);
        if (count($coordinates) !== 1) {
            throw new \RuntimeException('A point must contain exactly one coordinate.');
        }
        return ['type' => 'Point', 'coordinates' => $coordinates[0]];
    }

    private function parseLineString(DOMElement $element): array
    {
        $coordinates = $this->coordinatesFrom($element);
        if (count($coordinates) < 2) {
            throw new \RuntimeException('A line must contain at least two coordinates.');
        }
        return ['type' => 'LineString', 'coordinates' => $coordinates];
    }

    private function parsePolygon(DOMElement $element): array
    {
        $outer = null;
        $inner = [];
        foreach ($element->childNodes as $boundary) {
            if (!$boundary instanceof DOMElement || !in_array($boundary->localName, ['outerBoundaryIs', 'innerBoundaryIs'], true)) {
                continue;
            }
            $ring = null;
            foreach ($boundary->getElementsByTagNameNS('http://www.opengis.net/kml/2.2', 'LinearRing') as $linearRing) {
                if ($linearRing instanceof DOMElement) {
                    $ring = $this->closedRing($this->coordinatesFrom($linearRing));
                    break;
                }
            }
            if ($ring === null) {
                continue;
            }
            if ($boundary->localName === 'outerBoundaryIs' && $outer === null) {
                $outer = $ring;
            } else {
                $inner[] = $ring;
            }
        }
        if ($outer === null) {
            throw new \RuntimeException('A polygon must contain an outer boundary.');
        }
        return ['type' => 'Polygon', 'coordinates' => array_merge([$outer], $inner)];
    }

    private function parseMultiGeometry(DOMElement $element): array
    {
        $geometries = [];
        foreach ($element->childNodes as $child) {
            if ($child instanceof DOMElement && in_array($child->localName, ['Point', 'LineString', 'Polygon', 'MultiGeometry'], true)) {
                $geometries[] = $this->parseGeometry($child);
            }
        }
        if (!$geometries) {
            throw new \RuntimeException('A MultiGeometry must contain at least one supported geometry.');
        }
        return ['type' => 'GeometryCollection', 'geometries' => $geometries];
    }

    private function coordinatesFrom(DOMElement $element): array
    {
        $nodes = $element->getElementsByTagNameNS('http://www.opengis.net/kml/2.2', 'coordinates');
        if (!$nodes->length) {
            throw new \RuntimeException('Geometry coordinates are missing.');
        }
        $raw = trim((string) $nodes->item(0)?->textContent);
        if ($raw === '') {
            throw new \RuntimeException('Geometry coordinates are empty.');
        }
        $positions = [];
        foreach (preg_split('/\s+/', $raw) ?: [] as $tuple) {
            $parts = explode(',', trim($tuple));
            if (count($parts) < 2 || !is_numeric($parts[0]) || !is_numeric($parts[1])) {
                throw new \RuntimeException('A geometry coordinate is invalid.');
            }
            $longitude = (float) $parts[0];
            $latitude = (float) $parts[1];
            if (!is_finite($longitude) || !is_finite($latitude) || $longitude < -180 || $longitude > 180 || $latitude < -90 || $latitude > 90) {
                throw new \RuntimeException('A geometry coordinate is outside the permitted range.');
            }
            $position = [round($longitude, 7), round($latitude, 7)];
            if (isset($parts[2]) && trim($parts[2]) !== '') {
                if (!is_numeric($parts[2]) || !is_finite((float) $parts[2])) {
                    throw new \RuntimeException('A geometry altitude is invalid.');
                }
                $position[] = round((float) $parts[2], 3);
            }
            $positions[] = $position;
            $this->coordinateCount++;
            if ($this->coordinateCount > self::MAX_COORDINATES) {
                throw new \RuntimeException('The KML file exceeds the 20,000 coordinate limit.');
            }
        }
        return $positions;
    }

    private function closedRing(array $coordinates): array
    {
        if (count($coordinates) < 3) {
            throw new \RuntimeException('A polygon ring must contain at least three positions.');
        }
        if ($coordinates[0] !== $coordinates[array_key_last($coordinates)]) {
            $coordinates[] = $coordinates[0];
        }
        if (count($coordinates) < 4) {
            throw new \RuntimeException('A polygon ring must contain at least four coordinates including closure.');
        }
        return $coordinates;
    }

    private function properties(DOMElement $placemark, ?string $folderPath): array
    {
        $properties = [];
        $description = $this->directChildText($placemark, 'description');
        if ($description !== '') {
            $properties['description'] = $this->truncate(strip_tags($description), 2000);
        }
        if ($folderPath !== null) {
            $properties['folder_path'] = $folderPath;
        }
        $styleUrl = $this->directChildText($placemark, 'styleUrl');
        if ($styleUrl !== '') {
            $properties['source_style_reference'] = $this->truncate($styleUrl, 255);
        }
        $added = 0;
        foreach ($placemark->getElementsByTagNameNS('*', 'Data') as $data) {
            if (!$data instanceof DOMElement || $added >= 50) {
                break;
            }
            $key = $this->propertyKey((string) $data->getAttribute('name'));
            $valueNodes = $data->getElementsByTagNameNS('*', 'value');
            $value = trim((string) $valueNodes->item(0)?->textContent);
            if ($key !== '' && $value !== '') {
                $properties[$key] = $this->truncate($value, 1000);
                $added++;
            }
        }
        foreach ($placemark->getElementsByTagNameNS('*', 'SimpleData') as $data) {
            if (!$data instanceof DOMElement || $added >= 50) {
                break;
            }
            $key = $this->propertyKey((string) $data->getAttribute('name'));
            $value = trim((string) $data->textContent);
            if ($key !== '' && $value !== '') {
                $properties[$key] = $this->truncate($value, 1000);
                $added++;
            }
        }
        return $properties;
    }

    private function propertyKey(string $key): string
    {
        $key = preg_replace('/[^a-zA-Z0-9_.-]+/', '_', trim($key)) ?? '';
        return $this->truncate($key, 100);
    }

    private function folderPath(DOMElement $placemark): ?string
    {
        $parts = [];
        $node = $placemark->parentNode;
        while ($node instanceof DOMElement) {
            if ($node->localName === 'Folder') {
                $name = $this->directChildText($node, 'name');
                if ($name !== '') {
                    array_unshift($parts, $this->truncate($name, 100));
                }
            }
            $node = $node->parentNode;
        }
        if (!$parts) {
            return null;
        }
        return $this->truncate(implode(' / ', $parts), 500);
    }

    private function directChildText(DOMElement $element, string $localName): string
    {
        foreach ($element->childNodes as $child) {
            if ($child instanceof DOMElement && $child->localName === $localName) {
                return trim((string) $child->textContent);
            }
        }
        return '';
    }

    private function truncate(string $value, int $length): string
    {
        return function_exists('mb_substr') ? mb_substr($value, 0, $length) : substr($value, 0, $length);
    }
}
