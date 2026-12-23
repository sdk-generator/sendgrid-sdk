<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\Strings;

final class GetIpPoolIpsResponse200 extends DTO
{
    public Strings $ips;

    #[Length(max: 64)]
    public string $pool_name;
}
