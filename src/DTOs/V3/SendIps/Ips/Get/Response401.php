<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\Get;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\ListIpResponse401Errors;

final class Response401 extends DTO
{
    public ListIpResponse401Errors $errors;
}
