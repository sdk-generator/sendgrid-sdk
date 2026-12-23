<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class InvalidDeleteRequest extends DTO
{
    public string $message;

    public string $parameter;
}
