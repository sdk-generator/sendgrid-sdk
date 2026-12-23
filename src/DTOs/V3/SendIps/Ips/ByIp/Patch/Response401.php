<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Patch;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\UpdateIpResponse401Errors;

final class Response401 extends DTO
{
    public UpdateIpResponse401Errors $errors;
}
