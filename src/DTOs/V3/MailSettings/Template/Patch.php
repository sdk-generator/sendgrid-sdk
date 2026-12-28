<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\Template;

use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public bool $enabled;

    public string $html_content;
}
