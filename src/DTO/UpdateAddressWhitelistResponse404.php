<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateAddressWhitelistResponse404Errors;

final class UpdateAddressWhitelistResponse404 extends DTO
{
    public UpdateAddressWhitelistResponse404Errors $errors;
}
