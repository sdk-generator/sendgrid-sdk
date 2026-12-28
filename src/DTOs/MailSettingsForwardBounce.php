<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MailSettingsForwardBounce extends DTO
{
    public ?string $email;

    public bool $enabled;
}
