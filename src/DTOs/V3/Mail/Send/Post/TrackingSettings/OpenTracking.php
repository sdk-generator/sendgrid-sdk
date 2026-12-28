<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send\Post\TrackingSettings;

use \SDKRuntime\Models\DTO;

final class OpenTracking extends DTO
{
    public bool $enable;

    public string $substitution_tag;
}
