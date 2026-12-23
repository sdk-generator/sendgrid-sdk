<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class InvalidDeleteRequest extends DTO
{
    public string $message;

    public string $parameter;
}
