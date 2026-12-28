<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send\Post\TrackingSettings;

use \SDKRuntime\Models\DTO;

final class ClickTracking extends DTO
{
    public bool $enable;

    public bool $enable_text;
}
