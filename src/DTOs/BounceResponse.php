<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class BounceResponse extends DTO
{
    public float $created;

    public string $email;

    public string $reason;

    public string $status;
}
