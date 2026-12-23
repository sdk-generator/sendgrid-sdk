<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAddressWhitelistResponse403Errors;

final class UpdateAddressWhitelistResponse403 extends DTO
{
    public UpdateAddressWhitelistResponse403Errors $errors;
}
