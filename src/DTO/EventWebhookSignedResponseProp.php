<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class EventWebhookSignedResponseProp extends DTO
{
    public string $public_key;
}
