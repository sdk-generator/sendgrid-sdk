<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CategoryStatsStatsItem extends DTO
{
    public CategoryStatsStatsItemMetrics $metrics;

    public string $name;

    #[Required]
    public string $type;
}
