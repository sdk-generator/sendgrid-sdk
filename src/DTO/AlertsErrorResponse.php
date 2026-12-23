<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AlertsErrorResponseErrors;

final class AlertsErrorResponse extends DTO
{
    public AlertsErrorResponseErrors $errors;

    public string $id;
}
