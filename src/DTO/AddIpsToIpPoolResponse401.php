<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpsToIpPoolResponse401Errors;

final class AddIpsToIpPoolResponse401 extends DTO
{
    public AddIpsToIpPoolResponse401Errors $errors;
}
