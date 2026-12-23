<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class EventWebhookDateResponseProps extends DTO
{
    public ?string $created_date;

    public string $updated_date;
}
