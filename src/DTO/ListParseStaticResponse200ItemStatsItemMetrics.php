<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ListParseStaticResponse200ItemStatsItemMetrics extends DTO
{
    #[Required]
    public float $received;
}
