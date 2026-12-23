<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAllowedIpResponse500Errors;

final class Response500 extends DTO
{
    public ListAllowedIpResponse500Errors $errors;
}
