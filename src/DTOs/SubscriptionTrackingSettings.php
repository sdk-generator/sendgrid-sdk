<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SubscriptionTrackingSettings extends DTO
{
    public bool $enabled;

    public string $html_content;

    public string $landing;

    public string $plain_content;

    public string $replace;

    public string $url;
}
