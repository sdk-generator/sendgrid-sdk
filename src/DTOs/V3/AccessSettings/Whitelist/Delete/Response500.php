<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\AccessSettings\Whitelist\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteAllowedIpsResponse500Errors;

final class Response500 extends DTO
{
    public DeleteAllowedIpsResponse500Errors $errors;
}
