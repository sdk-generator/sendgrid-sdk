<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CreateIpPoolResponse401Errors;

final class Response401 extends DTO
{
    public CreateIpPoolResponse401Errors $errors;
}
