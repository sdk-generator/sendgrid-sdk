<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpToIpPoolResponse404Errors;

final class AddIpToIpPoolResponse404 extends DTO
{
    public AddIpToIpPoolResponse404Errors $errors;
}
