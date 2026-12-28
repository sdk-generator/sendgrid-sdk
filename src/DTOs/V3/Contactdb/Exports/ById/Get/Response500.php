<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Contactdb\Exports\ById\Get\Response500\Errors;

final class Response500 extends DTO
{
    public Errors $errors;
}
