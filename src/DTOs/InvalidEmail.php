<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InvalidEmail extends DTO
{
    public int $created;

    public string $email;

    public string $reason;
}
