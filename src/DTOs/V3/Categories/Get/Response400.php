<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Categories\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Categories\Get\Response400\Errors;

final class Response400 extends DTO
{
    public Errors $errors;
}
