<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpAssignedToIpPoolResponse401Errors;

final class Response401 extends DTO
{
    public ListIpAssignedToIpPoolResponse401Errors $errors;
}
