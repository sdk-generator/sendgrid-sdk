<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Alerts\ByAlertId;

use \SDKRuntime\Models\DTO;

final class Patch extends DTO
{
    public string $email_to;

    public string $frequency;

    public int $percentage;
}
