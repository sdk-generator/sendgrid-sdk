<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class GoogleAnalyticsSettings extends DTO
{
    public bool $enabled;

    public string $utm_campaign;

    public string $utm_content;

    public string $utm_medium;

    public string $utm_source;

    public string $utm_term;
}
