<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MailSettingsBouncePurge extends DTO
{
    public bool $enabled;

    public ?int $hard_bounces;

    public ?int $soft_bounces;
}
