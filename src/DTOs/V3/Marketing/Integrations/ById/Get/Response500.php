<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\InternalErrorArray;

final class Response500 extends DTO
{
    public InternalErrorArray $errors;
}
