<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\MailSettings\AddressWhitelist\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\V3\MailSettings\AddressWhitelist\Get\Response401\Errors;

final class Response401 extends DTO
{
    public Errors $errors;
}
