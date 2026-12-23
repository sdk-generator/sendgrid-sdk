<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SendMailBodyTrackingSettingsOpenTracking extends DTO
{
    public bool $enable;

    public string $substitution_tag;
}
