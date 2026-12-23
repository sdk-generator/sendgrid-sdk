<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Activity\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAccessActivityResponse500Errors;

final class Response500 extends DTO
{
    public ListAccessActivityResponse500Errors $errors;
}
