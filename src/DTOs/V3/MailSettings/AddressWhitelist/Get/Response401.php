<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAddressWhitelistResponse401Errors;

final class Response401 extends DTO
{
    public ListAddressWhitelistResponse401Errors $errors;
}
