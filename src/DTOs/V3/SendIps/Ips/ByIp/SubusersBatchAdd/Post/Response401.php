<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchAdd\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\AddSubUsersToIpResponse401Errors;

final class Response401 extends DTO
{
    public AddSubUsersToIpResponse401Errors $errors;
}
