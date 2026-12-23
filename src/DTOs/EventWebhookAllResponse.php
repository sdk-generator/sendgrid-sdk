<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\EventWebhookAllResponseWebhooks;

final class EventWebhookAllResponse extends DTO
{
    public float $max_allowed;

    public EventWebhookAllResponseWebhooks $webhooks;
}
