<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\InvalidRequestArray;

final class Response400 extends DTO
{
    public InvalidRequestArray $errors;
}
