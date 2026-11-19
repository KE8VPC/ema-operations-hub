<?php
declare(strict_types=1);

namespace Modules\Gpims\Controllers;

use App\Core\{Audit, Auth, Csrf, HttpException, Request, Session, Url, View};
use Modules\Gpims\{ActionHistory, Movement};
use Plugins\GpimsInventory\{ApiException, Client, Connection};

final class MovementController
{
    public function review(): void
    {
        [$agency, $operator] = $this->access();
        $itemId = Movement::id(Request::input('id'));
        $operation = Request::input('action', '');
        if ($itemId === null || !is_string($operation)) {
            throw new HttpException(404, 'GPIMS item unavailable.');
        }
        try {
            $data = Connection::withInventoryWriter($agency, function (Client $client, string $identity, array $scopes) use ($itemId, $operation, $agency, $operator): array {
                $item = $client->get('items/' . $itemId)['item'] ?? null;
                $revision = Movement::id($item['rev'] ?? null, 0);
                if (Movement::id($item['id'] ?? null) !== $itemId || $revision === null || !is_string($item['name'] ?? null)
                    || !is_string($item['type'] ?? null) || !empty($item['archived'])) {
                    throw new ApiException('GPIMS did not return a current item for this action.');
                }
                $actions = Movement::options($item['type'], $scopes);
                $choices = [];
                $key = null;
                if ($operation !== '') {
                    if (!isset($actions[$operation])) {
                        throw new ApiException('That inventory action is unavailable for this item or token.');
                    }
                    $choices = $this->choices($client, $itemId, $item['type'], $operation);
                    $key = $this->saveReview($agency, $operator, [
                        'item_id'=>$itemId, 'name'=>mb_substr($item['name'], 0, 255), 'type'=>$item['type'],
                        'identity'=>$identity, 'revision'=>$revision, 'operation'=>$operation, 'choices'=>array_keys($choices),
                    ]);
                }
                return compact('item', 'itemId', 'actions', 'operation', 'choices', 'key');
            });
        } catch (ApiException $error) {
            Session::flash('error', $error->getMessage());
            Url::redirect('gpims');
        }
        View::renderModule('gpims', 'movement', $data);
    }

    public function activity(): void
    {
        [$agency, $operator] = $this->access();
        $data = ActionHistory::page($agency, Request::input('page', 1), Request::input('state', ''), Request::input('operation', ''));
        View::renderModule('gpims', 'activity', $data + ['operatorId'=>(int)$operator['id']]);
    }

    public function undo(): void
    {
        [$agency, $operator] = $this->access();
        $original = ActionHistory::find($agency, (int)$operator['id'], $this->actionKey('original'));
        if (!$original || !Movement::canReviewUndo($original)) {
            throw new HttpException(404, 'No eligible GPIMS action was found.');
        }
        $item = ['name'=>$original['item_name'], 'type'=>'', 'qty'=>null];
        $key = $this->saveReview($agency, $operator, [
            'item_id'=>(int)$original['item_id'], 'name'=>$original['item_name'], 'type'=>'',
            'identity'=>$original['connection_identity'], 'operation'=>'undo', 'transaction_id'=>(int)$original['transaction_id'],
            'original'=>$original['action_key'],
        ]);
        View::renderModule('gpims', 'movement', [
            'item'=>$item, 'itemId'=>(int)$original['item_id'], 'actions'=>[], 'operation'=>'undo',
            'choices'=>[], 'key'=>$key, 'original'=>$original,
        ]);
    }

    public function submit(): void
    {
        [$agency, $operator] = $this->access();
        Csrf::verify();
        $key = $this->actionKey('key');
        $retry = Request::input('retry') === '1';
        try {
            $result = Connection::withInventoryWriter($agency, function (Client $client, string $identity, array $scopes) use ($agency, $operator, $key, $retry): array {
                $existing = ActionHistory::find($agency, (int)$operator['id'], $key);
                if ($existing) {
                    if (!$retry) {
                        return ['state'=>$existing['state'], 'message'=>'This form was already submitted. See the action in GPIMS activity.'];
                    }
                    if ($existing['operation'] === 'checkout' && !in_array('read_people', $scopes, true)) {
                        throw new ApiException('The GPIMS token no longer has access to people for checkout.');
                    }
                    $result = ActionHistory::send($existing, $identity, $client->post(...));
                    $this->audit((int)$existing['item_id'], $existing['operation'], $result);
                    return $result;
                }
                $reviews = Session::get('gpims_action_reviews', []);
                $review = $reviews[$key] ?? null;
                if ($retry || !$review || $review['created'] < time() - 1200 || $review['agency'] !== $agency
                    || $review['operator'] !== (int)$operator['id'] || $review['identity'] !== $identity) {
                    throw new ApiException('This action review expired or the connection changed. Open the item again.');
                }
                if ($review['operation'] === 'undo') {
                    $original = ActionHistory::find($agency, (int)$operator['id'], $review['original']);
                    if (!$original || !Movement::canReviewUndo($original)) {
                        throw new ApiException('Only confirmed stock use, restocks and counts from the past seven days can be reviewed for undo.');
                    }
                } elseif (!isset(Movement::options($review['type'], $scopes)[$review['operation']])) {
                    throw new ApiException('The GPIMS token no longer permits that action.');
                }
                $row = ActionHistory::record($agency, $operator, $key, $review, $_POST);
                unset($reviews[$key]);
                Session::put('gpims_action_reviews', $reviews);
                $result = ActionHistory::send($row, $identity, $client->post(...));
                $this->audit($review['item_id'], $review['operation'], $result);
                return $result;
            });
            Session::flash($result['state'] === 'confirmed' ? 'success' : 'error', $result['message']);
        } catch (ApiException $error) {
            Session::flash('error', $error->getMessage());
        }
        Url::redirect('gpims/activity');
    }

    private function access(): array
    {
        Auth::requirePermission('gpims.view');
        Auth::requirePermission('gpims.write');
        return [Connection::agency(), Auth::realUser()];
    }

    private function audit(int $item, string $operation, array $result): void
    {
        Audit::log('gpims.inventory_action', 'gpims_item', $item, [
            'operation'=>$operation, 'state'=>$result['state'], 'transaction_id'=>$result['transaction_id'],
        ]);
    }

    private function actionKey(string $field): string
    {
        $key = Request::input($field);
        if (!is_string($key) || !preg_match('/\A[a-f0-9]{32}\z/D', $key)) {
            throw new HttpException(422, 'Invalid GPIMS action reference.');
        }
        return $key;
    }

    private function saveReview(int $agency, array $operator, array $review): string
    {
        $reviews = array_filter(Session::get('gpims_action_reviews', []), static fn(array $entry): bool => $entry['created'] >= time() - 1200);
        $key = bin2hex(random_bytes(16));
        $reviews[$key] = $review + ['agency'=>$agency, 'operator'=>(int)$operator['id'], 'created'=>time()];
        Session::put('gpims_action_reviews', array_slice($reviews, -15, null, true));
        return $key;
    }

    private function choices(Client $client, int $itemId, string $type, string $operation): array
    {
        $checkout = $operation === 'checkout';
        if (!$checkout && !($type === 'returnable' && $operation === 'return')) {
            return [];
        }
        $rows = $client->get($checkout ? 'people' : 'checkouts')['rows'] ?? null;
        if (!is_array($rows) || !array_is_list($rows)) {
            throw new ApiException('GPIMS could not provide the selection list for this action.');
        }
        $options = [];
        foreach ($rows as $row) {
            if (!is_array($row) || (!$checkout && (($row['kind'] ?? '') !== 'issue' || Movement::id($row['item_id'] ?? null) !== $itemId))) {
                continue;
            }
            $id = Movement::id($row[$checkout ? 'id' : 'issue_id'] ?? null);
            if ($id !== null) {
                $options[$id] = $checkout ? (string)($row['name'] ?? 'Person') . ' (#' . $id . ')'
                    : 'Checkout #' . $id . ' · ' . (string)($row['qty_open'] ?? '') . ' outstanding';
            }
        }
        return $options;
    }
}
