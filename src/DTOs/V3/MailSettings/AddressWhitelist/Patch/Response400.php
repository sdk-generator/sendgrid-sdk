<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAddressWhitelistResponse400Errors;

final class Response400 extends DTO
{
    public UpdateAddressWhitelistResponse400Errors $errors;
}
