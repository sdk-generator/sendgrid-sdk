<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpPoolResponse200Result;
use \SendGridSDK\DTOs\V3\SendIps\Pools\Get\Response200\Metadata;

final class Response200 extends DTO
{
    public Metadata $_metadata;

    public ListIpPoolResponse200Result $result;
}
