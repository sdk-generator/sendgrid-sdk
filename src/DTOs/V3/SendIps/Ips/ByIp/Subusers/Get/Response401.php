<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\Subusers\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListSubUserAssignedToIpResponse401Errors;

final class Response401 extends DTO
{
    public ListSubUserAssignedToIpResponse401Errors $errors;
}
