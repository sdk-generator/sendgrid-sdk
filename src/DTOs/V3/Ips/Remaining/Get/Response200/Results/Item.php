<?php
declare(strict_types=1);

namespace SendGridSDK\DTOs\V3\Ips\Remaining\Get\Response200\Results;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    #[Required]
    public string $period;

    #[Required]
    public float $price_per_ip;

    #[Required]
    public int $remaining;
}
