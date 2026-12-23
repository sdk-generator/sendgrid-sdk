<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchDelete\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\DeleteSubUsersFromIpResponse401Errors;

final class Response401 extends DTO
{
    public DeleteSubUsersFromIpResponse401Errors $errors;
}
