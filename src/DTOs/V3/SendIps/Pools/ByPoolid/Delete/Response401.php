<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\Delete;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteIpPoolResponse401Errors;

final class Response401 extends DTO
{
    public DeleteIpPoolResponse401Errors $errors;
}
