<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\GetIpPoolIpsResponse404Errors;

final class Response404 extends DTO
{
    public GetIpPoolIpsResponse404Errors $errors;
}
