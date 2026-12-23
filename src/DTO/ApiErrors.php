<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ApiErrorsErrors;

final class ApiErrors extends DTO
{
    public ApiErrorsErrors $errors;
}
