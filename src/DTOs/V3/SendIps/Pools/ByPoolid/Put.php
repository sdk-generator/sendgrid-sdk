<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\SendIps\Pools\ByPoolid;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Put extends DTO
{
    #[Required]
    public string $name;
}
