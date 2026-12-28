<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\SsoErrorResponse;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $error_id;

    public ?string $field;

    public string $message;
}
