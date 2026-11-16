<?php
declare(strict_types=1);

namespace Plugins\GpimsInventory;

final class ApiException extends \RuntimeException
{
    public function __construct(string $message, int $status = 0, public readonly ?string $reason = null)
    {
        parent::__construct($message, $status);
    }
}
