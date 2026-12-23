<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByUsername\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTeammateResponse400Errors;

final class Response400 extends DTO
{
    public UpdateTeammateResponse400Errors $errors;
}
