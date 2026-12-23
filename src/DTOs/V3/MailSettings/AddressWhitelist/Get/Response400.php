<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAddressWhitelistResponse400Errors;

final class Response400 extends DTO
{
    public ListAddressWhitelistResponse400Errors $errors;
}
