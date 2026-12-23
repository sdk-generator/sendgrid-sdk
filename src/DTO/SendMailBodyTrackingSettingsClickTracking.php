<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SendMailBodyTrackingSettingsClickTracking extends DTO
{
    public bool $enable;

    public bool $enable_text;
}
