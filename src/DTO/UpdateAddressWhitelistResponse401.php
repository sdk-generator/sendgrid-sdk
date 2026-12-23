<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAddressWhitelistResponse401Errors;

final class UpdateAddressWhitelistResponse401 extends DTO
{
    public UpdateAddressWhitelistResponse401Errors $errors;
}
