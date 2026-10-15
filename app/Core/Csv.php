<?php
declare(strict_types=1);
namespace App\Core;

final class Csv
{
    /** Export-only protection; stored source values are never rewritten. */
    public static function cell(mixed $value, bool $preserveNumbers = false): string
    {
        $cell = (string) ($value ?? '');
        // Preserve numeric coordinates/counts where the existing exporter allows them,
        // but never exempt a value containing spreadsheet control characters.
        if ($preserveNumbers && is_numeric($cell) && !preg_match('/[\x00-\x1f\x7f]/', $cell)) {
            return $cell;
        }
        // Byte-based matching also works when imported text contains invalid UTF-8.
        // EF BC variants are full-width equals, plus, minus and at signs.
        return preg_match('/\A[\x00-\x20\x7f]*(?:[=+\-@\t\r\n]|\xEF\xBC[\x9D\x8B\x8D\xA0])/', $cell)
            ? "'" . $cell : $cell;
    }
}
