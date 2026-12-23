<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\IpsBatchDelete\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIpsFromIpPoolResponse401Errors;

final class Response401 extends DTO
{
    public DeleteIpsFromIpPoolResponse401Errors $errors;
}
