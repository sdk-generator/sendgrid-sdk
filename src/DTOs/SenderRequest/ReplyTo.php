<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SenderRequest;

use \SDKRuntime\Models\DTO;

final class ReplyTo extends DTO
{
    public string $email;

    public string $name;
}
