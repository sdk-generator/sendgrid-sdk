<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Marketing\Integrations\ById\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ForbiddenArray;

final class Response403 extends DTO
{
    public ForbiddenArray $errors;
}
