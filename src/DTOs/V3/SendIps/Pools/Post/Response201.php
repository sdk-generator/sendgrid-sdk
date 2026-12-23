<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\Post;

use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response201 extends DTO
{
    public string $id;

    public Strings $ips;

    public string $name;
}
