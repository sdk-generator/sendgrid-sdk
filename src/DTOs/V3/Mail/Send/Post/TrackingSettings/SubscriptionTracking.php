<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send\Post\TrackingSettings;

use \SDKRuntime\Models\DTO;

final class SubscriptionTracking extends DTO
{
    public bool $enable;

    public string $html;

    public string $substitution_tag;

    public string $text;
}
