<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\IpsBatchAdd\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpsToIpPoolResponse401Errors;

final class Response401 extends DTO
{
    public AddIpsToIpPoolResponse401Errors $errors;
}
