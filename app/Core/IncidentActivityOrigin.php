<?php
namespace App\Core;

final class IncidentActivityOrigin
{
    public static function label(array $entry): string
    {
        $author = (string) ($entry['author_name'] ?? '');
        if (($entry['activity_type'] ?? '') !== 'Incident created') return $author;
        $payload = json_decode((string) ($entry['creation_payload'] ?? ''), true);
        if (!is_array($payload)) $payload = [];
        $source = $payload['source'] ?? '';
        if ($source === 'river_gauge') return 'Automatically entered by river gauge monitoring';
        if ($source === 'active911_auto') return 'Automatically entered by Active911 polling';
        if ($source === 'reviewed_active911') return 'Active911 review' . ($author !== '' ? ' · ' . $author : '');
        if ($source === 'pager_audio') {
            $mode = $payload['creation_mode'] ?? '';
            if ($mode === 'automatic' || ($mode === '' && ($entry['creation_description'] ?? '') === 'Automatically created from pager audio.')) {
                return 'Automatically entered by pager audio scanning';
            }
            if ($mode === 'reviewed' || ($entry['creation_description'] ?? '') === 'Created from pager audio review.') {
                return 'Pager audio review' . ($author !== '' ? ' · ' . $author : '');
            }
            return 'Pager audio';
        }
        // Retained older pager incidents may no longer have their creation event.
        if (!$payload && str_starts_with((string) ($entry['incident_number'] ?? ''), 'PAGER-') && ($entry['creation_description'] ?? '') === 'Automatically created from pager audio.') {
            return 'Automatically entered by pager audio scanning';
        }
        return $author;
    }
}
