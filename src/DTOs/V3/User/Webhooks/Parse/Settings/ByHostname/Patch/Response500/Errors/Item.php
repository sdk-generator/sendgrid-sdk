<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\User\Webhooks\Parse\Settings\ByHostname\Patch\Response500\Errors;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $message;
}
