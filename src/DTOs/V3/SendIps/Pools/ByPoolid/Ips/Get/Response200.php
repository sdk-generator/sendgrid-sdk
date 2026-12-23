<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpAssignedToIpPoolResponse200Result;
use \SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Ips\Get\Response200\Metadata;

final class Response200 extends DTO
{
    public Metadata $_metadata;

    public ListIpAssignedToIpPoolResponse200Result $result;
}
