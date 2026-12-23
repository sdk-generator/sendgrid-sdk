<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Put;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIpPoolResponse401Errors;

final class Response401 extends DTO
{
    public UpdateIpPoolResponse401Errors $errors;
}
