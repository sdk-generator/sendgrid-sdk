<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SendMailBodyTrackingSettingsSubscriptionTracking extends DTO
{
    public bool $enable;

    public string $html;

    public string $substitution_tag;

    public string $text;
}
