<?php
declare(strict_types=1);

namespace Modules\Gpims;

use App\Core\{Database, ErrorHandler};
use Plugins\GpimsInventory\{ApiException, Connection};

final class ActionHistory
{
    private const REJECTIONS = [
        'stale_stock'=>'Stock changed in GPIMS. Review the latest item and start a new action.',
        'insufficient_stock'=>'GPIMS has insufficient stock for that quantity.',
        'not_available'=>'The item is currently unavailable in GPIMS.',
        'not_checked_out'=>'The item is no longer checked out.',
        'return_rejected'=>'GPIMS could not accept the return. Review the open checkout and quantity.',
        'undo_not_allowed'=>'GPIMS rejected the undo. Only eligible recent transactions can be undone.',
        'item_archived'=>'The item is archived in GPIMS.',
        'not_found'=>'The item or transaction is no longer available in GPIMS.',
        'wrong_type'=>'That action is unavailable for this GPIMS item type.',
        'unknown_person'=>'The selected person is no longer available in GPIMS.',
        'invalid_field'=>'GPIMS rejected one of the submitted values.',
        'invalid_qty'=>'GPIMS rejected that quantity.',
        'expected_rev_required'=>'GPIMS requires the current item revision. Start a new action.',
    ];

    public static function recent(int $agency): array
    {
        $q = Database::connection()->prepare(
            'SELECT action_key, operator_id, item_id, item_name, operation, state, transaction_id, result_message, created_at,
                    created_at > NOW() - INTERVAL 24 HOUR AS retry_open,
                    created_at > NOW() - INTERVAL 7 DAY AS undo_open
             FROM gpims_inventory_actions WHERE organization_id=?
             ORDER BY created_at DESC, action_key DESC LIMIT 100'
        );
        $q->execute([$agency]);
        return $q->fetchAll();
    }

    public static function page(int $agency, mixed $requestedPage, mixed $state, mixed $operation): array
    {
        $state = is_string($state) && in_array($state, ['confirmed', 'pending', 'rejected'], true) ? $state : '';
        $operation = is_string($operation) && isset(Movement::LABELS[$operation]) ? $operation : '';
        $where = 'organization_id=?';
        $parameters = [$agency];
        foreach (['state'=>$state, 'operation'=>$operation] as $column=>$value) {
            if ($value !== '') {
                $where .= ' AND ' . $column . '=?';
                $parameters[] = $value;
            }
        }
        $pdo = Database::connection();
        $count = $pdo->prepare('SELECT COUNT(*) FROM gpims_inventory_actions WHERE ' . $where);
        $count->execute($parameters);
        $total = (int)$count->fetchColumn();
        $pages = max(1, (int)ceil($total / 50));
        $page = min($pages, filter_var($requestedPage, FILTER_VALIDATE_INT, ['options'=>['min_range'=>1]]) ?: 1);
        $offset = ($page - 1) * 50;
        $q = $pdo->prepare(
            'SELECT action_key, operator_id, item_id, item_name, operation, state, transaction_id, result_message, created_at,
                    created_at > NOW() - INTERVAL 24 HOUR AS retry_open,
                    created_at > NOW() - INTERVAL 7 DAY AS undo_open
             FROM gpims_inventory_actions WHERE ' . $where . '
             ORDER BY created_at DESC, action_key DESC LIMIT 50 OFFSET ' . $offset
        );
        $q->execute($parameters);
        $history = $q->fetchAll();
        $filters = array_filter(compact('state', 'operation'), static fn(string $value): bool => $value !== '');
        return compact('history', 'state', 'operation', 'filters', 'page', 'pages', 'total');
    }

    public static function find(int $agency, int $operator, string $key): ?array
    {
        $q = Database::connection()->prepare(
            'SELECT *, created_at > NOW() - INTERVAL 24 HOUR AS retry_open, created_at > NOW() - INTERVAL 7 DAY AS undo_open
             FROM gpims_inventory_actions WHERE organization_id=? AND operator_id=? AND action_key=?'
        );
        $q->execute([$agency, $operator, $key]);
        return $q->fetch() ?: null;
    }

    public static function record(int $agency, array $operator, string $key, array $review, array $input): array
    {
        $body = json_encode(Movement::payload($review, $input, $operator), JSON_THROW_ON_ERROR | JSON_INVALID_UTF8_SUBSTITUTE);
        $parameters = [
            'action_key'=>$key, 'organization_id'=>$agency, 'operator_id'=>$operator['id'],
            'item_id'=>$review['item_id'], 'item_name'=>$review['name'], 'operation'=>$review['operation'],
            'request_path'=>Movement::path($review), 'request_body'=>$body, 'connection_identity'=>$review['identity'],
        ];
        $pdo = Database::connection();
        $pending = $pdo->prepare(
            "SELECT 1 FROM gpims_inventory_actions
             WHERE organization_id=? AND item_id=? AND connection_identity=? AND state='pending'
             AND created_at > NOW() - INTERVAL 24 HOUR LIMIT 1"
        );
        $pending->execute([$agency, $review['item_id'], $review['identity']]);
        if ($pending->fetchColumn()) {
            throw new ApiException('This item already has an unconfirmed action. Check GPIMS activity before entering another movement.');
        }
        // Persist the immutable request before contacting GPIMS so a lost reply can be replayed safely.
        $pdo->prepare(
            'INSERT INTO gpims_inventory_actions
             (action_key,organization_id,operator_id,item_id,item_name,operation,request_path,request_body,connection_identity)
             VALUES (:action_key,:organization_id,:operator_id,:item_id,:item_name,:operation,:request_path,:request_body,:connection_identity)'
        )->execute($parameters);
        return $parameters + ['state'=>'pending', 'retry_open'=>1];
    }

    public static function send(array $row, string $identity, callable $post): array
    {
        if ($row['state'] !== 'pending' || !$row['retry_open'] || $row['connection_identity'] !== $identity || !$row['request_body']) {
            throw new ApiException('This action can no longer be sent. Review its history in GPIMS.');
        }
        $state = 'pending';
        $transaction = null;
        $message = 'GPIMS did not confirm the outcome. Check GPIMS or retry this same action from activity.';
        try {
            $response = $post($row['request_path'], $row['request_body'], $row['action_key']);
            $transaction = Movement::id($response['transaction_id'] ?? null);
            if ($transaction !== null && Movement::id($response['item']['id'] ?? null) === (int)$row['item_id']) {
                $state = 'confirmed';
                $message = 'GPIMS confirmed the action.';
            } else {
                $transaction = null;
            }
        } catch (ApiException $error) {
            if (in_array($error->getCode(), [400, 404, 409, 422], true) && isset(self::REJECTIONS[$error->reason])) {
                $state = 'rejected';
                $message = self::REJECTIONS[$error->reason];
            }
        }
        $pdo = Database::connection();
        $pdo->prepare(
            'UPDATE gpims_inventory_actions SET state=?, transaction_id=?, result_message=?, request_body=?
             WHERE action_key=? AND organization_id=? AND operator_id=? AND state=\'pending\''
        )->execute([$state, $transaction, $message, $state === 'pending' ? $row['request_body'] : null,
            $row['action_key'], $row['organization_id'], $row['operator_id']]);
        if ($state === 'confirmed') {
            try {
                Connection::rememberWrittenItem((int)$row['organization_id'], $identity, $response['item']);
                $pdo->prepare('UPDATE scheduled_jobs SET next_run_at=NOW() WHERE job_key=? AND is_enabled=1')
                    ->execute([Connection::JOB]);
            } catch (\Throwable $error) {
                ErrorHandler::log($error, 'gpims-cache-after-action');
            }
        }
        return ['state'=>$state, 'transaction_id'=>$transaction, 'message'=>$message];
    }
}
