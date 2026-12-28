<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\LogsErrorArray;

final class LogsErrorResponse extends DTO
{
    public LogsErrorArray $errors;
}
