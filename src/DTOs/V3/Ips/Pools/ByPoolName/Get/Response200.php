<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName\Get;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class Response200 extends DTO
{
    public Strings $ips;

    #[Length(max: 64)]
    public string $pool_name;
}
