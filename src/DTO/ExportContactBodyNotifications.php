<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class ExportContactBodyNotifications extends DTO
{
    public bool $email;
}
