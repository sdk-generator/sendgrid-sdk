<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\TrackingSettings\Open;

use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public bool $enabled;
}
