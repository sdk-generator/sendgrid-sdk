<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpToIpPoolResponse404Errors;

final class Response404 extends DTO
{
    public AddIpToIpPoolResponse404Errors $errors;
}
