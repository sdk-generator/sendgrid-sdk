<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MailSettingsTemplate200 extends DTO
{
    public bool $enabled;

    public string $html_content;
}
