<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIpPoolIpsResponse404Errors;

final class Response404 extends DTO
{
    public UpdateIpPoolIpsResponse404Errors $errors;
}
