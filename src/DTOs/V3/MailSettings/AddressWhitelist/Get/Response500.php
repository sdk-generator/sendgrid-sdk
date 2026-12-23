<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAddressWhitelistResponse500Errors;

final class Response500 extends DTO
{
    public ListAddressWhitelistResponse500Errors $errors;
}
