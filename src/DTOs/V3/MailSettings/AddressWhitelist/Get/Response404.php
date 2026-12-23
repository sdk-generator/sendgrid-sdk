<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListAddressWhitelistResponse404Errors;

final class Response404 extends DTO
{
    public ListAddressWhitelistResponse404Errors $errors;
}
