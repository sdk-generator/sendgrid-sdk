<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Pools\ByPoolName;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    #[Length(max: 64)]
    public string $name;
}
