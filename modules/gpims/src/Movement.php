<?php
declare(strict_types=1);

namespace Modules\Gpims;

use Plugins\GpimsInventory\ApiException;

final class Movement
{
    public const LABELS = [
        'use'=>'Record use', 'restock'=>'Restock', 'adjust'=>'Record count',
        'checkout'=>'Check out', 'return'=>'Return', 'undo'=>'Undo',
    ];

    public static function canReviewUndo(array $entry): bool
    {
        return $entry['state'] === 'confirmed' && $entry['undo_open']
            && in_array($entry['operation'], ['use', 'restock', 'adjust'], true)
            && self::id($entry['transaction_id']) !== null;
    }

    public static function options(string $type, array $scopes): array
    {
        $allowed = match ($type) {
            'consumable' => ['use', 'restock', 'adjust'],
            'fixed' => ['restock', 'adjust'],
            'asset' => ['checkout', 'return'],
            'returnable' => ['restock', 'adjust', 'checkout', 'return'],
            default => [],
        };
        if (!in_array('read_people', $scopes, true)) {
            $allowed = array_diff($allowed, ['checkout']);
        }
        return array_intersect_key(self::LABELS, array_flip($allowed));
    }

    public static function outcomes(string $type): array
    {
        return $type === 'returnable'
            ? ['good'=>'Good', 'damaged'=>'Damaged', 'lost'=>'Lost', 'used'=>'Used']
            : ['good'=>'Good', 'needs_attention'=>'Needs attention', 'damaged'=>'Damaged', 'lost'=>'Lost'];
    }

    public static function id(mixed $value, int $minimum = 1): ?int
    {
        if (!is_int($value) && (!is_string($value) || !ctype_digit($value))) {
            return null;
        }
        $id = filter_var($value, FILTER_VALIDATE_INT, ['options'=>['min_range'=>$minimum]]);
        return $id === false ? null : $id;
    }

    public static function path(array $review): string
    {
        return $review['operation'] === 'undo'
            ? 'transactions/' . $review['transaction_id'] . '/undo'
            : 'items/' . $review['item_id'] . '/' . $review['operation'];
    }

    public static function payload(array $review, array $input, array $operator): array
    {
        $operation = $review['operation'];
        $type = $review['type'];
        $payload = [
            'by'=>mb_substr($operator['name'], 0, 100),
            'by_id'=>(string)$operator['id'],
        ];
        if ($operation === 'undo') {
            return $payload;
        }
        if (!isset(self::LABELS[$operation])) {
            throw new ApiException('Choose a GPIMS inventory action.');
        }
        $payload['expected_rev'] = $review['revision'];
        foreach (['ref'=>60, 'note'=>250] as $field=>$limit) {
            $value = self::field($input, $field);
            if (mb_strlen($value) > $limit) {
                throw new ApiException('The incident reference or note is too long.');
            }
            if ($value !== '') {
                $payload[$field] = $value;
            }
        }
        if (in_array($operation, ['use', 'restock', 'adjust'], true)
            || ($type === 'returnable' && in_array($operation, ['checkout', 'return'], true))) {
            $field = $operation === 'adjust' ? 'counted_qty' : 'qty';
            $quantity = self::field($input, $field);
            if (!preg_match('/\A(?:0|[1-9][0-9]{0,9})(?:\.[0-9]{1,2})?\z/D', $quantity)
                || (float)$quantity > 9999999999 || ($operation !== 'adjust' && (float)$quantity === 0.0)) {
                throw new ApiException('Enter a valid quantity with at most two decimal places.');
            }
            [$whole, $fraction] = array_pad(explode('.', $quantity, 2), 2, '');
            $payload[$field] = $whole . '.' . str_pad($fraction, 2, '0');
        }
        $dateField = ['restock'=>'lot_expiry', 'checkout'=>'due'][$operation] ?? null;
        if ($dateField !== null && ($date = self::field($input, $dateField)) !== '') {
            if (!preg_match('/\A(\d{4})-(\d{2})-(\d{2})\z/D', $date, $parts)
                || !checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1])) {
                throw new ApiException('Enter a valid date.');
            }
            $payload[$dateField] = $date;
        }
        if ($operation === 'checkout') {
            $payload['person_id'] = self::choice($input, 'person_id', $review['choices']);
        }
        if ($operation === 'return') {
            $outcome = self::field($input, 'outcome');
            if (!isset(self::outcomes($type)[$outcome])) {
                throw new ApiException('Choose a return outcome.');
            }
            $payload['outcome'] = $outcome;
            if ($type === 'returnable') {
                $payload['issue_id'] = self::choice($input, 'issue_id', $review['choices']);
            }
        }
        return $payload;
    }

    private static function field(array $input, string $key): string
    {
        $value = $input[$key] ?? '';
        if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) {
            throw new ApiException('The inventory form contains an invalid value.');
        }
        return trim($value);
    }

    private static function choice(array $input, string $field, array $choices): int
    {
        $id = self::id(self::field($input, $field));
        if ($id === null || !in_array($id, $choices, true)) {
            throw new ApiException('Choose a current entry from GPIMS.');
        }
        return $id;
    }
}
