<?php
declare(strict_types=1);

namespace Modules\OperationalMap\Controllers;

use App\Core\Audit;
use DOMDocument;
use DOMElement;
use Modules\OperationalMap\MapData;

final class ExportController
{
    public function kml(): never
    {
        $facilities = MapData::facilities();
        $features = MapData::features();
        $document = new DOMDocument('1.0', 'UTF-8');
        $document->formatOutput = true;
        $kml = $document->createElementNS('http://www.opengis.net/kml/2.2', 'kml');
        $document->appendChild($kml);
        $root = $document->createElement('Document');
        $kml->appendChild($root);
        $this->text($document, $root, 'name', 'EMA Operations Hub authorized map export');

        $facilityFolder = $document->createElement('Folder');
        $root->appendChild($facilityFolder);
        $this->text($document, $facilityFolder, 'name', 'Organization facilities');
        foreach ($facilities as $facility) {
            $placemark = $document->createElement('Placemark');
            $facilityFolder->appendChild($placemark);
            $this->text($document, $placemark, 'name', $facility['organization'] . ' - ' . $facility['name']);
            $description = trim(implode("\n", array_filter([$facility['facility_type'], $facility['address'], $facility['phone']])));
            if ($description !== '') {
                $this->text($document, $placemark, 'description', $description);
            }
            $point = $document->createElement('Point');
            $placemark->appendChild($point);
            $this->text($document, $point, 'coordinates', $this->position([(float) $facility['longitude'], (float) $facility['latitude']]));
        }

        $featureFolder = $document->createElement('Folder');
        $root->appendChild($featureFolder);
        $this->text($document, $featureFolder, 'name', 'Imported operational layers');
        foreach ($features as $feature) {
            $properties = $feature['properties'];
            $placemark = $document->createElement('Placemark');
            $featureFolder->appendChild($placemark);
            $this->text($document, $placemark, 'name', (string) $properties['name']);
            $description = trim(implode("\n", array_filter([
                $properties['organization'] ?? null,
                $properties['collection'] ?? null,
                $properties['category_label'] ?? null,
                $properties['incident_number'] ?? null,
                isset($properties['description']) ? strip_tags((string) $properties['description']) : null,
            ])));
            if ($description !== '') {
                $this->text($document, $placemark, 'description', $description);
            }
            $this->appendGeometry($document, $placemark, $feature['geometry']);
        }

        $xml = $document->saveXML();
        if (!is_string($xml)) {
            $xml = '<?xml version="1.0" encoding="UTF-8"?><kml xmlns="http://www.opengis.net/kml/2.2"><Document/></kml>';
        }
        Audit::log('mapping.kml_exported', 'operational_map', null, ['facility_count' => count($facilities), 'feature_count' => count($features)]);
        header('Content-Type: application/vnd.google-earth.kml+xml; charset=UTF-8');
        header('Content-Disposition: attachment; filename="ema-operational-map-' . date('Y-m-d-His') . '.kml"');
        header('Content-Length: ' . strlen($xml));
        header('X-Content-Type-Options: nosniff');
        echo $xml;
        exit;
    }

    private function appendGeometry(DOMDocument $document, DOMElement $parent, array $geometry): void
    {
        if ($geometry['type'] === 'GeometryCollection') {
            $multi = $document->createElement('MultiGeometry');
            $parent->appendChild($multi);
            foreach ($geometry['geometries'] as $child) {
                $this->appendGeometry($document, $multi, $child);
            }
            return;
        }
        if ($geometry['type'] === 'Point') {
            $point = $document->createElement('Point');
            $parent->appendChild($point);
            $this->text($document, $point, 'coordinates', $this->position($geometry['coordinates']));
            return;
        }
        if ($geometry['type'] === 'LineString') {
            $line = $document->createElement('LineString');
            $parent->appendChild($line);
            $this->text($document, $line, 'coordinates', implode(' ', array_map(fn (array $position): string => $this->position($position), $geometry['coordinates'])));
            return;
        }
        if ($geometry['type'] === 'Polygon') {
            $polygon = $document->createElement('Polygon');
            $parent->appendChild($polygon);
            foreach ($geometry['coordinates'] as $index => $ring) {
                $boundary = $document->createElement($index === 0 ? 'outerBoundaryIs' : 'innerBoundaryIs');
                $polygon->appendChild($boundary);
                $linearRing = $document->createElement('LinearRing');
                $boundary->appendChild($linearRing);
                $this->text($document, $linearRing, 'coordinates', implode(' ', array_map(fn (array $position): string => $this->position($position), $ring)));
            }
        }
    }

    private function position(array $position): string
    {
        $values = [$this->number((float) $position[0]), $this->number((float) $position[1])];
        if (isset($position[2])) {
            $values[] = $this->number((float) $position[2], 3);
        }
        return implode(',', $values);
    }

    private function number(float $number, int $precision = 7): string
    {
        $value = rtrim(rtrim(number_format($number, $precision, '.', ''), '0'), '.');
        return $value === '-0' || $value === '' ? '0' : $value;
    }

    private function text(DOMDocument $document, DOMElement $parent, string $name, string $value): void
    {
        $element = $document->createElement($name);
        $element->appendChild($document->createTextNode($value));
        $parent->appendChild($element);
    }
}
