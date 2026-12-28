<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Ips\ByIp\SubusersBatchAdd\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response200 extends DTO
{
    public string $ip;

    public Strings $subusers;
}
