<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send\Post\TrackingSettings;

use \SDKRuntime\Models\DTO;

final class Ganalytics extends DTO
{
    public bool $enable;

    public string $utm_campaign;

    public string $utm_content;

    public string $utm_medium;

    public string $utm_source;

    public string $utm_term;
}
