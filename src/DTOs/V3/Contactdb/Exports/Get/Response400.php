<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Contactdb\Exports\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\Contactdb\Exports\Get\Response400\Errors;

final class Response400 extends DTO
{
    public Errors $errors;
}
