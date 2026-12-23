<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAddressWhitelistResponse403Errors;

final class Response403 extends DTO
{
    public ListAddressWhitelistResponse403Errors $errors;
}
