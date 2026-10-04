<?php
declare(strict_types=1);
namespace Plugins\PagerAudio;

use App\Core\Clock;
use App\Core\Config;

/** Converts Pager Audio DATETIME values using the application's explicit clock policy. */
final class PagerTimestamp
{
    public static function operationalFromStorage(string $value): \DateTimeImmutable
    {
        $zone = Clock::timezone((string) Config::get('app.timezone', 'America/New_York'));
        $date = \DateTimeImmutable::createFromFormat('!Y-m-d H:i:s', $value, $zone);
        $errors = \DateTimeImmutable::getLastErrors();
        if (!$date || (is_array($errors) && ($errors['warning_count'] || $errors['error_count'])) || $date->format('Y-m-d H:i:s') !== $value) {
            throw new \InvalidArgumentException('The Pager Audio record does not contain a valid operational page time.');
        }
        return $date;
    }
}
