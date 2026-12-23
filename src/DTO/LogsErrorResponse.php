<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\LogsErrorResponseErrors;

final class LogsErrorResponse extends DTO
{
    public LogsErrorResponseErrors $errors;
}
