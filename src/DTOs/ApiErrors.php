<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ApiErrorArray;

final class ApiErrors extends DTO
{
    public ApiErrorArray $errors;
}
