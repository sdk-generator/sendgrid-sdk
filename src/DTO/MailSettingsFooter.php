<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class MailSettingsFooter extends DTO
{
    public bool $enabled;

    public string $html_content;

    public string $plain_content;
}
