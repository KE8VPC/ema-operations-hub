<?php
declare(strict_types=1);

namespace Plugins\GpimsInventory;

final class InventorySync
{
    private const MAX_ITEMS = 5000;
    private const PAGE_SIZE = 100;

    public static function metadata(callable $get): array
    {
        $meta = $get('meta');
        $installation = $meta['installation_id'] ?? null;
        $integration = $meta['integration_id'] ?? null;
        $generation = $meta['data_generation'] ?? null;
        if (!is_string($installation) || !preg_match('/\A[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}\z/iD', $installation)
            || (!is_string($integration) && !is_int($integration)) || !preg_match('/\A[A-Za-z0-9_-]{1,80}\z/D', (string)$integration)
            || !is_string($generation) || !preg_match('/\A[0-9a-f]{8}(?:-[0-9a-f]{4}){3}-[0-9a-f]{12}\z/iD', $generation)) {
            throw new ApiException('GPIMS returned an invalid connection identity.');
        }
        return [
            'identity' => [strtolower($installation), (string)$integration, strtolower($generation)],
            'tx' => self::sequence($meta['safe_tx_seq'] ?? null),
            'change' => self::sequence($meta['safe_change_seq'] ?? null),
            'scopes' => is_array($meta['scopes'] ?? null) ? array_values(array_filter($meta['scopes'], 'is_string')) : [],
        ];
    }

    public static function read(callable $get, array $start, ?array $previous, bool $full): array
    {
        if ($previous && ($start['tx'] < $previous['tx'] || $start['change'] < $previous['change'])) {
            throw new ApiException('GPIMS sync positions moved backward. Review the connection before accepting its current identity.');
        }
        if (!$previous || $full) {
            return self::collect($get, $start, $previous['tx'] ?? $start['tx'], true, []);
        }
        try {
            return self::collect($get, $start, $previous['tx'], false, $previous);
        } catch (ApiException $error) {
            if ($error->getCode() !== 1001 && ($error->getCode() !== 410 || $error->reason !== 'cursor_expired')) {
                throw $error;
            }
            return self::collect($get, $start, $previous['tx'], true, []);
        }
    }

    private static function collect(callable $get, array $start, int $previousTx, bool $full, array $previous): array
    {
        $items = $previous['items'] ?? [];
        if ($full) {
            foreach (self::rows($get, 'items', 'after_id', 'id', 0) as $id => $row) {
                $items[$id] = self::item($row);
                if (count($items) > self::MAX_ITEMS) {
                    throw new ApiException('The GPIMS inventory exceeds the preview limit of 5,000 items.');
                }
            }
        }
        $end = $full ? self::metadata($get) : $start;
        self::assertContinuation($start, $end);
        $changes = [];
        foreach (self::rows($get, 'items/changes', 'after', 'seq', $previous['change'] ?? $start['change'], $end['change']) as $seq => $row) {
            $id = self::sequence($row['item_id'] ?? null, 1);
            $kind = $row['kind'] ?? null;
            if (!in_array($kind, ['created','updated','archived','trashed','restored','purged'], true)) {
                throw new ApiException('GPIMS returned an unknown item change.');
            }
            $changes[$id] = ['version' => $seq, 'removed' => in_array($kind, ['trashed','purged'], true), 'stock' => 0];
        }
        foreach (self::rows($get, 'transactions', 'after', 'seq', $full ? $start['tx'] : $previousTx, $end['tx']) as $seq => $row) {
            $id = self::sequence($row['item_id'] ?? null, 1);
            $changes[$id] ??= ['version' => 0, 'removed' => false, 'stock' => 0];
            $changes[$id]['stock'] = $seq;
        }
        if (!$full && count($changes) > 35) {
            throw new ApiException('GPIMS inventory needs a full refresh.', 1001);
        }
        foreach ($changes as $id => $change) {
            $item = $items[$id] ?? null;
            if ($change['removed'] && ($item === null || $item['version'] <= $change['version'])) {
                unset($items[$id]);
                continue;
            }
            if ($item && $item['version'] >= $change['version'] && $item['rev'] >= $change['stock']) {
                continue;
            }
            $detail = $get('items/' . $id);
            $updated = self::item($detail['item'] ?? $detail);
            if ($updated['id'] !== $id || $updated['version'] < max($change['version'], $item['version'] ?? 0)
                || $updated['rev'] < max($change['stock'], $item['rev'] ?? 0)) {
                throw new ApiException('GPIMS returned older or mismatched item data.');
            }
            $items[$id] = $updated;
        }
        self::assertContinuation($end, self::metadata($get));
        if (count($items) > self::MAX_ITEMS) {
            throw new ApiException('The GPIMS inventory exceeds the preview limit of 5,000 items.');
        }
        return ['items'=>$items, 'tx'=>$end['tx'], 'change'=>$end['change'], 'full'=>$full];
    }

    private static function assertContinuation(array $earlier, array $later): void
    {
        if ($earlier['identity'] !== $later['identity'] || $later['tx'] < $earlier['tx'] || $later['change'] < $earlier['change']) {
            throw new ApiException('GPIMS identity or sync position changed during the refresh.');
        }
    }

    private static function rows(callable $get, string $path, string $parameter, string $key, int $cursor, ?int $upTo = null): \Generator
    {
        while ($upTo === null || $cursor < $upTo) {
            $page = $get($path, [$parameter=>$cursor, 'limit'=>self::PAGE_SIZE]);
            $rows = $page['rows'] ?? null;
            $more = $page['has_more'] ?? null;
            if (!is_array($rows) || !array_is_list($rows) || count($rows) > self::PAGE_SIZE || !is_bool($more) || ($more && !$rows)) {
                throw new ApiException('GPIMS returned an invalid inventory page.');
            }
            foreach ($rows as $row) {
                if (!is_array($row)) {
                    throw new ApiException('GPIMS returned an invalid inventory row.');
                }
                $value = self::sequence($row[$key] ?? null, 1);
                if ($value <= $cursor) {
                    throw new ApiException('GPIMS returned inventory rows out of order.');
                }
                if ($upTo !== null && $value > $upTo) {
                    return;
                }
                $cursor = $value;
                yield $value => $row;
            }
            if (!$more) {
                return;
            }
            if (self::sequence($page['next_cursor'] ?? null) !== $cursor) {
                throw new ApiException('GPIMS returned an invalid continuation cursor.');
            }
        }
    }

    public static function item(array $row): array
    {
        $item = [
            'id'=>self::sequence($row['id'] ?? null, 1),
            'rev'=>self::sequence($row['rev'] ?? null),
            'version'=>self::sequence($row['version'] ?? null),
        ];
        foreach (['name','type','unit','status','category','location'] as $field) {
            $value = $row[$field] ?? null;
            if ($value !== null && (!is_string($value) || strlen($value) > 600)) {
                throw new ApiException('GPIMS returned an invalid inventory field.');
            }
            $item[$field] = $value;
        }
        $quantity = $row['qty'] ?? null;
        if ($quantity !== null && (!is_string($quantity) || !preg_match('/\A-?[0-9]{1,25}(?:\.[0-9]{1,16})?\z/D', $quantity))) {
            throw new ApiException('GPIMS returned an invalid quantity.');
        }
        if (!is_string($item['name']) || trim($item['name']) === '') {
            throw new ApiException('GPIMS returned an item without a name.');
        }
        return $item + ['qty'=>$quantity];
    }

    private static function sequence(mixed $value, int $min = 0): int
    {
        if (is_int($value) && $value >= $min) {
            return $value;
        }
        if (is_string($value) && ctype_digit($value) && (string)(int)$value === $value && (int)$value >= $min) {
            return (int)$value;
        }
        throw new ApiException('GPIMS returned an invalid inventory identifier or cursor.');
    }
}
