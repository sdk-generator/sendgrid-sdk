<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs;

use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class OutboundIpPoolMetadata extends DTO
{
    #[Pattern('^[0-9]+$')]
    public string $id;

    public string $name;
}
