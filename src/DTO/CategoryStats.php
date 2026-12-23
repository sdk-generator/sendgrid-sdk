<?php
declare(strict_types=1);

namespace SendGridSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \SendGridSDK\Collections\CategoryStatsStats;

final class CategoryStats extends DTO
{
    #[Required]
    public string $date;

    public CategoryStatsStats $stats;
}
