<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SendMailBodyMailSettingsFooter extends DTO
{
    public bool $enable;

    public string $html;

    public string $text;
}
