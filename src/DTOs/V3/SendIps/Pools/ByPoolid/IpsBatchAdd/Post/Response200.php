<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid\IpsBatchAdd\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response200 extends DTO
{
    public string $id;

    public Strings $ips;

    public string $name;
}
