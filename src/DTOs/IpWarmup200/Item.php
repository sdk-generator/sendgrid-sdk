<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\IpWarmup200;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $ip;

    #[Required]
    public int $start_date;
}
