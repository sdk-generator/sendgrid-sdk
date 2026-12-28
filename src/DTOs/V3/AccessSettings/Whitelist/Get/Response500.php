<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\AccessSettings\Whitelist\Get\Response500\Errors;

final class Response500 extends DTO
{
    public Errors $errors;
}
