<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SendMailBodyTrackingSettingsGanalytics extends DTO
{
    public bool $enable;

    public string $utm_campaign;

    public string $utm_content;

    public string $utm_medium;

    public string $utm_source;

    public string $utm_term;
}
