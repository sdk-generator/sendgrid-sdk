<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Teammates\ByUsername\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateTeammateResponse404Errors;

final class Response404 extends DTO
{
    public UpdateTeammateResponse404Errors $errors;
}
