<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAddressWhitelistResponse404Errors;

final class Response404 extends DTO
{
    public UpdateAddressWhitelistResponse404Errors $errors;
}
