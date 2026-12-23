<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EventWebhookSignedResponseProp extends DTO
{
    public string $public_key;
}
