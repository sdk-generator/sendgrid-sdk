<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAddressWhitelistResponse401Errors;

final class Response401 extends DTO
{
    public UpdateAddressWhitelistResponse401Errors $errors;
}
