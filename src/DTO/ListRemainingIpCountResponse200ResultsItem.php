<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListRemainingIpCountResponse200ResultsItem extends DTO
{
    #[Required]
    public string $period;

    #[Required]
    public float $price_per_ip;

    #[Required]
    public int $remaining;
}
