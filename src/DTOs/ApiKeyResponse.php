<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class ApiKeyResponse extends DTO
{
    public string $api_key_id;

    public string $name;
}
