<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpPoolResponse401Errors;

final class Response401 extends DTO
{
    public ListIpPoolResponse401Errors $errors;
}
