<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class IpWarmup200Item extends DTO
{
    #[Required]
    public string $ip;

    #[Required]
    public int $start_date;
}
