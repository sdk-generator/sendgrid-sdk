<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAddressWhitelistResponse500Errors;

final class Response500 extends DTO
{
    public UpdateAddressWhitelistResponse500Errors $errors;
}
