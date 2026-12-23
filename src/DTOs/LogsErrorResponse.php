<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\LogsErrorResponseErrors;

final class LogsErrorResponse extends DTO
{
    public LogsErrorResponseErrors $errors;
}
