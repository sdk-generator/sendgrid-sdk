<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;

final class UpdateAlertBody extends DTO
{
    public string $email_to;

    public string $frequency;

    public int $percentage;
}
