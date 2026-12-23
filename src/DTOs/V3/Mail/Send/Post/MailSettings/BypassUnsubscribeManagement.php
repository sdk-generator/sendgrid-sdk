<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Mail\Send\Post\MailSettings;

use \SDKRuntime\Models\DTO;

final class BypassUnsubscribeManagement extends DTO
{
    public bool $enable;
}
