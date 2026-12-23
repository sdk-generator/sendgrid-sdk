<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateSignedEventWebhookResponse200 extends DTO
{
    public string $id;

    public string $public_key;
}
