<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SendMailBodyMailSettingsBypassUnsubscribeManagement extends DTO
{
    public bool $enable;
}
