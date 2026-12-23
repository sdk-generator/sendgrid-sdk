<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddIpResponse401Errors;

final class Response401 extends DTO
{
    public AddIpResponse401Errors $errors;
}
