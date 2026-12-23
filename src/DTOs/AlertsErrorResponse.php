<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AlertsErrorResponseErrors;

final class AlertsErrorResponse extends DTO
{
    public AlertsErrorResponseErrors $errors;

    public string $id;
}
