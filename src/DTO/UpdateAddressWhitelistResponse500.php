<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAddressWhitelistResponse500Errors;

final class UpdateAddressWhitelistResponse500 extends DTO
{
    public UpdateAddressWhitelistResponse500Errors $errors;
}
