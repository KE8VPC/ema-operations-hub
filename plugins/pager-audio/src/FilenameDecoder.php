<?php
declare(strict_types=1);
namespace Plugins\PagerAudio;

/** Side-effect-free decoding shared by future intake and settings preview. */
final class FilenameDecoder
{
    public static function normalizeAgency(string $agency): string
    {
        return trim((string)preg_replace('/\s+/u', ' ', str_replace('_', ' ', $agency)));
    }

    public static function decode(string $filename, string $sourceTimezone, string $applicationTimezone): ?array
    {
        if (strlen($filename)>255 || preg_match('/[\x00-\x1f\x7f\/\\\\]/', $filename)) return null;
        $receiver=null;
        $identifier=null;
        if (preg_match('/^(.+)_([0-9]{4})_([0-9]{2})_([0-9]{2})_([0-9]{2})_([0-9]{2})_([0-9]{2})\.mp3$/iD', $filename, $m)) {
            $format='twotonedetect';
        } elseif (preg_match('/^(.+?)_([0-9]{4})-([0-9]{2})-([0-9]{2})_([0-9]{2})-([0-9]{2})-([0-9]{2})(?:_([A-Za-z0-9][A-Za-z0-9.-]{0,63})(?:_([A-Za-z0-9][A-Za-z0-9-]{0,63}))?)?\.mp3$/iD', $filename, $m)) {
            $format='tone-sentry';
            // One suffix is the recording ID. Two suffixes mean receiver + ID.
            if (isset($m[9]) && $m[9]!=='') {$receiver=$m[8];$identifier=$m[9];}
            elseif (isset($m[8]) && $m[8]!=='') {$identifier=$m[8];}
        } else {
            return null;
        }
        $agency=self::normalizeAgency($m[1]);
        if ($agency==='') return null;
        // Fail explicitly on configuration errors instead of silently changing timezone.
        $sourceZone=new \DateTimeZone($sourceTimezone);
        $appZone=new \DateTimeZone($applicationTimezone);
        $value=sprintf('%s-%s-%s %s:%s:%s', $m[2],$m[3],$m[4],$m[5],$m[6],$m[7]);
        $date=\DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $value, $sourceZone);
        if (!$date || $date->format('Y-m-d H:i:s')!==$value) return null;
        $nominal=(new \DateTimeImmutable($value,new \DateTimeZone('UTC')))->getTimestamp();
        $transitions=$sourceZone->getTransitions($nominal-172800,$nominal+172800)?:[];
        $possibilities=[];
        foreach($transitions as $transition){$stamp=$nominal-(int)$transition['offset'];if((new \DateTimeImmutable('@'.$stamp))->setTimezone($sourceZone)->format('Y-m-d H:i:s')===$value)$possibilities[$stamp]=true;}
        return [
            'format'=>$format, 'file_name'=>$filename, 'agency_key'=>$m[1],
            'agency_name'=>$agency, 'receiver'=>$receiver, 'recording_id'=>$identifier,
            // Preserve the filename clock as well as the application-local instant.
            // `paged_at` remains the operational DATETIME used for incident matching.
            'source_timezone'=>$sourceTimezone, 'source_paged_at'=>$date,
            'paged_at'=>$date->setTimezone($appZone),
            'ambiguous_time'=>count($possibilities)>1,
        ];
    }
}
