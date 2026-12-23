<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAddressWhitelistResponse400Errors;

final class UpdateAddressWhitelistResponse400 extends DTO
{
    public UpdateAddressWhitelistResponse400Errors $errors;
}
