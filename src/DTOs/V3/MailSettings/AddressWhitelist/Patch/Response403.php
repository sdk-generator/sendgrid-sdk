<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAddressWhitelistResponse403Errors;

final class Response403 extends DTO
{
    public UpdateAddressWhitelistResponse403Errors $errors;
}
